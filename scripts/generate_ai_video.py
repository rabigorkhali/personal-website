#!/usr/bin/env python3
"""
Free AI Video Generator (Horror, Action, Cartoon, Comedy, or any custom topic).
Formats:
  - shorts    : 9:16, 4 scenes (~30-45 sec)
  - landscape : 16:9 long-form, 20 scenes across 5 chapters (~6-8 min)
Uses:
  - Pollinations AI (free, no API key) for chunked chapter scripts & scene images, with long built-in fallbacks
  - edge-tts (Microsoft neural TTS, free) for voiceover
  - FFmpeg (via imageio-ffmpeg) for Ken Burns motion + synced ASS subtitles (never cropped) + MP4 encoding
"""

import argparse
import asyncio
import json
import os
import random
import re
import subprocess
import sys
import tempfile
import textwrap
import time
import urllib.parse
import xml.etree.ElementTree as ET

import edge_tts
import imageio_ffmpeg
import requests
from PIL import Image, ImageDraw, ImageFilter, ImageFont, ImageOps


GENRE_CONFIG = {
    "box_office": {
        "voice": "en-US-AndrewNeural",
        "rate": "+4%",
        "pitch": "+0Hz",
        "style": "cinematic movie theater premiere, golden box office spotlight, dramatic Bollywood and Hollywood cinema atmosphere, 8k, ultra detailed",
        "colors": [(18, 16, 36), (165, 110, 20), (255, 205, 65)],
        "tags": ["boxoffice", "bollywood", "hollywood", "boxofficecollection", "movienews", "filmynews"],
        "rss_queries": [
            "Bollywood box office collection today",
            "Hollywood box office collection weekend",
        ],
        "chapter_beats": [
            "Introduction & Top Headlines: welcome viewers to today's Bollywood & Hollywood Box Office Collection report and highlight the biggest earner.",
            "Bollywood Box Office Breakdown: cover current Bollywood releases, daily collections, occupancy, and audience verdict.",
            "Hollywood Box Office Breakdown: cover top Hollywood blockbusters, worldwide grosses, and international performance.",
            "Records, Comparisons & Milestones: compare budgets vs collections, club milestones, and surprise hits or flops.",
            "Weekend Forecast & Closing: predict upcoming box office trends and ask viewers which movie they are watching.",
        ],
        "short_fallback": {
            "title": "Bollywood & Hollywood Box Office Collection Update",
            "scenes": [
                ("Welcome to today's Bollywood and Hollywood Box Office Collection report!", "glamorous movie theater premiere with golden spotlights and red carpet"),
                ("Big-budget action spectacles are dominating Indian multiplexes with strong evening occupancy.", "crowded modern cinema multiplex lobby glowing with movie posters"),
                ("Meanwhile in Hollywood, global franchise hits are crossing major worldwide milestones.", "Hollywood cinema premiere night with flashing cameras and glowing marquee"),
                ("Which movie are you watching this weekend? Drop your pick in the comments!", "cinematic film reel and golden trophy under dramatic theater lights"),
            ],
        },
        "long_chapters": [
            ("Welcome back to your daily Bollywood and Hollywood Box Office Collection report. Today we break down the biggest earners, record-breaking openings, and the surprise hits ruling theaters around the globe.", "glamorous cinema premiere hall with golden spotlights and red carpet"),
            ("Starting with Bollywood, major action and family entertainers are drawing packed crowds across Mumbai, Delhi, and overseas markets. Strong word of mouth has pushed evening show occupancy well past expectations.", "crowded modern cinema lobby in Mumbai glowing with colorful lights"),
            ("Trade analysts note that mass-appeal action films continue to dominate single-screen theaters while urban multiplexes are embracing smart thrillers and heartwarming comedies.", "grand packed movie theater auditorium with glowing cinema screen"),
            ("In the overseas circuit, Bollywood releases are posting impressive numbers in North America, the UK, and the Middle East, proving once again the global power of Indian cinema.", "illuminated city skyline with a grand glowing movie theater marquee at night"),
            ("Shifting the spotlight to Hollywood, studio tentpoles and franchise sequels are battling fiercely for the number one spot at the worldwide box office.", "Hollywood boulevard movie theater premiere at night with bright searchlights"),
            ("IMAX and premium large-format screens are contributing a massive share of Hollywood's weekend gross, as audiences flock to theaters for big-screen visual spectacles.", "giant curved IMAX cinema screen glowing in a dark modern auditorium"),
            ("Mid-budget horror and thriller films have also emerged as the quiet profit kings of Hollywood, earning several times their production budgets within their opening weeks.", "atmospheric cinema projector beam cutting through a dark movie theater"),
            ("When we compare budgets to worldwide collections, the biggest lesson of this box office season is clear: strong storytelling and unforgettable performances always win in the long run.", "golden cinema clapperboard and film reels on a velvet table"),
            ("Several Bollywood stars are celebrating back-to-back hundred-crore and five-hundred-crore milestones, reshaping the all-time box office leaderboard.", "celebratory golden trophy and glowing cinema stage lights"),
            ("Meanwhile, regional Indian blockbusters dubbed in Hindi and English are expanding the pan-India box office, creating massive crossover events across the country.", "epic cinematic theater stage with dramatic warm golden lighting"),
            ("In Hollywood, animated family adventures are showing remarkable legs at the box office, holding steady week after week with minimal drops.", "colorful family cinema lobby with popcorn and glowing movie displays"),
            ("International markets including Europe, Asia, and Latin America are driving over half of Hollywood's total revenue, turning big releases into truly global events.", "globe illuminated with cinema spotlights and film strips"),
            ("Advance booking trends for next week's releases are already heating up, with thousands of tickets selling out hours after pre-sales opened.", "glowing movie ticket booth and excited theater crowd at night"),
            ("Music albums and viral trailers have played a huge role in building opening-day hype, turning song launches into nationwide trending moments.", "bright film festival red carpet with flashing photographer lights"),
            ("Critics and audience ratings are closely aligned on this week's top performers, helping them maintain rock-solid weekday collections after the weekend rush.", "movie critics notebook beside a glowing cinema screen"),
            ("At the same time, a few heavily marketed big-budget films have struggled to sustain momentum after opening day, reminding studios that hype alone is never enough.", "empty moody cinema aisle with dramatic spotlight from above"),
            ("Streaming deals and satellite rights continue to cushion theatrical budgets, yet nothing matches the prestige of a true theatrical blockbuster.", "modern cinema auditorium transitioning to glowing screen lights"),
            ("Looking ahead to the upcoming holiday window, both Bollywood and Hollywood have lined up massive clashes that could rewrite box office history.", "dramatic twin spotlights crossing over a grand cinema marquee"),
            ("Trade experts predict that the coming months will deliver some of the highest-grossing weekends of the year across both industries.", "golden fireworks above a glamorous movie premiere venue"),
            ("That wraps up today's Bollywood and Hollywood Box Office report! Subscribe for daily updates and tell us in the comments which movie is your favorite this week.", "sleek cinematic outro stage with golden spotlights and film camera"),
        ],
    },
    "upcoming_movies": {
        "voice": "en-US-GuyNeural",
        "rate": "+4%",
        "pitch": "-1Hz",
        "style": "epic Hollywood and Bollywood movie poster aesthetic, dramatic lighting, blockbuster cinema vibe, 8k",
        "colors": [(15, 25, 55), (140, 30, 80), (255, 180, 50)],
        "tags": ["upcomingmovies", "bollywood", "hollywood", "newmovies", "trailers", "filmynews"],
        "rss_queries": [
            "upcoming Bollywood movies release date",
            "upcoming Hollywood movies release date trailer",
        ],
        "chapter_beats": [
            "Introduction: tease the most awaited upcoming Bollywood & Hollywood movies hitting theaters soon.",
            "Biggest Upcoming Bollywood Blockbusters: cover cast, director, plot hook, and why fans are hyped.",
            "Biggest Upcoming Hollywood Releases: cover major studio spectacles, sequels, and sci-fi/action releases.",
            "Hidden Gems & Genre Highlights: highlight exciting thrillers, horrors, and comedies coming soon.",
            "Release Calendar Wrap-Up: recap the must-watch picks and ask viewers which release they're most excited for.",
        ],
        "short_fallback": {
            "title": "Most Awaited Upcoming Bollywood & Hollywood Movies",
            "scenes": [
                ("Get ready! Here are the most awaited upcoming Bollywood and Hollywood movies.", "grand glowing cinema marquee at night announcing upcoming blockbusters"),
                ("Bollywood is bringing massive action entertainers and star-studded thrillers to the big screen.", "dramatic Bollywood movie premiere red carpet with golden lights"),
                ("Hollywood's upcoming slate is packed with epic sci-fi adventures and franchise returns.", "futuristic Hollywood film set with giant cinema cameras and dramatic lighting"),
                ("Which upcoming movie are you hyped for the most? Comment below!", "cinematic theater screen glowing with golden spotlights"),
            ],
        },
        "long_chapters": [],  # falls back to box_office long_chapters if needed
    },
    "top_10_movies": {
        "voice": "en-US-AndrewNeural",
        "rate": "+4%",
        "pitch": "+0Hz",
        "style": "cinematic movie scene aesthetic, dramatic theater lighting, iconic film photography, 8k, ultra detailed",
        "colors": [(20, 15, 45), (175, 45, 45), (255, 210, 70)],
        "tags": ["top10movies", "bestmovies", "bollywood", "hollywood", "movierecommendations", "cinema"],
        "chapter_beats": [
            "Intro + Countdown #10 and #9: introduce the Top 10 list and break down movies #10 and #9 with why they are iconic.",
            "Countdown #8 and #7: explore movies #8 and #7, their unforgettable scenes, cast, and impact.",
            "Countdown #6 and #5: dive into movies #6 and #5, their plot twists, direction, and fan legacy.",
            "Countdown #4 and #3: showcase movies #4 and #3, explaining why they belong near the very top.",
            "Countdown #2 and #1 + Outro: reveal the top 2 masterpieces and ask viewers for their #1 pick.",
        ],
        "short_fallback": {
            "title": "Top 10 Must-Watch Bollywood & Hollywood Movies",
            "scenes": [
                ("Looking for your next unforgettable movie night? Here is our Top 10 countdown!", "glowing cinema projector casting golden light in a movie theater"),
                ("From edge-of-your-seat thrillers to iconic action classics, every film here is a masterpiece.", "dramatic cinematic action scene lighting on a movie set"),
                ("Unforgettable performances, gripping twists, and timeless soundtracks make these movies legendary.", "classic cinema film reel and golden spotlight on stage"),
                ("Did your favorite movie make the list? Let us know in the comments!", "cozy glowing movie theater screen with warm lights"),
            ],
        },
        "long_chapters": [],
    },
    "actor_biography": {
        "voice": "en-US-GuyNeural",
        "rate": "+2%",
        "pitch": "-1Hz",
        "style": "cinematic celebrity biography documentary photography, red carpet spotlight, dramatic portrait lighting, 8k",
        "colors": [(18, 22, 38), (120, 80, 30), (245, 200, 90)],
        "tags": ["biography", "bollywood", "hollywood", "actorbiography", "lifestory", "cinema"],
        "chapter_beats": [
            "Introduction & Early Life: introduce the star's legacy and their humble beginnings, childhood, and early dreams.",
            "Struggles & Breakthrough: cover their early rejections, turning point role, and rise to fame.",
            "Iconic Movies & Career Peak: highlight their biggest blockbusters, unforgettable roles, and box office dominance.",
            "Awards, Lifestyle, Net Worth & Unknown Facts: share fascinating lesser-known facts, philanthropy, and global fanbase.",
            "Legacy & Upcoming Projects: summarize their lasting impact on cinema and what fans can expect next.",
        ],
        "short_fallback": {
            "title": "Inspiring Biography of a Cinema Legend",
            "scenes": [
                ("Behind every superstar is an unforgettable journey of grit, passion, and perseverance.", "dramatic red carpet spotlight with flashing cameras at a grand film premiere"),
                ("Starting with humble beginnings and countless rejections, they refused to give up on their dream.", "vintage theater stage illuminated by a single warm spotlight"),
                ("One breakthrough role changed everything, launching decades of iconic blockbusters.", "golden cinema awards and glowing film reels on stage"),
                ("Which actor's biography should we cover next? Comment below!", "glamorous film festival stage under starry night lights"),
            ],
        },
        "long_chapters": [],
    },
    "filmy_news": {
        "voice": "en-US-AndrewNeural",
        "rate": "+5%",
        "pitch": "+0Hz",
        "style": "vibrant entertainment news studio, Bollywood and Hollywood red carpet glamour, cinema lights, 8k",
        "colors": [(25, 12, 48), (185, 35, 85), (255, 200, 60)],
        "tags": ["filmynews", "bollywoodnews", "hollywoodnews", "entertainmentnews", "cinema", "movies"],
        "rss_queries": [
            "Bollywood latest news movies today",
            "Hollywood latest movie news today",
        ],
        "chapter_beats": [
            "Breaking Filmy Headlines: open with today's hottest Bollywood and Hollywood entertainment news.",
            "Bollywood Buzz & Casting Updates: cover major Bollywood announcements, new projects, and viral moments.",
            "Hollywood Updates & Studio News: cover big Hollywood casting news, trailers, and director announcements.",
            "Box Office & OTT Trending: highlight what is trending in theaters and on streaming platforms right now.",
            "Fan Buzz & Outro: wrap up the biggest talking points and invite viewers to subscribe for daily filmy news.",
        ],
        "short_fallback": {
            "title": "Bollywood & Hollywood Filmy News Today",
            "scenes": [
                ("Welcome to today's Bollywood and Hollywood Filmy News roundup!", "vibrant entertainment news broadcast stage with glowing cinema lights"),
                ("Big casting announcements and teaser drops are taking social media by storm today.", "glamorous red carpet movie premiere with photographers"),
                ("From box office surprises to upcoming sequel confirmations, cinema fans have plenty to celebrate.", "modern cinema hall glowing with colorful spotlights"),
                ("Subscribe for daily Bollywood and Hollywood updates!", "sleek golden cinema microphone and film camera in studio"),
            ],
        },
        "long_chapters": [],
    },
    "horror": {
        "voice": "en-US-ChristopherNeural",
        "rate": "-8%",
        "pitch": "-6Hz",
        "style": "dark cinematic horror photography, eerie shadows, fog, moody lighting, 8k, ultra detailed",
        "colors": [(15, 10, 22), (65, 10, 18), (220, 40, 40)],
        "tags": ["horror", "scary", "creepy", "aihorror", "horrorstory", "scarystories"],
        "short_fallback": {
            "title": "The Whisper Behind Room 404",
            "scenes": [
                ("At 3 AM, the hallway lights flickered out one by one.", "dark abandoned hotel hallway at night, flickering fluorescent light, eerie fog"),
                ("A soft knock echoed from inside Room 404, which had been locked for ten years.", "old weathered wooden hotel door number 404 in dim moonlight, shadows creeping underneath"),
                ("When the security guard checked the camera, someone was already standing behind him.", "grainy CCTV security monitor showing dark shadowy figure standing behind a person"),
                ("Never answer a knock when you know you are alone.", "spooky misty corridor fading into pitch darkness, glowing red exit sign"),
            ],
        },
        "long_chapters": [
            (
                "The night shift at the old mountain hotel always began in total silence. Wind scraped against the tall arched windows while dust drifted slowly through the dim lobby lamps. Every guest had checked out before the storm arrived, leaving only the caretaker alone behind the wooden front desk.",
                "dark gothic mountain hotel lobby at night during a storm, dim amber desk lamp, swirling fog outside tall windows",
            ),
            (
                "Just past midnight, the brass elevator bell chimed on its own. The needle above the rusted doors slowly climbed from the lobby to the fourth floor, even though the fourth floor had been sealed shut with heavy oak boards for more than twenty years.",
                "vintage brass elevator indicator dial pointing to floor 4 in a dimly lit abandoned hotel hallway",
            ),
            (
                "Holding a flickering flashlight, the caretaker climbed the narrow stairwell step by step. The air grew freezing cold with every landing, and his breath turned into pale clouds of mist. Somewhere above him, footsteps paced slowly across the creaking wooden floorboards.",
                "narrow shadowy hotel staircase illuminated by a single flashlight beam, cold mist in the air",
            ),
            (
                "When he reached the fourth floor, the heavy warning chain hung loose from the door. Down the long corridor, a single pale bulb buzzed overhead, casting stretched shadows across peeling wallpaper. At the very end of the hall stood Room 404, its door slightly ajar.",
                "long eerie hotel corridor with peeling wallpaper, single flickering bulb, wooden door 404 slightly open at the end",
            ),
            (
                "Three slow knocks echoed from inside the room, steady and deliberate like a heartbeat. The caretaker called out, expecting a lost hiker seeking shelter from the storm, yet no voice answered. Only the faint sound of a music box began playing from the darkness within.",
                "close up of an antique weathered door numbered 404 with eerie mist seeping through the crack",
            ),
            (
                "He pushed the door open and swept his flashlight across an untouched room from another decade. A heavy velvet curtain billowed beside a closed window, and an ornate silver mirror stood facing the bed. Inside the glass, the room looked strangely brighter than reality.",
                "abandoned vintage hotel bedroom with velvet curtains and a tall antique silver mirror facing an old bed",
            ),
            (
                "Then he noticed the dust on the floor. A single set of wet footprints led from the hallway straight to the mirror and stopped completely. There were no tracks walking back out. His flashlight dimmed, and the temperature dropped until frost formed on the mirror frame.",
                "wet footprints on dusty wooden floorboards leading directly up to a frosty antique mirror",
            ),
            (
                "In the reflection, the door behind him slowly swung shut, even though the real door remained wide open. A tall silhouette stepped into the reflected hallway, its face hidden beneath a dark coat collar, watching him without moving a single inch.",
                "creepy antique mirror reflection showing a dark shadowy silhouette standing in a dim doorway",
            ),
            (
                "The caretaker stumbled backward into the hall and hurried down to the security office. Locking the steel door behind him, he stared at the wall of grainy black-and-white monitors. Every corridor appeared empty, except for camera four, which was filled with violent static.",
                "retro security control room with glowing black and white CCTV monitors showing static on screen four",
            ),
            (
                "Suddenly the desk phone began to ring. The caller ID flashed Room 404, even though the phone lines on that floor had been cut decades ago. With trembling fingers, he lifted the receiver and heard only slow breathing mixed with the sound of rain.",
                "vintage black rotary desk phone ringing in a dark office illuminated by monitor glow",
            ),
            (
                "A whispered voice spoke his name from the other end of the line, asking why he had left the door open. Before he could drop the phone, the static on camera four cleared, revealing the dark hallway outside the security office itself.",
                "grainy CCTV screen showing a shadowy hallway outside a steel security door",
            ),
            (
                "One by one, the hallway lights snapped off on the monitor, moving closer toward his office door. Every time a bulb went dark, a soft knock echoed against the concrete wall just outside. Whatever lived in Room 404 was no longer trapped upstairs.",
                "dark concrete corridor with overhead lights going out one by one in sequence",
            ),
            (
                "He checked the old leather logbook hidden beneath the counter and turned to the final entry from twenty years earlier. The previous caretaker had written a single frantic warning: never look at the mirror twice, and never answer when the fourth floor calls.",
                "aged leather bound hotel logbook open on a desk with frantic handwritten warning notes",
            ),
            (
                "The monitor flickered again, and now the tall silhouette stood directly beneath the lens outside his door. The brass doorknob began to turn slowly, testing the deadbolt with quiet patience while the storm outside roared louder than ever.",
                "close up of a brass doorknob slowly turning in dim shadows, eerie horror lighting",
            ),
            (
                "Thinking fast, the caretaker grabbed a spare key ring and slipped through the narrow maintenance hatch behind the desk. Crawling through the cold stone tunnel, he could still hear the faint melody of the music box echoing through the vents above him.",
                "narrow stone maintenance tunnel illuminated by a dim flashlight beam, cobwebs and dust",
            ),
            (
                "He emerged into the grand lobby just as the front doors rattled violently in the wind. The elevator stood wide open in the center of the hall, its interior glowing with an unnatural pale light, waiting silently for him to step inside.",
                "empty grand hotel lobby at night with an open vintage elevator glowing with eerie pale light",
            ),
            (
                "Ignoring the glowing elevator, he threw open the heavy oak front doors and ran out into the pouring rain. Cold wind stung his face as he sprinted down the gravel drive, refusing to look back until he reached the iron gates.",
                "person running out of a massive dark gothic hotel into pouring rain at night",
            ),
            (
                "At the edge of the road, he finally turned around to catch his breath. Every window of the massive hotel was pitch black, except for a single flickering light on the fourth floor. Behind the glass, a dark figure stood watching him go.",
                "wide shot of a dark gothic hotel in the rain with one glowing fourth floor window and a silhouette",
            ),
            (
                "When morning arrived, the town sheriff found the fourth floor still nailed shut with rusted iron bolts. Inside the logbook, a brand new line had appeared in neat ink, dated that very night: Room 404 is waiting for the next shift.",
                "misty morning exterior of an abandoned mountain hotel surrounded by pine trees",
            ),
            (
                "To this day, travelers passing the valley report seeing a pale light in that high window whenever a storm rolls in. If you ever hear three slow knocks in an empty hallway at midnight, remember the rule: keep walking, and never look back.",
                "foggy mountain road at twilight looking back toward a distant haunted hotel",
            ),
        ],
    },
    "action": {
        "voice": "en-US-GuyNeural",
        "rate": "+4%",
        "pitch": "-2Hz",
        "style": "blockbuster action movie still, dramatic lighting, neon city, dynamic composition, 8k, cinematic",
        "colors": [(12, 18, 35), (180, 75, 15), (255, 165, 0)],
        "tags": ["action", "epic", "cinematic", "aivideo", "thriller", "actionstory"],
        "short_fallback": {
            "title": "60 Seconds to Outrun the Storm",
            "scenes": [
                ("The vault alarm screamed across the rain-soaked skyline.", "cyberpunk rain-soaked skyscraper rooftop at night, flashing red alarm lights"),
                ("With sixty seconds on the clock, the agent leaped across the neon gap.", "silhouette of secret agent jumping between tall city buildings at night, lightning"),
                ("Choppers locked on, spotlights cutting through the thunderclouds.", "armored helicopter hovering between skyscrapers with bright searchlights in heavy rain"),
                ("One final grapple, one impossible escape into the night.", "hero speeding away on a futuristic motorcycle down a neon highway, sparks flying"),
            ],
        },
        "long_chapters": [
            ("Rain hammered against the glass skyline of Neo Harbor as the midnight alarm tore through the tower. Sixty floors above the flooded streets, operative Kael slipped past the laser grid with a single encrypted drive glowing in his palm.", "rain-soaked futuristic skyscraper rooftop at night, neon reflections and flashing red alarms"),
            ("The drive held the launch codes for an orbital defense grid stolen by a rogue syndicate. Within seconds, armored blast doors slammed shut across every hallway, sealing the upper floors into a high-tech trap.", "sleek dark high-tech corridor with heavy armored blast doors slamming shut and red warning lights"),
            ("Kael clipped a carbon grapple to his belt and sprinted straight toward the floor-to-ceiling glass. Behind him, a squad of tactical drones rounded the corner, their targeting lasers painting crimson lines across the marble floor.", "secret agent sprinting through a glass skyscraper hall chased by sleek tactical drones with red lasers"),
            ("Without breaking stride, he shattered the window and plunged into the roaring storm. Wind tore at his jacket as the grapple line caught a steel crane across the avenue, swinging him cleanly onto the neighboring rooftop.", "hero swinging on a grapple cable between glowing skyscrapers in heavy rain and lightning"),
            ("Before he could catch his breath, two matte-black helicopters rose through the mist. Twin searchlights locked onto his position, turning the dark rooftop into a blinding stage while rotors whipped the rain sideways.", "two black tactical helicopters hovering beside a skyscraper roof with blinding searchlights"),
            ("Kael vaulted over an air vent and slid down a steep maintenance ramp, dodging a burst of shock-net rounds. He needed ground transport before the syndicate locked down every bridge out of the district.", "action hero sliding down a metallic rooftop ramp amid sparks and rain"),
            ("Dropping into an open cargo elevator, he severed the counterweights with a compact arc cutter. The steel platform plummeted thirty stories in seconds, screeching to a halt inches above the underground parking deck.", "sparks flying inside an industrial skyscraper cargo shaft at night"),
            ("Waiting in bay seven was his custom electric interceptor bike. The engine hummed to life with a deep turbine whine as heavy armored SUVs roared down the concrete spiral ramp, blocking the main exit.", "futuristic matte-black motorcycle powering up in an underground garage as armored SUVs approach"),
            ("Kael twisted the throttle and blasted straight up the side loading ramp, launching through a wooden barricade into the neon boulevard. Tires hissed across wet asphalt as the chase exploded into the midnight traffic.", "motorcycle bursting out of a garage onto a neon-lit rain-soaked city boulevard"),
            ("Three armored interceptors fanned out behind him, weaving aggressively through glowing holographic signs. A mounted EMP cannon charged on the lead truck, casting an electric blue arc across the wet street.", "high-speed midnight chase between a sleek motorcycle and armored trucks with blue EMP sparks"),
            ("Cutting sharply into the elevated monorail deck, Kael rode the narrow steel beam while a commuter train thundered past inches from his shoulder. The pursuing trucks skidded hard, forced to take the lower avenue.", "motorcycle racing along an elevated neon monorail track beside a speeding train"),
            ("Half a mile ahead, the harbor drawbridge began to rise, its warning sirens echoing across the bay. If the bridge opened completely, the syndicate would trap him on the island until sunrise.", "massive steel drawbridge rising at night over a stormy harbor with red warning lights"),
            ("Kael tapped the boost reserve and pushed the bike past one hundred and forty miles per hour. Rain streaked past his visor like silver needles as the concrete gap widened between the bridge decks.", "first-person action view of a motorcycle accelerating toward an open drawbridge ramp"),
            ("Launching off the tilted steel deck, the bike soared across forty feet of dark churning water. For two breathless seconds, the city lights spun below before the tires slammed down hard on the far side.", "epic cinematic shot of a motorcycle jumping across a raised drawbridge at night"),
            ("His comms crackled to life with a warning from headquarters: the syndicate leader was already boarding a stealth jet at the northern docks, preparing to transmit a backup override from the air.", "glowing tactical HUD map showing a stealth jet preparing for takeoff at a rainy harbor"),
            ("Kael banked hard toward the coastal runway, weaving between towering shipping cranes. Spotlights swept the tarmac as the sleek twin-engine jet rolled out of its hangar, engines screaming toward takeoff speed.", "sleek stealth jet taxiing onto a rain-soaked coastal runway surrounded by cranes"),
            ("Racing parallel to the wingtip, Kael timed his jump and grabbed the open landing gear strut just as the nose lifted. Cold wind roared around him as he climbed swiftly into the rear cargo bay.", "action hero leaping from a speeding bike onto the landing gear of a jet taking off"),
            ("Inside the dimly lit cabin, he confronted the syndicate commander amid stacked server racks. A fierce close-quarters fight erupted as the jet banked sharply through the thunderclouds, sending steel crates sliding across the deck.", "dramatic cinematic confrontation inside a futuristic cargo jet flying through lightning"),
            ("Disabling the master console with three seconds left on the countdown, Kael uploaded the counter-key and locked the satellite grid permanently. The syndicate's override collapsed into harmless static across the screens.", "high-tech server console inside a jet flashing green security override complete"),
            ("Popping the rear hatch above the glowing harbor, Kael deployed his wing chute and glided safely down toward the waiting rescue boat. Below him, the storm finally broke as dawn touched the skyline—mission accomplished.", "hero gliding down by parachute over a glowing city harbor at sunrise"),
        ],
    },
    "cartoon": {
        "voice": "en-US-AnaNeural",
        "rate": "+4%",
        "pitch": "+4Hz",
        "style": "vibrant 3D Pixar Disney cartoon animation style, colorful, expressive, studio lighting, 4k",
        "colors": [(28, 110, 210), (140, 60, 220), (255, 220, 60)],
        "tags": ["cartoon", "animation", "3danimation", "kidsstory", "aistory"],
        "short_fallback": {
            "title": "Bobo the Brave Little Robot",
            "scenes": [
                ("In a cozy cloud city, a tiny rusty robot dreamed of flying.", "cute tiny friendly 3D cartoon robot looking up at fluffy clouds in a colorful city"),
                ("He built cardboard wings and tied twenty shiny balloons to his backpack.", "adorable 3D cartoon robot strapping colorful balloons and cardboard wings in a sunny workshop"),
                ("With one giant hop, Bobo zoomed right past the giggling birds!", "cute 3D cartoon robot flying happily through bright blue sky with smiling cartoon birds"),
                ("Even the smallest dreamer can touch the sky.", "cute 3D cartoon robot waving from a golden sunset cloud, heartwarming Pixar style"),
            ],
        },
        "long_chapters": [
            ("High above the emerald valleys sat Cloudberry Town, a cheerful sky city where colorful airships drifted like soap bubbles. In a tiny workshop filled with gears and paintbrushes lived Bobo, a small round robot with oversized glowing eyes and a giant imagination.", "colorful 3D Pixar style sky city floating on fluffy clouds with a tiny cozy robot workshop"),
            ("More than anything in the world, Bobo dreamed of joining the annual Sky Parade. Every year, sleek silver flyer-bots zoomed through rainbow hoops while the whole town cheered from the floating balconies.", "cheerful 3D cartoon silver robots flying through rainbow rings above a festive cloud town"),
            ("The only trouble was that Bobo did not have shiny jet engines. He had one squeaky wheel, two stubby arms, and a backpack full of recycled springs. Still, every morning he practiced flapping his cardboard wings in front of the mirror.", "adorable tiny rusty 3D cartoon robot flapping painted cardboard wings in front of a mirror"),
            ("His best friend Pip, a chubby blue songbird wearing tiny goggles, perched on Bobo's antenna and chirped encouragingly. Together they drew a grand blueprint on the workshop chalkboard using bright yellow chalk.", "cute 3D cartoon robot and a small blue bird with aviator goggles looking at a chalkboard blueprint"),
            ("First, they tried a giant umbrella launcher powered by bouncy couch springs. With a loud boing, Bobo rocketed three feet into the air, spun like a top, and landed softly in a pile of marshmallow pillows.", "funny 3D cartoon scene of a small robot bouncing off a giant colorful umbrella into fluffy pillows"),
            ("Next, they strapped twenty shimmering party balloons to his backpack. Bobo floated happily past the bakery window, waving at the surprised muffin chef, until a playful gust of wind carried him straight into a giant tree full of giggling squirrels.", "cute 3D cartoon robot floating with colorful balloons past a cozy cloud bakery"),
            ("Bobo sighed and sat on the wooden pier, dangling his little metal feet over the soft clouds. Maybe tiny workshop robots were simply meant to fix clocks and polish gears instead of soaring through the sky.", "heartwarming 3D cartoon robot sitting sadly on a wooden cloud pier at golden afternoon"),
            ("Just then, a loud rumble echoed across the plaza. The town's grand Windmill Lighthouse—which guided all the evening airships safely home—had jammed! Thick gray fog was rolling in fast, and the big flyer-bots were too large to fit inside the narrow gear shaft.", "3D cartoon scene of a tall colorful windmill lighthouse surrounded by rolling fog"),
            ("Mayor Whiskers, an elderly owl in a golden bowtie, wrung his wings in worry. If the lighthouse lantern stayed dark, the returning supply ships would drift lost into the starry night.", "cute 3D animated wise owl mayor in a bowtie looking worried in a town square"),
            ("Bobo's eyes lit up bright blue. He might be small, he realized, but being small meant he was the only one who could squeeze inside the twisting brass tunnels of the great windmill!", "determined cute 3D cartoon robot pointing proudly at a tall lighthouse"),
            ("Grabbing his trusty wrench and a pocket full of glowing firefly bulbs, Bobo rolled bravely up the winding lighthouse stairs with Pip flying scouts ahead. The giant wooden gears groaned loudly overhead.", "cute 3D cartoon robot climbing giant wooden windmill gears with a tiny blue bird"),
            ("Inside the central tower, they discovered the problem: a giant sticky pinecone had wedged itself between the main clockwork wheels, and a mischievous family of cloud-bunnies was hiding behind it, too scared to move.", "adorable 3D cartoon bunnies hiding behind a giant pinecone stuck inside colorful clockwork gears"),
            ("Instead of shouting, Bobo played a gentle lullaby from his chest speaker and offered the bunnies a handful of sweet sun-berries from his lunchbox. One by one, the fluffy bunnies hopped safely into Pip's woven basket.", "heartwarming 3D cartoon robot sharing berries with cute fluffy bunnies inside a clocktower"),
            ("With the bunnies safe, Bobo wedged his tiny wrench under the pinecone and pushed with all his might. His little gears whirred, sparks of golden light popped, and with one big pop, the pinecone rolled free!", "exciting 3D cartoon robot prying loose a giant pinecone as huge golden gears begin turning"),
            ("The enormous windmill blades began to spin smoothly once more, sweeping away the gray mist. Suddenly, the great crystal lantern blazed to life, sending a warm beam of golden starlight across the entire cloud sea.", "magnificent 3D animated lighthouse shining a golden rainbow beam across fluffy evening clouds"),
            ("Below in the harbor, the lost airships sounded their cheerful brass horns and glided safely back to the docks. The whole town burst into applause as Bobo and Pip emerged onto the lighthouse balcony.", "festive 3D cartoon sky harbor with colorful airships arriving under a starry sky"),
            ("The next morning, the grateful airship engineers surprised Bobo in his workshop. Using polished brass, silk sails, and a whisper-quiet pinwheel motor, they had built him custom mini-wings sized perfectly for a hero.", "joyful 3D cartoon robot receiving shiny custom brass and silk wings in a sunny workshop"),
            ("When the Sky Parade began, Mayor Whiskers invited Bobo to lead the very front of the formation. Pip cheered from his shoulder as Bobo revved his pinwheel motor and leaped joyfully off the launch ramp.", "cute 3D cartoon robot launching proudly into a bright blue sky with colorful confetti"),
            ("Higher and higher he soared, looping gracefully through golden sunbeams and rainbow arches. The big silver flyer-bots dipped their wings in salute as the whole cloud city chanted Bobo's name.", "epic heartwarming 3D Pixar scene of a little robot flying through a rainbow with friends"),
            ("That evening, Bobo waved from his favorite sunset cloud with Pip beside him. He had learned the greatest secret in Cloudberry Town: it is never the size of your engines that lifts you up, but the courage inside your heart.", "cute 3D cartoon robot and blue bird waving from a glowing golden sunset cloud"),
        ],
    },
    "comedy": {
        "voice": "en-US-AndrewNeural",
        "rate": "+6%",
        "pitch": "+2Hz",
        "style": "funny vibrant cinematic comedy scene, expressive characters, bright colorful lighting, high detail",
        "colors": [(20, 145, 120), (230, 120, 25), (255, 235, 90)],
        "tags": ["comedy", "funny", "memes", "laugh", "funnystory", "aicomedy"],
        "short_fallback": {
            "title": "My Cat Became My Boss",
            "scenes": [
                ("I told my boss I was working from home. My cat took that personally.", "funny fluffy cat wearing tiny necktie sitting in an office chair behind a laptop"),
                ("By 9 AM, he rejected my coffee break and scheduled four nap meetings.", "grumpy cat in business suit pointing at a whiteboard with fish drawings"),
                ("When I tried to type, he sat directly on the delete key with zero remorse.", "hilarious chubby cat lying flat across a glowing keyboard looking smug"),
                ("Long story short, I now work for treats and belly rubs.", "person serving gourmet cat food on a silver platter to a cat wearing a tiny crown"),
            ],
        },
        "long_chapters": [
            ("Everything started on a peaceful Monday morning when I proudly announced that I would be working from home all week. I brewed a giant mug of coffee, opened my laptop, and felt like the CEO of productivity. My cat, Mr. Pickles, stared at me from the sofa and clearly decided there was a new sheriff in town.", "funny bright home office with a confident person at a laptop and a very judgmental fluffy cat on the sofa"),
            ("By nine oh five, Mr. Pickles had hopped onto my desk wearing the expression of an unpaid auditor. He sniffed my coffee, knocked my favorite pen onto the carpet in slow motion, and stared directly into my soul as if to ask where his quarterly tuna report was.", "hilarious close-up of a fluffy cat pushing a pen off a messy desk while making intense eye contact"),
            ("Ten minutes later, my first big video meeting started with the entire executive team. I put on my sharpest collared shirt—while still wearing pajama pants—and smiled warmly at the webcam. That was the exact second Mr. Pickles chose to walk across the keyboard.", "funny scene of a cat walking directly across a laptop keyboard during a serious video call"),
            ("Before I could stop him, he muted my microphone, turned on a floating potato face filter, and typed forty-seven letter Qs into the company chat. My manager blinked in silence and asked if I was trying to summon an ancient spreadsheet spirit.", "comedic laptop screen showing a surprised video call team staring at a potato filter"),
            ("I apologized profusely and gently placed Mr. Pickles on the floor. He responded by letting out the loudest, most theatrical sigh ever recorded in feline history, then immediately jumped back onto the printer and pressed the copy button twelve times.", "funny chubby cat sitting proudly on top of an office printer spitting out pages"),
            ("Twelve crisp pages of cat paw prints rolled onto the floor. Honestly, they looked more organized than my actual project timeline, so I almost considered stapling them and emailing them to accounting just to see if anyone noticed.", "stack of freshly printed office papers covered in funny cat paw prints"),
            ("At eleven o'clock, I decided to grab a quick snack from the kitchen. Apparently, stepping three feet away from the desk violated company policy. Mr. Pickles sprinted ahead of me, blocked the refrigerator door, and pointed dramatically at his completely full food bowl.", "funny cat standing heroically in front of a fridge pointing at a food bowl with one empty spot in the middle"),
            ("You see, the center of his bowl had a tiny visible circle at the bottom, which in cat law counts as an official famine. I shook the bowl gently so the kibble slid back to the middle. He looked at me like I had just performed high-level magic.", "amazed fluffy cat staring down at a magically refilled kibble bowl in a bright kitchen"),
            ("Back at the desk, I tried setting up a decoy cardboard laptop beside mine so he could pretend to work too. It was a brilliant plan—for approximately fourteen seconds. He inspected the cardboard, scoffed, and sat straight on top of my actual warm keyboard.", "funny cat ignoring a cardboard box decoy and sitting squarely on a glowing laptop keyboard"),
            ("That afternoon, I had to record a serious voiceover presentation for a major client. I waited until Mr. Pickles was sound asleep, hit record, and delivered my smoothest radio-host voice. Right at the big finale, he woke up and yelled at a pigeon outside the window.", "person holding a studio microphone looking stunned while a cat yells dramatically at a window pigeon"),
            ("I tried recording it again inside the closet for soundproofing. Five seconds in, a furry paw slid underneath the door like a tiny horror movie villain, followed by frantic scratching that sounded like someone trying to break into a bank vault.", "funny close-up of a fluffy cat paw reaching dramatically under a closed closet door"),
            ("By two o'clock, I realized fighting the system was pointless and decided to embrace my new supervisor. I made him a tiny paper necktie and a name tag that read Chief Nap Officer. He wore it for three minutes and immediately demanded a promotion.", "adorable fluffy cat wearing a tiny paper necktie sitting in a leather office chair"),
            ("Then came the afternoon delivery driver. The doorbell rang once, and suddenly my calm home office turned into a Formula One racetrack. Mr. Pickles launched off the bookshelf, bounced off the sofa, and skidded sideways across the hallway rug at Mach three.", "hilarious motion-blur action comedy shot of a fluffy cat zooming across a living room rug"),
            ("He came to a dramatic stop at the front door, puffed his tail to the size of a feather duster, and inspected the cardboard box like a bomb squad expert. Once I opened it and removed my groceries, he claimed the empty box as his new corner office.", "smug cat sitting upright inside a tiny cardboard shipping box like a CEO"),
            ("At three thirty, my boss called unexpectedly to check on the big report. I scrambled to find my notes, only to see Mr. Pickles sleeping peacefully on top of the exact folder I needed. Trying to slide paper out from under a sleeping cat is officially harder than defusing a laser trap.", "person carefully trying to pull a paper folder from underneath a deeply sleeping cat"),
            ("Somehow I survived the call, even though Mr. Pickles purred so loudly into my headset that my boss asked if I was calling from inside a helicopter. I told him it was just my high-performance cooling fan, and he seemed genuinely impressed.", "funny scene of a cat purring loudly right next to a glowing office headset"),
            ("By five o'clock, I was exhausted, my hair looked like a startled bird's nest, and I had learned more about office politics from a twelve-pound tabby than from four years of business school. Meanwhile, Mr. Pickles stretched luxuriously after a hard day of doing absolutely nothing.", "tired remote worker slumped at a desk while a refreshed cat stretches dramatically nearby"),
            ("When I finally closed my laptop, he trotted into the kitchen and sat beside the treat jar with a look that clearly said: great teamwork today, human, now pay the bonus. I handed over three salmon treats and received one single approving headbutt.", "happy cat receiving gourmet treats from a smiling owner in a sunny kitchen"),
            ("Later that evening, I checked my email and saw a reply from my manager praising the creative energy on our morning call and asking when the Chief Nap Officer would be joining the next quarterly review.", "funny glowing smartphone message from a manager praising the cat coworker"),
            ("So if you ever think working from home will be quiet and predictable, just remember: you might think you are the boss, until a fluffy coworker schedules four mandatory nap breaks and steals your chair.", "hilarious ending shot of a cat wearing tiny sunglasses sitting in an office chair behind a laptop"),
        ],
    },
}


def fetch_live_film_news(genre: str, topic_text: str) -> str:
    """Fetch fresh headlines from Google News RSS (free, no key), prioritizing the user's exact topic."""
    cfg = GENRE_CONFIG.get(genre, {})
    queries = []
    if topic_text:
        queries.append(topic_text)
    queries.extend(cfg.get("rss_queries", []))
    if not queries:
        return ""
    headlines = []
    for q in queries[:2]:
        try:
            url = f"https://news.google.com/rss/search?q={urllib.parse.quote(q)}&hl=en-IN&gl=IN&ceid=IN:en"
            resp = requests.get(url, timeout=10, headers={"User-Agent": "Mozilla/5.0"})
            if resp.status_code == 200 and resp.text:
                root = ET.fromstring(resp.text)
                for item in root.findall(".//item")[:5]:
                    t = (item.findtext("title") or "").strip()
                    if t:
                        headlines.append(t)
        except Exception:
            pass
    if not headlines:
        return ""
    return "Today's real cinema headlines for reference: " + " | ".join(headlines[:8]) + "."


def _ask_llm_chapter(genre: str, topic_text: str, chapter_num: int, total_chapters: int, prev_summary: str, scenes_per_chapter: int, words_min: int, words_max: int, news_context: str = ""):
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    default_arc = [
        "Introduction: set the world, atmosphere, and main subject.",
        "Rising action: dive deeper into key details, highlights, or conflicts.",
        "Escalation: raise the excitement with standout moments, records, or twists.",
        "Climax: the biggest reveal, highlight, or turning point.",
        "Resolution: a memorable, satisfying closing with a call-to-action for viewers.",
    ]
    arc = cfg.get("chapter_beats") or default_arc
    if total_chapters == 1:
        stage = (
            "Complete standalone video from start to finish: Scene 1 is a punchy intro, "
            "each middle scene covers ONE distinct item in full (for a Top N list, include ALL N items from #N down to #1, one per scene), "
            "and the final scene is a clear, satisfying conclusion."
        )
    else:
        stage = arc[min(chapter_num - 1, len(arc) - 1)]

    genre_label = genre.replace("_", " ")
    topic_rule = (
        f" The ENTIRE video and every single scene MUST revolve strictly around the topic: '{topic_text}'. "
        f"Do NOT drift into unrelated topics. Mention '{topic_text}' naturally throughout."
        if topic_text
        else ""
    )
    completion_rule = (
        " This is a complete single-part video: cover EVERY item requested in the topic (e.g., all 5 movies for 'Top 5') "
        "and end the final scene with a clear, satisfying conclusion."
        if total_chapters == 1
        else (
            " End the final scene with a clear, satisfying conclusion."
            if chapter_num == total_chapters
            else ""
        )
    )
    prompt = (
        f"Write Chapter {chapter_num} of {total_chapters} for an engaging YouTube {genre_label} video"
        + (f" specifically about '{topic_text}'" if topic_text else "")
        + f".{topic_rule}{completion_rule} Chapter focus: {stage}"
        + (f" {news_context}" if news_context and chapter_num <= 3 else "")
        + (f" Previous chapter summary: {prev_summary}" if prev_summary else "")
        + f" Return ONLY valid JSON with keys: "
        + ('"title" (catchy YouTube title under 70 chars centered on the topic), "description" (2 sentence YouTube description with hashtags), ' if chapter_num == 1 else "")
        + '"summary" (1 sentence summary of this chapter), '
        + f'"scenes" (array of exactly {scenes_per_chapter} objects, each with "narration" of {words_min}-{words_max} words '
        + 'and "visual" exact Wikipedia/photo search title — if the scene talks about a specific movie, write ONLY "<Movie Name> film", '
        + 'if an actor write ONLY "<Actor Name>", otherwise 3-5 clean keywords). No markdown fences, JSON only.'
    )

    for attempt in range(2):
        try:
            resp = requests.post(
                "https://text.pollinations.ai/",
                json={
                    "messages": [
                        {"role": "system", "content": "You output strict, valid JSON only."},
                        {"role": "user", "content": prompt},
                    ],
                    "model": "openai",
                    "jsonMode": True,
                },
                timeout=45,
            )
            if resp.status_code == 200 and resp.text.strip():
                raw = re.sub(r"^```(?:json)?\s*|\s*```$", "", resp.text.strip(), flags=re.S)
                data = json.loads(raw)
                if isinstance(data, dict) and isinstance(data.get("scenes"), list):
                    scenes = []
                    for s in data["scenes"][:scenes_per_chapter]:
                        narr = str(s.get("narration", "")).strip()
                        vis = str(s.get("visual", "")).strip()
                        if narr and len(narr.split()) >= 8:
                            scenes.append((narr, vis or f"{genre} {topic_text} scene"))
                    if len(scenes) >= max(2, scenes_per_chapter - 1):
                        return data, scenes
        except Exception:
            pass
        if attempt == 0:
            time.sleep(3)
    return None


def split_custom_script_into_scenes(custom_script: str, topic_text: str, genre: str) -> dict:
    """Split a full user-provided script into ~45-60 word scenes so 100% of it is narrated word-for-word."""
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    paragraphs = [p.strip() for p in re.split(r"\n\s*\n+|\n+", custom_script.strip()) if p.strip()]
    scenes = []

    for para in paragraphs:
        words = para.split()
        if len(words) <= 65:
            scenes.append((para, para))
        else:
            # Split long paragraph cleanly on sentence boundaries into ~50-word chunks
            sentences = re.split(r"(?<=[.!?])\s+", para)
            buf = []
            buf_words = 0
            for s in sentences:
                sw = len(s.split())
                if buf and buf_words + sw > 60:
                    chunk = " ".join(buf).strip()
                    scenes.append((chunk, chunk))
                    buf = [s]
                    buf_words = sw
                else:
                    buf.append(s)
                    buf_words += sw
            if buf:
                chunk = " ".join(buf).strip()
                scenes.append((chunk, chunk))

    first_line = (topic_text or (paragraphs[0][:70] if paragraphs else f"{genre.replace('_', ' ').title()} Video")).strip()
    title = first_line[:90]
    description = f"{title}\n\n{custom_script[:300].strip()}...\n\n#bollywood #hollywood #filmynews"
    return {
        "title": title,
        "description": description,
        "tags": list(dict.fromkeys(cfg["tags"] + ([topic_text] if topic_text else []))),
        "scenes": scenes,
    }


def generate_script(genre: str, topic: str | None, long_form: bool, custom_script: str | None = None) -> dict:
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    topic_text = (topic or "").strip()
    prompt_text = (custom_script or "").strip()

    # Combine topic + user prompt so the AI writes a clean, polished video covering the full prompt
    if topic_text and prompt_text:
        effective_topic = f"{topic_text}. Follow these detailed instructions/points completely: {prompt_text}"
    else:
        effective_topic = prompt_text or topic_text

    news_context = fetch_live_film_news(genre, topic_text or prompt_text[:120])

    if not long_form:
        # If topic mentions "Top N" (e.g. Top 5), allocate enough scenes for Intro + all N items + Conclusion
        m_top = re.search(r"\btop\s+(\d{1,2})\b", effective_topic, flags=re.I)
        if m_top:
            n_items = max(3, min(10, int(m_top.group(1))))
            short_scenes = n_items + 2
            w_min, w_max = 9, 15
        else:
            short_scenes = 5
            w_min, w_max = 11, 17
        res = _ask_llm_chapter(genre, effective_topic, 1, 1, "", short_scenes, w_min, w_max, news_context)
        if res:
            data, scenes = res
            return {
                "title": str(data.get("title") or f"{genre.replace('_', ' ').title()} Update").strip()[:90],
                "description": str(data.get("description") or f"Bollywood & Hollywood {genre.replace('_', ' ')} video. #shorts #bollywood #hollywood").strip(),
                "tags": list(dict.fromkeys(cfg["tags"] + ["shorts"] + ([topic_text] if topic_text else []))),
                "scenes": scenes,
            }
        fb = cfg["short_fallback"]
        title = f"{topic_text.title()} — {fb['title']}" if topic_text else fb["title"]
        return {
            "title": title[:90],
            "description": f"{title}\n\nGenerated with AI Filmy Studio. #shorts #bollywood #hollywood",
            "tags": list(dict.fromkeys(cfg["tags"] + ["shorts"] + ([topic_text] if topic_text else []))),
            "scenes": [(n, f"{v}, {topic_text}" if topic_text else v) for n, v in fb["scenes"]],
        }

    # Long-form: 5 chapters x 4 scenes = 20 scenes (~50-65 words each -> ~6-8 minutes)
    all_scenes = []
    title = None
    description = None
    prev_summary = ""
    fallback_chapters = cfg.get("long_chapters") or GENRE_CONFIG["box_office"]["long_chapters"]

    for ch in range(1, 6):
        res = _ask_llm_chapter(genre, effective_topic, ch, 5, prev_summary, 4, 48, 65, news_context)
        if res:
            data, ch_scenes = res
            if ch == 1:
                title = str(data.get("title") or "").strip()
                description = str(data.get("description") or "").strip()
            prev_summary = str(data.get("summary") or "").strip()
            all_scenes.extend(ch_scenes)
        else:
            # Fill this chapter cleanly from the long built-in fallback so video is ALWAYS 6-8 min
            start = (ch - 1) * 4
            for n, v in fallback_chapters[start:start + 4]:
                all_scenes.append((n, f"{v}, {topic_text}" if topic_text else v))

    if not title:
        title = topic_text.title() if topic_text else f"Bollywood & Hollywood {genre.replace('_', ' ').title()}"
    if not description:
        description = f"{title}\n\nDaily Bollywood & Hollywood filmy news, box office collections, upcoming movies, and biographies. #bollywood #hollywood #filmynews"

    return {
        "title": title[:90],
        "description": description,
        "tags": list(dict.fromkeys(cfg["tags"] + ([topic_text] if topic_text else []))),
        "scenes": all_scenes,
    }


def make_fallback_image(path: str, width: int, height: int, genre: str, caption: str, idx: int):
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["horror"])
    c1, c2, accent = cfg["colors"]
    img = Image.new("RGB", (width, height), c1)
    draw = ImageDraw.Draw(img)

    for y in range(height):
        t = y / max(1, height - 1)
        r = int(c1[0] * (1 - t) + c2[0] * t)
        g = int(c1[1] * (1 - t) + c2[1] * t)
        b = int(c1[2] * (1 - t) + c2[2] * t)
        draw.line([(0, y), (width, y)], fill=(r, g, b))

    rng = random.Random(idx * 1337 + len(caption))
    overlay = Image.new("RGBA", (width, height), (0, 0, 0, 0))
    odraw = ImageDraw.Draw(overlay)
    for _ in range(8):
        cx = rng.randint(0, width)
        cy = rng.randint(0, height)
        rad = rng.randint(width // 8, width // 3)
        odraw.ellipse(
            [cx - rad, cy - rad, cx + rad, cy + rad],
            fill=(accent[0], accent[1], accent[2], rng.randint(25, 70)),
        )
    overlay = overlay.filter(ImageFilter.GaussianBlur(radius=45))
    img = Image.alpha_composite(img.convert("RGBA"), overlay).convert("RGB")
    img.save(path, "JPEG", quality=92)


BAD_IMG_DOMAINS = (
    "pngtree.com", "vecteezy.com", "shutterstock.com", "gettyimages.com",
    "istockphoto.com", "dreamstime.com", "123rf.com", "alamy.com",
    "clipart", "easydrawingguides.com", "freepik.com", "depositphotos.com",
)


def _save_fitted_photo(content: bytes, out_path: str, width: int, height: int, min_w: int = 800, min_h: int = 450) -> bool:
    try:
        from io import BytesIO
        with Image.open(BytesIO(content)) as im:
            if im.width < min_w or im.height < min_h:
                return False
            im = im.convert("RGB")
            # Fill 100% of the screen cleanly edge-to-edge; bias slightly toward upper-center so faces aren't cropped
            fitted = ImageOps.fit(im, (width, height), method=Image.Resampling.LANCZOS, centering=(0.5, 0.3))
            fitted = fitted.filter(ImageFilter.UnsharpMask(radius=1.2, percent=115, threshold=3))
            fitted.save(out_path, "JPEG", quality=95)
            return True
    except Exception:
        return False


def _search_wikipedia_images(query: str, used_urls: set) -> list[str]:
    """Fetch official movie posters & actor portraits from Wikipedia (pilicense=any)."""
    try:
        headers = {"User-Agent": "FilmyNewsVideoBot/1.0 (https://rabigorkhali.com.np)"}
        resp = requests.get(
            "https://en.wikipedia.org/w/api.php",
            params={
                "action": "query",
                "generator": "search",
                "gsrsearch": query,
                "gsrlimit": 3,
                "prop": "pageimages",
                "piprop": "original|thumbnail",
                "pithumbsize": 1600,
                "pilicense": "any",
                "format": "json",
            },
            headers=headers,
            timeout=10,
        )
        if resp.status_code != 200:
            return []
        pages = resp.json().get("query", {}).get("pages", {})
        urls = []
        for p in sorted(pages.values(), key=lambda x: x.get("index", 99)):
            u = (p.get("original") or {}).get("source") or (p.get("thumbnail") or {}).get("source")
            if u and u not in used_urls and not u.lower().endswith((".svg", ".gif")):
                urls.append(u)
        return urls
    except Exception:
        return []


def _search_bing_images(query: str, used_urls: set) -> list[str]:
    try:
        headers = {
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36",
            "Accept-Language": "en-US,en;q=0.9",
        }
        resp = requests.get(
            "https://www.bing.com/images/search",
            params={
                "q": query,
                "form": "HDRSC2",
                "first": 1,
                "qft": "+filterui:photo-photo+filterui:imagesize-large",
            },
            headers=headers,
            timeout=12,
        )
        if resp.status_code != 200:
            return []
        urls = re.findall(r'murl&quot;:&quot;(https?://[^&]+?)&quot;', resp.text)
        clean = []
        for u in urls:
            low = u.lower()
            if u in used_urls:
                continue
            if any(b in low for b in BAD_IMG_DOMAINS):
                continue
            if low.endswith((".svg", ".gif", ".ico", ".png")):
                continue
            if not any(ext in low for ext in (".jpg", ".jpeg", ".webp")):
                continue
            clean.append(u)
        return clean
    except Exception:
        return []


def _search_wikimedia_images(query: str, used_urls: set) -> list[str]:
    try:
        headers = {"User-Agent": "FilmyNewsVideoBot/1.0 (https://rabigorkhali.com.np)"}
        resp = requests.get(
            "https://commons.wikimedia.org/w/api.php",
            params={
                "action": "query",
                "generator": "search",
                "gsrsearch": query,
                "gsrnamespace": 6,
                "gsrlimit": 8,
                "prop": "imageinfo",
                "iiprop": "url|size|mime",
                "format": "json",
            },
            headers=headers,
            timeout=12,
        )
        if resp.status_code != 200:
            return []
        pages = resp.json().get("query", {}).get("pages", {})
        urls = []
        for p in pages.values():
            info = (p.get("imageinfo") or [None])[0]
            if not info:
                continue
            u = info.get("url", "")
            mime = info.get("mime", "")
            if u and u not in used_urls and mime in ("image/jpeg", "image/png", "image/webp"):
                if info.get("width", 0) >= 900 and info.get("height", 0) >= 500:
                    urls.append(u)
        return urls
    except Exception:
        return []


def fetch_scene_image(prompt: str, genre: str, width: int, height: int, out_path: str, idx: int, api_key: str | None = None, topic: str = "", used_urls: set | None = None):
    if used_urls is None:
        used_urls = set()

    # Build a clean, photo-focused search query from the scene prompt + topic
    genre_hint = {
        "box_office": "Bollywood Hollywood movie theater",
        "upcoming_movies": "Bollywood Hollywood movie",
        "top_10_movies": "cinema movie scene",
        "actor_biography": "actor celebrity red carpet",
        "filmy_news": "Bollywood Hollywood cinema",
    }.get(genre, genre)

    # Prioritize the scene's exact visual prompt (e.g. "Top Gun Maverick film") so each movie gets its own poster!
    clean_visual = re.sub(r"[^a-zA-Z0-9\s\-']", " ", prompt).strip()
    short_words = [w for w in clean_visual.split() if len(w) > 2]
    queries = []
    if clean_visual:
        queries.append(" ".join(clean_visual.split()[:6]))
    if topic:
        clean_topic = re.split(r"[:—\-|]", topic)[0].strip()
        clean_topic = re.sub(r"\b(biography|collection|report|today|upcoming|movies|movie|best|top\s*\d+|of|latest|news|roundup)\b", "", clean_topic, flags=re.I).strip()
        if len(clean_topic) >= 3:
            queries.append(clean_topic)
        else:
            queries.append(topic.strip())
    if short_words:
        queries.append(" ".join(short_words[:3]))
    queries.append(genre_hint)
    queries.append("cinema movie theater")

    dl_headers = {
        "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36"
    }
    wiki_headers = {"User-Agent": "FilmyNewsVideoBot/1.0 (https://rabigorkhali.com.np)"}

    # 1. Try Wikimedia Commons HD photos first (real 1000px+ DSLR photos that fill the screen crisply)
    for q in queries[:3]:
        for u in _search_wikimedia_images(q, used_urls)[:6]:
            try:
                r = requests.get(u, headers=wiki_headers, timeout=10)
                if r.status_code == 200 and r.headers.get("content-type", "").startswith("image"):
                    if _save_fitted_photo(r.content, out_path, width, height, min_w=800, min_h=450):
                        used_urls.add(u)
                        return
            except Exception:
                continue

    # 2. Try Wikipedia pageimages (official movie posters & actor portraits; allow >= 300px for posters)
    for q in queries[:2]:
        for u in _search_wikipedia_images(q, used_urls)[:3]:
            try:
                r = requests.get(u, headers=wiki_headers, timeout=10)
                if r.status_code == 200 and r.headers.get("content-type", "").startswith("image"):
                    if _save_fitted_photo(r.content, out_path, width, height, min_w=300, min_h=300):
                        used_urls.add(u)
                        return
            except Exception:
                continue

    # 2. Try real internet JPEG photos via Bing Images
    for q in queries[:2]:
        for u in _search_bing_images(q, used_urls)[:6]:
            try:
                r = requests.get(u, headers=dl_headers, timeout=10)
                if r.status_code == 200 and r.headers.get("content-type", "").startswith("image"):
                    if _save_fitted_photo(r.content, out_path, width, height):
                        used_urls.add(u)
                        return
            except Exception:
                continue

    # 3. Optional Pollinations AI if API key is configured
    if api_key:
        cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
        encoded = urllib.parse.quote(f"{prompt}, {cfg['style']}")
        url = f"https://gen.pollinations.ai/image/{encoded}?width={width}&height={height}&seed={random.randint(1000,999999)}&nologo=true"
        try:
            r = requests.get(url, headers={"Authorization": f"Bearer {api_key}"}, timeout=60)
            if r.status_code == 200 and _save_fitted_photo(r.content, out_path, width, height):
                return
        except Exception:
            pass

    make_fallback_image(out_path, width, height, genre, prompt, idx)


def _fmt_ass_time(sec: float) -> str:
    sec = max(0.0, sec)
    h = int(sec // 3600)
    m = int((sec % 3600) // 60)
    s = int(sec % 60)
    cs = int(round((sec - int(sec)) * 100))
    if cs >= 100:
        cs = 99
    return f"{h}:{m:02d}:{s:02d}.{cs:02d}"


def write_scene_ass(ass_path: str, narration: str, duration: float, width: int, height: int):
    """Create timed ASS subtitles rendered AFTER zoompan so text is never cropped."""
    words = narration.split()
    chunk_size = 9 if width >= height else 6
    chunks = [" ".join(words[i:i + chunk_size]) for i in range(0, len(words), chunk_size)] or [narration]

    total_chars = sum(len(c) for c in chunks) or 1
    speak_dur = max(1.0, duration - 0.35)

    font_size = 38 if width >= height else 34
    margin_lr = 80 if width >= height else 50
    margin_v = 48 if width >= height else 160

    header = (
        "[Script Info]\n"
        "ScriptType: v4.00+\n"
        f"PlayResX: {width}\n"
        f"PlayResY: {height}\n"
        "WrapStyle: 1\n"
        "ScaledBorderAndShadow: yes\n\n"
        "[V4+ Styles]\n"
        "Format: Name, Fontname, Fontsize, PrimaryColour, SecondaryColour, OutlineColour, BackColour, "
        "Bold, Italic, Underline, StrikeOut, ScaleX, ScaleY, Spacing, Angle, BorderStyle, Outline, Shadow, "
        "Alignment, MarginL, MarginR, MarginV, Encoding\n"
        f"Style: Default,DejaVu Sans,{font_size},&H00FFFFFF,&H000000FF,&H00000000,&H96000000,"
        f"-1,0,0,0,100,100,0,0,3,2,0,2,{margin_lr},{margin_lr},{margin_v},1\n\n"
        "[Events]\n"
        "Format: Layer, Start, End, Style, Name, MarginL, MarginR, MarginV, Effect, Text\n"
    )

    lines = [header]
    t = 0.0
    for idx, chunk in enumerate(chunks):
        part_dur = speak_dur * (len(chunk) / total_chars)
        end_t = speak_dur if idx == len(chunks) - 1 else (t + part_dur)
        safe_text = chunk.replace("\\", "\\\\").replace("{", "\\{").replace("}", "\\}")
        lines.append(f"Dialogue: 0,{_fmt_ass_time(t)},{_fmt_ass_time(end_t)},Default,,0,0,0,,{safe_text}\n")
        t = end_t

    with open(ass_path, "w", encoding="utf-8") as f:
        f.writelines(lines)


async def synth_audio(text: str, voice: str, rate: str, pitch: str, out_mp3: str):
    comm = edge_tts.Communicate(text=text, voice=voice, rate=rate, pitch=pitch)
    await comm.save(out_mp3)


def get_audio_duration(ffmpeg_exe: str, audio_path: str) -> float:
    proc = subprocess.run(
        [ffmpeg_exe, "-i", audio_path],
        stdout=subprocess.PIPE,
        stderr=subprocess.PIPE,
        text=True,
    )
    m = re.search(r"Duration:\s*(\d+):(\d+):(\d+\.\d+)", proc.stderr)
    if m:
        return int(m.group(1)) * 3600 + int(m.group(2)) * 60 + float(m.group(3))
    return 4.0


def make_thumbnail_image(base_img_path: str, out_path: str, title_text: str, width: int, height: int, genre: str):
    """Create a crisp YouTube-style thumbnail still image displaying the exact topic/title text."""
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    accent = cfg["colors"][2]

    with Image.open(base_img_path).convert("RGBA") as base:
        base = ImageOps.fit(base, (width, height), method=Image.Resampling.LANCZOS)
        # Dark gradient overlay so thumbnail text pops cleanly
        dark = Image.new("RGBA", (width, height), (0, 0, 0, 145))
        img = Image.alpha_composite(base, dark)
        draw = ImageDraw.Draw(img)

        font_size = max(48, int(width * 0.068)) if width >= height else max(46, int(width * 0.085))
        font = None
        for fp in (
            "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf",
            "/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf",
        ):
            if os.path.exists(fp):
                font = ImageFont.truetype(fp, font_size)
                break
        if font is None:
            font = ImageFont.load_default()

        max_chars = 22 if width >= height else 15
        lines = textwrap.wrap(title_text.strip(), width=max_chars)[:5]
        line_h = int(font_size * 1.28)
        total_h = len(lines) * line_h
        pad_y = 36
        box_h = total_h + pad_y * 2
        box_y = (height - box_h) // 2

        # Sleek semi-opaque card + accent bar
        box_x1 = int(width * 0.07)
        box_x2 = int(width * 0.93)
        draw.rounded_rectangle([box_x1, box_y, box_x2, box_y + box_h], radius=24, fill=(10, 10, 18, 195), outline=(accent[0], accent[1], accent[2], 240), width=5)

        y = box_y + pad_y
        for line in lines:
            bbox = draw.textbbox((0, 0), line, font=font)
            tw = bbox[2] - bbox[0]
            x = (width - tw) // 2
            draw.text((x + 4, y + 4), line, font=font, fill=(0, 0, 0, 240))
            draw.text((x, y), line, font=font, fill=(255, 255, 255, 255))
            y += line_h

        img.convert("RGB").save(out_path, "JPEG", quality=94)


def build_video(genre: str, topic: str | None, fmt: str, output_mp4: str, meta_output: str, api_key: str | None = None, custom_script: str | None = None):
    ffmpeg_exe = imageio_ffmpeg.get_ffmpeg_exe()
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    long_form = fmt != "shorts"
    width, height = (1280, 720) if long_form else (720, 1280)

    script = generate_script(genre, topic, long_form, custom_script)
    os.makedirs(os.path.dirname(os.path.abspath(output_mp4)), exist_ok=True)

    total = 0.0
    used_urls = set()
    with tempfile.TemporaryDirectory() as tmp:
        segment_files = []

        # 3-second still thumbnail intro with voiceover for the exact Topic input (or video title if blank)
        thumb_text = (topic or "").strip() or script["title"]
        thumb_bg = os.path.join(tmp, "thumb_bg.jpg")
        thumb_img = os.path.join(tmp, "thumb.jpg")
        thumb_mp3 = os.path.join(tmp, "thumb.mp3")
        thumb_seg = os.path.join(tmp, "seg_thumb.mp4")
        fetch_scene_image(thumb_text, genre, width, height, thumb_bg, 999, api_key, topic or "", used_urls)
        make_thumbnail_image(thumb_bg, thumb_img, thumb_text, width, height, genre)
        asyncio.run(synth_audio(thumb_text, cfg["voice"], cfg["rate"], cfg["pitch"], thumb_mp3))
        thumb_audio_dur = get_audio_duration(ffmpeg_exe, thumb_mp3)
        # Fit voiceover cleanly within 3.0s (speed up slightly if longer, pad with silence if shorter)
        if thumb_audio_dur > 2.85:
            tempo = min(2.0, thumb_audio_dur / 2.85)
            af = f"atempo={tempo:.3f},apad=whole_dur=3.0"
        else:
            af = "apad=whole_dur=3.0"
        subprocess.run(
            [
                ffmpeg_exe,
                "-y",
                "-loop", "1",
                "-i", thumb_img,
                "-i", thumb_mp3,
                "-t", "3.00",
                "-vf", f"scale={width}:{height}",
                "-af", af,
                "-r", "24",
                "-c:v", "libx264",
                "-crf", "20",
                "-preset", "veryfast",
                "-pix_fmt", "yuv420p",
                "-c:a", "aac",
                "-b:a", "128k",
                "-ar", "44100",
                "-ac", "2",
                thumb_seg,
            ],
            check=True,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        segment_files.append(thumb_seg)
        total += 3.0
        for idx, (narration, visual_prompt) in enumerate(script["scenes"]):
            img_path = os.path.join(tmp, f"scene_{idx}.jpg")
            mp3_path = os.path.join(tmp, f"scene_{idx}.mp3")
            ass_path = os.path.join(tmp, f"scene_{idx}.ass")
            seg_path = os.path.join(tmp, f"seg_{idx}.mp4")

            fetch_scene_image(visual_prompt, genre, width, height, img_path, idx, api_key, topic or "", used_urls)

            asyncio.run(synth_audio(narration, cfg["voice"], cfg["rate"], cfg["pitch"], mp3_path))
            dur = max(2.8, get_audio_duration(ffmpeg_exe, mp3_path) + 0.4)
            total += dur
            print(f"scene {idx + 1}/{len(script['scenes'])} {dur:.1f}s (total {total:.1f}s)", file=sys.stderr, flush=True)

            write_scene_ass(ass_path, narration, dur, width, height)

            fps = 24
            frames = int(dur * fps)
            if idx % 2 == 0:
                zp = f"zoompan=z='min(zoom+0.0005,1.12)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d={frames}:s={width}x{height}:fps={fps}"
            else:
                zp = f"zoompan=z='if(lte(on,1),1.12,max(1.0,zoom-0.0005))':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d={frames}:s={width}x{height}:fps={fps}"

            ass_escaped = ass_path.replace("\\", "/").replace(":", "\\:")
            vf = f"scale={width}:{height},{zp},ass='{ass_escaped}'"

            cmd = [
                ffmpeg_exe,
                "-y",
                "-loop", "1",
                "-i", img_path,
                "-i", mp3_path,
                "-vf", vf,
                "-t", f"{dur:.2f}",
                "-c:v", "libx264",
                "-crf", "20",
                "-preset", "veryfast",
                "-pix_fmt", "yuv420p",
                "-c:a", "aac",
                "-b:a", "128k",
                "-ar", "44100",
                "-ac", "2",
                "-shortest",
                seg_path,
            ]
            subprocess.run(cmd, check=True, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
            segment_files.append(seg_path)

        # 3-second still outro with text & voiceover: "Subscribe for more"
        outro_text = "Subscribe for More!"
        outro_img = os.path.join(tmp, "outro.jpg")
        outro_mp3 = os.path.join(tmp, "outro.mp3")
        outro_seg = os.path.join(tmp, "seg_outro.mp4")
        make_thumbnail_image(thumb_bg, outro_img, outro_text, width, height, genre)
        asyncio.run(synth_audio("Subscribe for more!", cfg["voice"], cfg["rate"], cfg["pitch"], outro_mp3))
        outro_dur = max(3.0, get_audio_duration(ffmpeg_exe, outro_mp3) + 0.4)
        subprocess.run(
            [
                ffmpeg_exe,
                "-y",
                "-loop", "1",
                "-i", outro_img,
                "-i", outro_mp3,
                "-t", f"{outro_dur:.2f}",
                "-vf", f"scale={width}:{height}",
                "-af", f"apad=whole_dur={outro_dur:.2f}",
                "-r", "24",
                "-c:v", "libx264",
                "-crf", "20",
                "-preset", "veryfast",
                "-pix_fmt", "yuv420p",
                "-c:a", "aac",
                "-b:a", "128k",
                "-ar", "44100",
                "-ac", "2",
                outro_seg,
            ],
            check=True,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        segment_files.append(outro_seg)
        total += outro_dur

        concat_list = os.path.join(tmp, "concat.txt")
        with open(concat_list, "w") as f:
            for seg in segment_files:
                f.write(f"file '{seg}'\n")

        subprocess.run(
            [
                ffmpeg_exe,
                "-y",
                "-f", "concat",
                "-safe", "0",
                "-i", concat_list,
                "-c", "copy",
                "-movflags", "+faststart",
                output_mp4,
            ],
            check=True,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )

    print(f"DONE total_duration={total / 60:.1f}min scenes={len(script['scenes'])}", file=sys.stderr, flush=True)

    with open(meta_output, "w") as f:
        json.dump(
            {
                "title": script["title"],
                "description": script["description"],
                "tags": script["tags"],
            },
            f,
            indent=2,
        )


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--genre", default="horror")
    parser.add_argument("--topic", default="")
    parser.add_argument("--format", default="landscape", choices=["shorts", "landscape"])
    parser.add_argument("--output", required=True)
    parser.add_argument("--meta-output", required=True)
    parser.add_argument("--api-key", default=os.environ.get("POLLINATIONS_API_KEY", ""))
    parser.add_argument("--script-file", default="")
    args = parser.parse_args()

    custom_script = ""
    if args.script_file and os.path.exists(args.script_file):
        with open(args.script_file, "r", encoding="utf-8") as f:
            custom_script = f.read()

    build_video(args.genre.lower(), args.topic, args.format, args.output, args.meta_output, args.api_key or None, custom_script or None)


if __name__ == "__main__":
    main()
