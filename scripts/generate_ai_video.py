#!/usr/bin/env python3
"""
Free AI Video Generator (Horror, Action, Cartoon, Comedy, or any custom topic).
Formats:
  - shorts    : 9:16, 4 scenes (~30-45 sec)
  - landscape : 16:9 long-form, 50 scenes across 10 chapters (~5-30 min)
Uses:
  - Pollinations AI (free, no API key) for chunked chapter scripts & scene images, with long built-in fallbacks
  - edge-tts (Microsoft neural TTS, free) for voiceover
  - FFmpeg (via imageio-ffmpeg) for Ken Burns motion + synced ASS subtitles (never cropped) + MP4 encoding
"""

import argparse
import asyncio
import html
import json
import os
import random
import re
import shutil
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
    "song": {
        "voice": "en-US-JennyNeural",
        "rate": "-5%",
        "pitch": "+0Hz",
        "style": "cinematic music video, bright stage lights, glossy bollywood and hollywood film look, high detail",
        "colors": [(120, 30, 150), (230, 60, 110), (250, 200, 80)],
        "tags": ["song", "music", "lyrics", "originalsong", "lyricvideo", "filmysong"],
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


_HTTP_HEADERS = {
    "User-Agent": "RankingJournalBot/1.0 (ai-video; +https://rabigorkhali.com.np)",
    "Accept": "application/json,text/xml,application/xml,text/html;q=0.9,*/*;q=0.8",
}


def _http_get(url: str, params: dict | None = None, timeout: int = 12) -> requests.Response | None:
    try:
        resp = requests.get(url, params=params, timeout=timeout, headers=_HTTP_HEADERS)
        if resp.status_code == 200 and resp.content:
            return resp
    except Exception:
        return None
    return None


def _topic_search_variants(topic_text: str) -> list[str]:
    """Build Wikipedia/search query variants from a verbose video topic."""
    q = re.sub(r"\s+", " ", (topic_text or "").strip())
    variants = []
    if q:
        variants.append(q)
    # Strip common video-topic fluff so "Pathaan box office collection" → "Pathaan"
    core = re.sub(
        r"\b(box\s*office|collection|collections|budget|review|reviews|trailer|biography|bio|"
        r"life\s*story|net\s*worth|latest\s*news|news|update|updates|explained|top\s*\d+|"
        r"best|worst|upcoming|release\s*date|filmography|movies?|films?)\b",
        " ",
        q,
        flags=re.I,
    )
    core = re.sub(r"\s+", " ", core).strip(" :-|,.")
    if core and core.lower() not in {v.lower() for v in variants}:
        variants.append(core)
    # Prefer film-page slugs when the topic looks cinematic
    if core and len(core.split()) <= 6:
        variants.append(f"{core} (film)")
        variants.append(f"{core} film")
    return variants[:5]


def _wiki_summary_extract(title_or_slug: str) -> str:
    slug = title_or_slug.strip().replace(" ", "_")
    if not slug:
        return ""
    resp = _http_get(f"https://en.wikipedia.org/api/rest_v1/page/summary/{urllib.parse.quote(slug)}")
    if resp is None:
        return ""
    try:
        data = resp.json()
        if data.get("type") == "disambiguation":
            return ""
        return (data.get("extract") or "").strip()
    except Exception:
        return ""


def _fetch_wikipedia_research(topic_text: str) -> list[str]:
    """Pull Wikipedia summary + search extracts for the topic (free, no API key)."""
    facts: list[str] = []
    variants = _topic_search_variants(topic_text)
    if not variants:
        return facts
    core = variants[1] if len(variants) > 1 else variants[0]
    core_tokens = [t.lower() for t in re.findall(r"[A-Za-z0-9']+", core) if len(t) > 2]

    # 1) Direct summary for exact / cleaned topic titles (incl. "X (film)")
    for variant in variants:
        extract = _wiki_summary_extract(variant)
        if extract:
            facts.append(extract)
            filmography = _wiki_summary_extract(f"{variant.replace(' (film)', '')} filmography")
            if filmography:
                facts.append(f"Filmography: {filmography}")
            break

    # 2) Search for best matching pages and pull extracts
    titles = []
    search_queries = [variants[0]]
    if core and core.lower() != variants[0].lower():
        search_queries.append(core)
    if core:
        search_queries.append(f"{core} film")
    for variant in search_queries[:3]:
        search_resp = _http_get(
            "https://en.wikipedia.org/w/api.php",
            {
                "action": "query",
                "list": "search",
                "srsearch": variant,
                "srlimit": 6,
                "format": "json",
            },
        )
        if search_resp is None:
            continue
        try:
            for hit in (search_resp.json().get("query", {}) or {}).get("search", [])[:6]:
                t = (hit.get("title") or "").strip()
                if t and t.lower() not in {x.lower() for x in titles}:
                    titles.append(t)
        except Exception:
            pass

    # Prefer titles that mention the core topic / look like the film or person page
    def _title_score(t: str) -> tuple:
        low = t.lower()
        token_hits = sum(1 for tok in core_tokens if tok in low)
        filmish = 1 if "(film)" in low or low.endswith(" film") else 0
        generic_list = 1 if low.startswith("list of") else 0
        return (-token_hits, -filmish, generic_list, len(t))

    titles = sorted(titles, key=_title_score)

    if titles:
        extract_resp = _http_get(
            "https://en.wikipedia.org/w/api.php",
            {
                "action": "query",
                "prop": "extracts",
                "exintro": 1,
                "explaintext": 1,
                "titles": "|".join(titles[:5]),
                "format": "json",
            },
        )
        if extract_resp is not None:
            try:
                pages = (extract_resp.json().get("query", {}) or {}).get("pages", {})
                # Keep page order by our scored title list
                by_title = {(p.get("title") or ""): p for p in pages.values()}
                ordered = [by_title[t] for t in titles if t in by_title] or list(pages.values())
                for page in ordered:
                    extract = re.sub(r"\s+", " ", (page.get("extract") or "").strip())
                    if len(extract) >= 80:
                        title = (page.get("title") or "").strip()
                        chunk = f"{title}: {extract}" if title else extract
                        if chunk not in facts and not any(chunk[:120] in f for f in facts):
                            facts.append(chunk[:1200])
            except Exception:
                pass

    return facts[:6]


def _fetch_duckduckgo_research(topic_text: str) -> list[str]:
    """DuckDuckGo Instant Answer API (free, no key)."""
    facts: list[str] = []
    q = (topic_text or "").strip()
    if len(q) < 2:
        return facts
    resp = _http_get(
        "https://api.duckduckgo.com/",
        {"q": q, "format": "json", "no_html": 1, "skip_disambig": 1},
        timeout=12,
    )
    if resp is None:
        return facts
    try:
        data = resp.json()
    except Exception:
        return facts

    abstract = (data.get("AbstractText") or "").strip()
    if abstract:
        source = (data.get("AbstractSource") or "Web").strip()
        facts.append(f"{source}: {abstract}")

    for item in (data.get("RelatedTopics") or [])[:6]:
        if isinstance(item, dict):
            text = (item.get("Text") or "").strip()
            if len(text) >= 40:
                facts.append(text)
            topics = item.get("Topics")
            if isinstance(topics, list):
                for sub in topics[:3]:
                    if isinstance(sub, dict):
                        st = (sub.get("Text") or "").strip()
                        if len(st) >= 40:
                            facts.append(st)
    return facts[:8]


def _fetch_news_headlines(genre: str, topic_text: str) -> list[str]:
    """Google News RSS headlines for the topic (+ genre defaults)."""
    cfg = GENRE_CONFIG.get(genre, {})
    queries = []
    if topic_text:
        queries.append(topic_text)
        queries.append(f"{topic_text} latest news")
    queries.extend(cfg.get("rss_queries", []))
    headlines: list[str] = []
    seen = set()
    for q in queries[:3]:
        resp = _http_get(
            f"https://news.google.com/rss/search?q={urllib.parse.quote(q)}&hl=en-IN&gl=IN&ceid=IN:en",
            timeout=10,
        )
        if resp is None or not resp.text:
            continue
        try:
            root = ET.fromstring(resp.text)
            for item in root.findall(".//item")[:6]:
                t = re.sub(r"\s+", " ", (item.findtext("title") or "").strip())
                key = t.lower()
                if t and key not in seen:
                    seen.add(key)
                    headlines.append(t)
        except Exception:
            pass
    return headlines[:10]


def research_topic(genre: str, topic_text: str) -> str:
    """
    Search the public web for the topic and return a compact research brief
    the script LLM (and fallbacks) must use as factual ground truth.
    """
    q = re.sub(r"\s+", " ", (topic_text or "").strip())
    if len(q) < 2:
        q = genre.replace("_", " ")

    parts: list[str] = []
    wiki = _fetch_wikipedia_research(q)
    if wiki:
        parts.append("WIKIPEDIA FACTS:\n- " + "\n- ".join(wiki[:4]))

    ddg = _fetch_duckduckgo_research(q)
    if ddg:
        parts.append("WEB FACTS:\n- " + "\n- ".join(ddg[:5]))

    news = _fetch_news_headlines(genre, q)
    if news:
        parts.append("RECENT HEADLINES:\n- " + "\n- ".join(news[:8]))

    if not parts:
        return ""

    brief = (
        f"RESEARCH BRIEF for '{q}' (use ONLY these real facts; do not invent empty filler):\n"
        + "\n\n".join(parts)
    )
    # Keep prompt size manageable for free LLM endpoints
    return brief[:5500]


def fetch_live_film_news(genre: str, topic_text: str) -> str:
    """Backward-compatible alias — now does full Wikipedia/web/news research."""
    return research_topic(genre, topic_text)


def _scenes_from_research(topic_text: str, research: str, scenes_needed: int, genre: str) -> list[tuple[str, str]]:
    """Build narration scenes directly from researched facts when the LLM fails."""
    if not research:
        return []
    bullets: list[str] = []
    for line in research.splitlines():
        line = line.strip(" -•\t")
        if len(line) < 40:
            continue
        if line.endswith(":") and line.isupper():
            continue
        if line.startswith("RESEARCH BRIEF") or line.startswith("WIKIPEDIA") or line.startswith("WEB FACTS") or line.startswith("RECENT"):
            continue
        bullets.append(re.sub(r"\s+", " ", line)[:420])

    # Also split long paragraphs into sentence chunks
    chunks: list[str] = []
    for b in bullets:
        sentences = re.split(r"(?<=[.!?])\s+", b)
        buf = ""
        for s in sentences:
            if not s:
                continue
            if len((buf + " " + s).split()) <= 55:
                buf = (buf + " " + s).strip()
            else:
                if buf:
                    chunks.append(buf)
                buf = s
        if buf:
            chunks.append(buf)

    if not chunks:
        return []

    topic = (topic_text or genre.replace("_", " ")).strip()
    angle_name, angle_brief = _editorial_angle(topic)
    scenes: list[tuple[str, str]] = []
    intro = (
        f"On The Ranking Journal we're examining {topic} through {angle_name}. {angle_brief} "
        f"Here is what the researched record actually shows."
    )
    scenes.append((intro, topic))
    for chunk in chunks[: max(1, scenes_needed - 2)]:
        scenes.append((chunk, topic))
    scenes.append(
        (
            f"That is the Ranking Journal read on {topic}: evidence first, then judgment. "
            f"Which detail surprised you most — and do you buy the mainstream narrative?",
            topic,
        )
    )
    return scenes[:scenes_needed]


YPP_EDITORIAL_RULES = (
    "YouTube Partner Program authenticity rules (must follow): "
    "Write as The Ranking Journal's editorial host with a clear point of view — not a neutral robot reading facts. "
    "Every scene must add analysis, comparison, context, or a reasoned take (why a number matters, what changed, what surprised the industry). "
    "Ban template filler: never open with 'Welcome to today's…', never say only 'Budget X. Box office Y.' without interpretation, "
    "never reuse the same sentence skeleton across scenes. "
    "Vary sentence rhythm and scene openings. Prefer educational value over hype. "
    "Do not sound mass-produced or interchangeable with other ranking channels."
)

EDITORIAL_ANGLES = [
    ("Risk vs Reward", "Treat each film as a financial bet: did the spend justify the return, and what does that say about the career?"),
    ("Career Turning Points", "Frame the story as a career arc — which projects locked in stardom, which stalled momentum, and why."),
    ("Hits That Rewrote the Rules", "Focus on films that changed audience expectations, franchise math, or the star's brand."),
    ("When Big Numbers Mislead", "Challenge surface box-office figures — adjust for hype, legs, overseas mix, and true profitability signals."),
    ("Craft Over Noise", "Balance commerce with craft: performances, direction, and cultural impact — not only grosses."),
    ("Before / After Momentum", "Compare early-career risks with later tentpoles and show how the strategy evolved."),
]


def _editorial_angle(seed_text: str) -> tuple[str, str]:
    key = abs(hash((seed_text or "cinema").lower())) % len(EDITORIAL_ANGLES)
    return EDITORIAL_ANGLES[key]


def _seo_youtube_title(topic: str, editorial_title: str, genre: str = "") -> str:
    """Prefer searchable topic keywords first so videos can be found in YouTube search."""
    topic = re.sub(r"\s+", " ", (topic or "").strip())
    editorial = re.sub(r"\s+", " ", (editorial_title or "").strip())
    # Drop weak template suffixes that hurt CTR/search
    editorial = re.sub(
        r"\s*[—\-:]\s*(What the Numbers Really Say|Hits That Rewrote the Rules|"
        r"When Big Numbers Mislead|Career Turning Points|Risk vs Reward)\s*$",
        "",
        editorial,
        flags=re.I,
    ).strip(" :-|")

    if topic and len(topic) >= 8:
        # If editorial already leads with the topic, keep a tightened version
        if editorial and topic.lower()[:18] in editorial.lower():
            base = editorial
        else:
            hook = editorial
            # Avoid duplicating the whole topic inside the hook
            if hook and topic.lower() not in hook.lower():
                base = f"{topic} | {hook}" if hook and hook.lower() != topic.lower() else topic
            else:
                base = hook or topic
    else:
        base = editorial or topic or genre.replace("_", " ").title()

    base = re.sub(r"\s+", " ", base).strip(" |:-")
    # YouTube truncates ~100 chars in search; keep punchy
    if len(base) > 90:
        base = base[:87].rstrip(" |:-") + "..."
    return base[:95]


def _seo_tags(topic: str, genre: str, extra: list | None = None) -> list[str]:
    tags: list[str] = []
    raw = re.findall(r"[A-Za-z0-9']+", topic or "")
    # Multi-word chunks from topic
    if topic:
        tags.append(topic.strip()[:60])
    for i in range(len(raw) - 1):
        pair = f"{raw[i]} {raw[i+1]}"
        if len(pair) >= 5:
            tags.append(pair)
    tags.extend(raw)
    tags.extend(
        [
            genre.replace("_", " "),
            "bollywood",
            "hollywood",
            "box office",
            "movie analysis",
            "film facts",
            "Ranking Journal",
            "cinema explained",
        ]
    )
    if extra:
        tags.extend([str(x) for x in extra if x])
    # Dedupe case-insensitively, keep order, YouTube max useful ~15
    out = []
    seen = set()
    for t in tags:
        key = re.sub(r"\s+", " ", str(t).strip().lower())
        if len(key) < 2 or key in seen:
            continue
        seen.add(key)
        out.append(str(t).strip()[:60])
        if len(out) >= 15:
            break
    return out


def _ypp_description(
    title: str,
    body: str,
    tags_line: str = "#bollywood #hollywood #filmanalysis #boxoffice",
    topic: str = "",
    is_short: bool = False,
) -> str:
    """YouTube description optimized for search + required-style AI disclosure."""
    body = (body or "").strip()
    topic_line = (topic or title or "").strip()
    shorts_line = "\n#Shorts #YTShorts #ShortsVideo" if is_short else ""
    search_blob = ", ".join(
        x for x in [
            topic_line,
            "box office collection",
            "movie budget",
            "bollywood hollywood analysis",
        ] if x
    )
    return (
        f"{title}\n\n"
        f"{body}\n\n"
        f"Search topics: {search_blob}\n\n"
        "Like & subscribe to The Ranking Journal for researched film rankings, "
        "box office breakdowns, and cinema analysis.\n\n"
        "This Ranking Journal editorial uses researched public figures and original analysis — "
        "not a recycled clip dump. Numbers are approximate industry reports and may vary by source.\n\n"
        "Altered or synthetic media disclosure: narration and some visuals are AI-assisted; "
        "editorial framing and research synthesis are produced for this channel.\n\n"
        f"{tags_line}{shorts_line}"
    )


def _ask_llm_chapter(genre: str, topic_text: str, chapter_num: int, total_chapters: int, prev_summary: str, scenes_per_chapter: int, words_min: int, words_max: int, news_context: str = ""):
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    angle_name, angle_brief = _editorial_angle(topic_text or genre)
    default_arc = [
        "Cold open with a sharp thesis — state the editorial angle in the first scene, not a generic welcome.",
        "Context: give viewers the history or industry backdrop they need to judge the claim.",
        "Evidence: walk through concrete films, figures, or events that support the thesis.",
        "Comparison: contrast two eras, markets, or titles so the analysis feels original.",
        "Counterpoint: acknowledge a myth, overrated hit, or misleading headline and correct it.",
        "Deep dive: unpack the single most important midpoint detail with clear reasoning.",
        "Peak insight: deliver the biggest ranking Journal takeaway or surprising ranking payoff.",
        "Aftermath: cover industry consequences, audience shifts, or later updates.",
        "Synthesis: connect earlier evidence back to the thesis in a fresh way.",
        "Close with a memorable judgment and a specific question that invites debate — not a generic subscribe line alone.",
    ]
    arc = cfg.get("chapter_beats") or default_arc
    if total_chapters == 1:
        stage = (
            "Complete editorial video: Scene 1 states a unique thesis tied to the topic, "
            "middle scenes prove it with distinct researched examples (for a Top N list, cover all N with analysis, not one-line labels), "
            "final scene delivers a clear judgment and debate prompt."
        )
    else:
        # Map N chapters evenly across the arc so longer 5-30 min videos stay structured
        stage_idx = int(round((chapter_num - 1) * (len(arc) - 1) / max(1, total_chapters - 1)))
        stage = arc[min(stage_idx, len(arc) - 1)]

    genre_label = genre.replace("_", " ")
    topic_rule = (
        f" The ENTIRE video and every single scene MUST revolve strictly around the topic: '{topic_text}'. "
        f"Do NOT drift into unrelated topics. Mention '{topic_text}' naturally throughout."
        if topic_text
        else ""
    )
    completion_rule = (
        " This is a complete single-part editorial: cover EVERY item requested in the topic (e.g., all 5 movies for 'Top 5') "
        "with analysis for each, and end with a clear judgment."
        if total_chapters == 1
        else (
            " End the final scene with a clear judgment and debate prompt."
            if chapter_num == total_chapters
            else ""
        )
    )
    research_rule = ""
    if news_context:
        research_rule = (
            " GROUND EVERY SCENE in the RESEARCH BRIEF below. Use real names, titles, dates, numbers, and events from it. "
            "Then ADD original Ranking Journal interpretation — never dump facts without saying why they matter. "
            "Do NOT invent empty filler, do NOT say you lack information, and do NOT write vague generic cinema talk. "
            "If the brief is long, pick the most relevant facts for this chapter's focus.\n\n"
            f"{news_context}\n\n"
        )
    prompt = (
        f"Write Chapter {chapter_num} of {total_chapters} for a YouTube {genre_label} EDITORIAL"
        + (f" about '{topic_text}'" if topic_text else "")
        + f". Editorial angle for THIS video (unique — follow it): {angle_name}. {angle_brief}"
        + f" {YPP_EDITORIAL_RULES}"
        + f"{topic_rule}{completion_rule} Chapter focus: {stage}"
        + research_rule
        + (f" Previous chapter summary: {prev_summary}" if prev_summary else "")
        + f" Return ONLY valid JSON with keys: "
        + (
            '"title" (unique non-template YouTube title under 70 chars — avoid repeating '
            '"Movies: Budgets & Box Office"; prefer analytical titles), '
            '"description" (3 sentences explaining the editorial thesis + hashtags), '
            if chapter_num == 1
            else ""
        )
        + '"summary" (1 sentence summary of this chapter), '
        + f'"scenes" (array of exactly {scenes_per_chapter} objects, each with "narration" of {words_min}-{words_max} words '
        + 'packed with analysis — not bullet-label speech — '
        + 'and "visual" exact photo search title anchored to the main topic AND this scene\'s narration — '
        + 'if the scene talks about a specific movie, write "<Movie Name> film", if an actor/person write "<Person Name>", '
        + 'otherwise combine the main topic with 2-3 visual keywords from the narration (never generic words alone like "box office" or "cinema"). No markdown fences, JSON only.'
    )

    for attempt in range(2):
        try:
            resp = requests.post(
                "https://text.pollinations.ai/",
                json={
                    "messages": [
                        {
                            "role": "system",
                            "content": (
                                "You output strict, valid JSON only. "
                                "Write original editorial narration that would pass YouTube's authenticity/monetization review: "
                                "insightful, non-repetitive, research-grounded, never template spam."
                            ),
                        },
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


SONG_SECTION_VOICE = {
    "chorus": ("-2%", "+6Hz"),
    "bridge": ("-6%", "+3Hz"),
    "verse": ("-7%", "+0Hz"),
}


def _ask_llm_lyrics(topic_text: str, prompt_text: str) -> dict | None:
    prompt = (
        f"Write an original, catchy, rhyming song about: {topic_text or 'a fun filmy story'}. "
        + (f"Follow these instructions closely: {prompt_text[:1500]}. " if prompt_text else "")
        + "Structure exactly: Verse 1 (4 lines), Chorus (4 lines), Verse 2 (4 lines), Chorus (4 lines), Bridge (2 lines), Chorus (4 lines). "
        + "Each line 6-10 words, singable, natural rhythm, rhyming within each verse and chorus. Name the topic in the chorus. Do not put section names inside the text. "
        + 'Return ONLY valid JSON: {"title": "catchy song title under 70 chars", "description": "2 sentences with hashtags", '
        + '"lines": [{"section": "verse|chorus|bridge", "text": "lyric line", '
        + '"visual": "exact Wikipedia/photo search title: for a specific movie write ONLY \'<Movie Name> film\', for an actor write ONLY \'<Actor Name>\', otherwise 3-5 clean keywords"}]}. No markdown fences.'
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
                timeout=60,
            )
            if resp.status_code == 200 and resp.text.strip():
                raw = re.sub(r"^```(?:json)?\s*|\s*```$", "", resp.text.strip(), flags=re.S)
                data = json.loads(raw)
                if isinstance(data, dict) and isinstance(data.get("lines"), list) and len(data["lines"]) >= 10:
                    return data
        except Exception:
            pass
        if attempt == 0:
            time.sleep(3)
    return None


def _fallback_lyric_lines(topic_text: str) -> list[tuple[str, str, str]]:
    t = topic_text or "the big screen"
    raw = [
        ("verse", "Lights go down and the story starts tonight"),
        ("verse", f"Every frame is calling out for {t}"),
        ("verse", "Step into the glow and let the music play"),
        ("verse", "Hearts beat louder when the curtain moves away"),
        ("chorus", f"Sing it loud for {t}, let the rhythm rise"),
        ("chorus", "Every dream on screen is reaching for the skies"),
        ("chorus", "Hands up high and feel the beat go on"),
        ("chorus", "This is the night the whole wide world is drawn"),
        ("verse", "Stories of the stars come rolling in"),
        ("verse", "Every heartbeat echoes the drum and the din"),
        ("verse", "Turn it up and let the cinema sing"),
        ("verse", "Feel the magic that the silver screen can bring"),
        ("chorus", f"Sing it loud for {t}, let the rhythm rise"),
        ("chorus", "Every dream on screen is reaching for the skies"),
        ("chorus", "Hands up high and feel the beat go on"),
        ("chorus", "This is the night the whole wide world is drawn"),
    ]
    return [(sec, text, topic_text or text) for sec, text in raw]


def generate_song_script(topic: str | None, custom_script: str | None = None) -> dict:
    topic_text = (topic or "").strip()
    prompt_text = (custom_script or "").strip()
    data = _ask_llm_lyrics(topic_text, prompt_text) or {}

    lines = []
    for item in (data.get("lines") or [])[:32]:
        if not isinstance(item, dict):
            continue
        text = re.sub(r"\s+", " ", str(item.get("text", ""))).strip()
        if len(text.split()) >= 3:
            section = str(item.get("section", "verse")).lower()
            visual = str(item.get("visual", "")).strip() or text
            lines.append((section, text, visual))
    if len(lines) < 10:
        lines = _fallback_lyric_lines(topic_text)
        data = {}

    title = str(data.get("title") or "").strip() or f"{(topic_text or 'Filmy Song')[:60]} | Official Song"
    description = str(data.get("description") or "").strip() or f"{title}\n\n#song #bollywood #hollywood"
    cfg = GENRE_CONFIG["song"]
    return {
        "title": title[:90],
        "description": description,
        "tags": list(dict.fromkeys(cfg["tags"] + ([topic_text] if topic_text else []))),
        "scenes": [(text, visual) for _, text, visual in lines],
        "voice_styles": [SONG_SECTION_VOICE.get(sec, SONG_SECTION_VOICE["verse"]) for sec, _, _ in lines],
    }


def mux_song_backing(ffmpeg_exe: str, joined_mp4: str, output_mp4: str, total_sec: float, tmp: str):
    """Synthesize a simple chord-progression beat (pad, bass, kick, hat) and mix it under the sung vocals."""
    import wave

    import numpy as np

    sr = 44100
    beat = 60.0 / 96
    bar = 4 * beat
    n = int((total_sec + 2) * sr)
    out = np.zeros(n, dtype=np.float32)
    rng = np.random.default_rng(7)
    chords = [(57, 60, 64), (53, 57, 60), (48, 52, 55), (55, 59, 62)]  # Am F C G

    def hz(midi: int) -> float:
        return 440.0 * 2 ** ((midi - 69) / 12)

    def add(start: float, arr: np.ndarray):
        s = int(start * sr)
        e = min(n, s + len(arr))
        if e > s:
            out[s:e] += arr[: e - s]

    for b in range(int(total_sec / bar) + 2):
        base = b * bar
        chord = chords[b % len(chords)]
        t = np.arange(int(bar * sr)) / sr
        pad_env = np.minimum(1.0, t / 0.5) * np.minimum(1.0, np.maximum(0.0, (bar - t) / 0.4))
        pad = sum(np.sin(2 * np.pi * hz(m) * t) for m in chord) * 0.03
        add(base, (pad * pad_env).astype(np.float32))

        for k in range(4):
            bt = np.arange(int(beat * 0.9 * sr)) / sr
            bass = (np.sin(2 * np.pi * hz(chord[0] - 12) * bt) + 0.3 * np.sin(2 * np.pi * hz(chord[0] - 12) * 2 * bt)) * np.exp(-bt * 6) * 0.2
            add(base + k * beat, bass.astype(np.float32))

            hat_t = np.arange(int(0.05 * sr)) / sr
            hat_noise = rng.standard_normal(len(hat_t))
            hat = np.diff(hat_noise, prepend=0.0) * np.exp(-hat_t * 80) * 0.08
            add(base + k * beat, hat.astype(np.float32))
            add(base + (k + 0.5) * beat, hat.astype(np.float32))

            if k in (0, 2):
                kt = np.arange(int(0.25 * sr)) / sr
                phase = 2 * np.pi * (45 * kt + 65 * (1 - np.exp(-kt * 20)) / 20)
                add(base + k * beat, (np.sin(phase) * np.exp(-kt * 12) * 0.5).astype(np.float32))

    peak = float(np.max(np.abs(out))) or 1.0
    pcm = (out / peak * 0.8 * 32767).astype(np.int16)
    backing = os.path.join(tmp, "backing.wav")
    with wave.open(backing, "wb") as w:
        w.setnchannels(1)
        w.setsampwidth(2)
        w.setframerate(sr)
        w.writeframes(pcm.tobytes())

    subprocess.run(
        [
            ffmpeg_exe,
            "-y",
            "-i", joined_mp4,
            "-i", backing,
            "-filter_complex",
            "[0:a]volume=1.3[v];[1:a]volume=0.35,aformat=channel_layouts=stereo[m];"
            "[v][m]amix=inputs=2:duration=first:dropout_transition=0:normalize=0,alimiter=limit=0.95[a]",
            "-map", "0:v",
            "-map", "[a]",
            "-c:v", "copy",
            "-c:a", "aac",
            "-b:a", "160k",
            "-movflags", "+faststart",
            output_mp4,
        ],
        check=True,
        stdout=subprocess.DEVNULL,
        stderr=subprocess.DEVNULL,
    )


def is_movie_list_topic(topic: str, prompt: str = "") -> bool:
    """Detect topics that should be a movie-by-movie list with budget / box office cards."""
    text = f"{topic} {prompt}".lower()
    if not re.search(r"\b(movies?|films?|filmography|blockbusters?|flops?)\b", text):
        return False
    return bool(
        re.search(
            r"\b(budget|box\s*office|collection|filmography|list|all|countdown|ranked?|top\s+\d+|"
            r"hit|disaster|biggest|every|complete|\d{4}\s*[–\-]\s*\d{4})\b",
            text,
        )
    )


def _extract_list_count(topic: str, prompt: str = "", long_form: bool = True) -> int | None:
    text = f"{topic} {prompt}"
    m = re.search(r"\b(?:top|best|worst|biggest|list)\s+(\d{1,2})\b", text, flags=re.I)
    if not m:
        m = re.search(r"\b(\d{1,2})\s+(?:movies?|films?|blockbusters?|flops?)\b", text, flags=re.I)
    if m:
        return max(3, min(20 if long_form else 10, int(m.group(1))))
    if re.search(r"\b(all|complete|every|filmography|\d{4}\s*[–\-]\s*\d{4})\b", text, flags=re.I):
        return None  # uncapped / year-range list
    return 10 if long_form else 5


FRANCHISE_ALIASES = {
    r"\bspider[-\s]?man\b": "Spider-Man",
    r"\bbatman\b": "Batman",
    r"\bsuper\s*man\b": "Superman",
    r"\biron\s*man\b": "Iron Man",
    r"\bcaptain\s*america\b": "Captain America",
    r"\bavengers\b": "Avengers",
    r"\bx[-\s]?men\b": "X-Men",
    r"\bharry\s*potter\b": "Harry Potter",
    r"\bfast(?:\s*(?:and|&)\s*furious)?\b": "Fast & Furious",
    r"\bmission\s*impossible\b": "Mission Impossible",
    r"\bstar\s*wars\b": "Star Wars",
    r"\bjames\s*bond\b|\b007\b": "James Bond",
    r"\bjohn\s*wick\b": "John Wick",
    r"\bjurassic\s*(?:park|world)\b": "Jurassic Park",
    r"\bpirates\s*of\s*the\s*caribbean\b": "Pirates of the Caribbean",
    r"\btransformer?s\b": "Transformers",
    r"\bmatrix\b": "The Matrix",
}


def _normalize_franchise_name(text: str) -> str | None:
    raw = text or ""
    for pat, name in FRANCHISE_ALIASES.items():
        if re.search(pat, raw, flags=re.I):
            return name
    return None


def _extract_actor_from_movie_topic(topic: str, prompt: str = "") -> str:
    """Extract person OR franchise subject (e.g. Spider-Man) from topic + prompt."""
    blob = f"{topic or ''} {prompt or ''}".strip()
    franchise = _normalize_franchise_name(blob)
    if franchise:
        return franchise

    t = (topic or "").strip()
    # Strip leading list/box-office fluff so "Box office of all X movies" → "X"
    t_stripped = re.sub(
        r"^(?:list|show|give|rank|countdown|box\s*office(?:\s*collection)?(?:\s*of)?|"
        r"budget(?:s)?(?:\s*and)?(?:\s*box\s*office)?|complete|all|every|the)\s+",
        "",
        t,
        flags=re.I,
    ).strip()
    m = re.search(
        r"^(.+?)\s+(?:movies?|films?|filmography|blockbusters?|flops?)\b",
        t_stripped or t,
        flags=re.I,
    )
    if m:
        name = re.sub(
            r"\b(top|best|worst|biggest|hit|disaster|all|complete|every|list|\d+|box\s*office|collection|budget)\b",
            " ",
            m.group(1),
            flags=re.I,
        )
        name = re.sub(r"\s+", " ", name).strip(" :-|")
        franchise = _normalize_franchise_name(name)
        if franchise:
            return franchise
        if len(name) >= 3 and name.lower() not in {"bollywood", "hollywood", "movies", "films"}:
            return name

    # Try prompt as well
    if prompt:
        m2 = re.search(
            r"\b(?:all|list|complete)?\s*([A-Za-z][A-Za-z0-9' \-:]{2,40}?)\s+(?:movies?|films?)\b",
            prompt,
            flags=re.I,
        )
        if m2:
            name = re.sub(r"\s+", " ", m2.group(1)).strip(" :-|")
            franchise = _normalize_franchise_name(name) or _normalize_franchise_name(prompt)
            if franchise:
                return franchise
            if len(name) >= 3:
                return name

    cleaned = _extract_clean_topic(topic)
    franchise = _normalize_franchise_name(cleaned)
    if franchise:
        return franchise
    return cleaned or t.split("|")[0].strip()[:60]


def _fetch_wikipedia_filmography(actor: str, year_from: int | None = None, year_to: int | None = None, limit: int = 40) -> list[dict]:
    """Parse an actor's Wikipedia filmography page into movie title/year rows when the LLM returns nothing."""
    if not actor or len(actor.strip()) < 2:
        return []
    slug = actor.strip().replace(" ", "_")
    candidates = [f"{slug}_filmography", slug]
    page_html = ""
    for cand in candidates:
        resp = _http_get(
            "https://en.wikipedia.org/w/api.php",
            {"action": "parse", "page": cand, "prop": "text", "format": "json", "redirects": 1},
            timeout=15,
        )
        if resp is None:
            continue
        try:
            page_html = ((resp.json().get("parse") or {}).get("text") or {}).get("*") or ""
        except Exception:
            page_html = ""
        if page_html and ("film" in page_html.lower() or "title" in page_html.lower()):
            break
    if not page_html:
        return []

    movies: list[dict] = []
    seen = set()
    # Rows like: <i><a ...>Movie</a></i> ... 1994
    for m in re.finditer(
        r"<i[^>]*>\s*<a[^>]+title=\"([^\"]+)\"[^>]*>.*?</a>\s*</i>.*?(?:<td[^>]*>\s*)?(19\d{2}|20\d{2})",
        page_html,
        flags=re.I | re.S,
    ):
        title = html.unescape(m.group(1)).strip()
        title = re.sub(r"\s*\(.*?film.*?\)\s*$", "", title, flags=re.I).strip()
        if len(title) < 2:
            continue
        try:
            year = int(m.group(2))
        except Exception:
            year = None
        if year_from and year and year < year_from:
            continue
        if year_to and year and year > year_to:
            continue
        key = re.sub(r"[^a-z0-9]", "", title.lower())
        if key in seen:
            continue
        seen.add(key)
        movies.append(
            {
                "title": title,
                "year": year,
                "budget": "N/A",
                "box_office": "N/A",
                "note": "from Wikipedia",
            }
        )
        if len(movies) >= limit:
            break
    return movies


def _ask_llm_movie_batch(
    actor: str,
    topic_text: str,
    prompt_text: str,
    year_from: int | None,
    year_to: int | None,
    count: int | None,
    research: str = "",
) -> list[dict]:
    year_clause = ""
    if year_from and year_to:
        year_clause = f"Only include films released between {year_from} and {year_to} (inclusive). "
    elif year_from:
        year_clause = f"Only include films released from {year_from} onward. "
    count_clause = (
        f"Return up to {count} movies (as many real titles as fit the request, never invent fake placeholder titles). "
        if count
        else "Return as many real lead/starring films as you can in this range (max 15 for this batch). "
    )
    research_clause = (
        f"Use this researched web data as ground truth for real titles/years when possible:\n{research[:3500]}\n\n"
        if research
        else ""
    )
    prompt = (
        f"Create a factual Bollywood/Hollywood movie list for video cards about: {topic_text}. "
        f"Focus on actor/star: {actor}. Include only theatrical feature films where {actor} is a lead or major billed star. "
        f"{year_clause}{count_clause}Order by release year ascending. "
        + research_clause
        + (f"Extra instructions: {prompt_text[:800]}. " if prompt_text else "")
        + "For EACH movie include approximate budget and box office collection in crore ₹ (India) or USD when that market fits. "
        "If exact figures are uncertain, use the best widely reported estimate like '₹X crore (est.)'. Never invent movie titles. "
        'Return ONLY valid JSON: {"movies":[{"title":"Exact Movie Name","year":1994,"budget":"₹12 crore","box_office":"₹55 crore","note":"optional 3-6 word note"}]}. '
        "No markdown fences."
    )
    for attempt in range(2):
        try:
            resp = requests.post(
                "https://text.pollinations.ai/",
                json={
                    "messages": [
                        {"role": "system", "content": "You output strict, valid JSON only with realistic film data."},
                        {"role": "user", "content": prompt},
                    ],
                    "model": "openai",
                    "jsonMode": True,
                },
                timeout=70,
            )
            if resp.status_code == 200 and resp.text.strip():
                raw = re.sub(r"^```(?:json)?\s*|\s*```$", "", resp.text.strip(), flags=re.S)
                data = json.loads(raw)
                movies = data.get("movies") if isinstance(data, dict) else None
                if isinstance(movies, list) and movies:
                    cleaned = []
                    for m in movies:
                        if not isinstance(m, dict):
                            continue
                        title = re.sub(r"\s+", " ", str(m.get("title", "")).strip())
                        if len(title) < 2:
                            continue
                        year = m.get("year")
                        try:
                            year = int(year) if year is not None else None
                        except Exception:
                            year = None
                        cleaned.append(
                            {
                                "title": title,
                                "year": year,
                                "budget": str(m.get("budget") or "N/A").strip()[:40],
                                "box_office": str(m.get("box_office") or "N/A").strip()[:40],
                                "note": str(m.get("note") or "").strip()[:60],
                            }
                        )
                    if cleaned:
                        return cleaned
        except Exception:
            pass
        if attempt == 0:
            time.sleep(2)
    return []


def generate_movie_list_script(genre: str, topic: str | None, long_form: bool, custom_script: str | None = None) -> dict:
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    topic_text = (topic or "").strip()
    prompt_text = (custom_script or "").strip()
    actor = _extract_actor_from_movie_topic(topic_text, prompt_text) or "Bollywood"
    print(f"  [subject] movie-list subject: {actor}", flush=True)
    wanted = _extract_list_count(topic_text, prompt_text, long_form)
    max_movies = 100 if long_form else 12

    year_from = year_to = None
    ym = re.search(r"(19\d{2}|20\d{2})\s*[–\-]\s*(19\d{2}|20\d{2})", topic_text)
    if ym:
        year_from, year_to = int(ym.group(1)), int(ym.group(2))
        if year_from > year_to:
            year_from, year_to = year_to, year_from

    movies: list[dict] = []
    research = research_topic(genre, topic_text or actor)
    if research:
        print(f"  [research] movie-list brief: {len(research)} chars", flush=True)
    else:
        print("  [research] warning: no web data found for movie list topic", flush=True)

    def _dedupe(items: list[dict]) -> list[dict]:
        seen = set()
        unique = []
        for m in items:
            key = re.sub(r"[^a-z0-9]", "", m["title"].lower())
            if key and key not in seen:
                seen.add(key)
                unique.append(m)
        return unique

    if wanted is not None:
        movies = _ask_llm_movie_batch(actor, topic_text, prompt_text, year_from, year_to, wanted, research)
    else:
        # Full filmography / year-range: one broad call first, then fill gaps by decade if needed
        target = max_movies if (year_from and year_to) else (30 if long_form else 10)
        movies = _ask_llm_movie_batch(actor, topic_text, prompt_text, year_from, year_to, min(40, target), research)
        movies = _dedupe(movies)
        if year_from and year_to and len(movies) < 12:
            cursor = year_from
            while cursor <= year_to and len(movies) < max_movies:
                batch_to = min(cursor + 7, year_to)
                batch = _ask_llm_movie_batch(actor, topic_text, prompt_text, cursor, batch_to, 12, research)
                movies.extend(batch)
                movies = _dedupe(movies)
                cursor = batch_to + 1
                time.sleep(2)

    movies = _dedupe(movies)[:max_movies]

    if not movies:
        # Wikipedia filmography scrape before another LLM attempt
        wiki_movies = _fetch_wikipedia_filmography(actor, year_from, year_to, limit=max_movies)
        if wiki_movies:
            print(f"  [research] Wikipedia filmography: {len(wiki_movies)} titles", flush=True)
            movies = wiki_movies[: (wanted or max_movies)]
        else:
            movies = _ask_llm_movie_batch(actor, topic_text, prompt_text, None, None, 12 if long_form else 5, research)
            movies = _dedupe(movies)[:max_movies]

    # Cap list length for stronger per-film analysis (YPP: depth over template spam)
    analysis_cap = 14 if long_form else 7
    if wanted:
        analysis_cap = min(analysis_cap, max(3, wanted))
    movies = movies[:analysis_cap]

    angle_name, angle_brief = _editorial_angle(f"{actor}|{topic_text}|{year_from}-{year_to}")
    range_txt = f" from {year_from} to {year_to}" if year_from and year_to else ""
    editorial_narr = _ask_llm_movie_editorial_narrations(
        actor, topic_text, movies, angle_name, angle_brief, research, long_form
    )

    scenes = []
    movie_cards = []
    intro = editorial_narr.get("intro") or (
        f"Today on The Ranking Journal we put {actor}'s filmography{range_txt} under the microscope "
        f"through one lens: {angle_name}. {angle_brief} Figures are researched estimates — the judgment is ours."
    )
    scenes.append((intro, f"{actor}"))
    movie_cards.append(None)

    per_film = editorial_narr.get("films") if isinstance(editorial_narr.get("films"), list) else []
    for i, m in enumerate(movies, start=1):
        year_bit = f" ({m['year']})" if m.get("year") else ""
        fallback = (
            f"{m['title']}{year_bit} reportedly spent about {m['budget']} and collected roughly {m['box_office']}. "
            f"On our {angle_name} scorecard, that matters because it shows how {actor}'s choices shifted risk and reward "
            f"at that point in the career — not just another row on a list."
        )
        narr = fallback
        if i - 1 < len(per_film) and isinstance(per_film[i - 1], dict):
            candidate = str(per_film[i - 1].get("narration") or "").strip()
            if len(candidate.split()) >= 18:
                narr = candidate
        year = m.get("year")
        visual = f"{m['title']} ({year}) film" if year else f"{m['title']} film"
        scenes.append((narr, visual))
        movie_cards.append(
            {
                "title": m["title"],
                "year": year,
                "budget": m["budget"],
                "box_office": m["box_office"],
                "index": i,
            }
        )

    outro = editorial_narr.get("outro") or (
        f"So across {len(movies)} titles{range_txt}, the Ranking Journal take is clear under {angle_name}: "
        f"watch the pattern, not just the loudest gross. Which {actor} film do you think was the smartest financial risk — and which was pure vanity? Debate below."
    )
    scenes.append((outro, f"{actor}"))
    movie_cards.append(None)

    title = str(editorial_narr.get("title") or "").strip()
    if not title or "budgets & box office" in title.lower() or title.lower() == topic_text.lower():
        title = f"{actor}: {angle_name} — What the Numbers Really Say"
    title = title[:90]

    desc_body = str(editorial_narr.get("description") or "").strip() or (
        f"An original Ranking Journal editorial on {actor}'s films{range_txt}, "
        f"using the {angle_name} lens: {angle_brief}"
    )
    description = _ypp_description(
        title,
        desc_body,
        f"#bollywood #hollywood #filmanalysis #boxoffice #{actor.replace(' ', '')}",
    )
    return {
        "title": title,
        "description": description,
        "tags": list(
            dict.fromkeys(
                cfg["tags"]
                + ["filmanalysis", "editorial", "boxoffice", actor]
                + ([topic_text] if topic_text else [])
            )
        ),
        "scenes": scenes,
        "movie_cards": movie_cards,
    }


def _ask_llm_movie_editorial_narrations(
    actor: str,
    topic_text: str,
    movies: list[dict],
    angle_name: str,
    angle_brief: str,
    research: str,
    long_form: bool,
) -> dict:
    """Turn a raw film list into unique analytical narration (YPP authenticity)."""
    film_lines = []
    for i, m in enumerate(movies, start=1):
        film_lines.append(
            f"{i}. {m.get('title')} | year={m.get('year')} | budget={m.get('budget')} | box_office={m.get('box_office')} | note={m.get('note')}"
        )
    words = "55-85" if long_form else "28-42"
    prompt = (
        f"Create an original YouTube editorial script about {actor} for The Ranking Journal. "
        f"Topic request: {topic_text}. Angle: {angle_name}. {angle_brief} "
        f"{YPP_EDITORIAL_RULES} "
        "Use the film data below as factual anchors; interpret each film differently — "
        "never copy a 'Number N: Title. Budget. Box office.' template.\n"
        f"FILMS:\n" + "\n".join(film_lines) + "\n"
        + (f"RESEARCH:\n{research[:2800]}\n" if research else "")
        + "Return ONLY JSON: "
        '{"title":"unique analytical title under 70 chars",'
        '"description":"3 sentence thesis for YouTube description",'
        '"intro":"opening narration 35-55 words stating the thesis",'
        f'"films":[{{"narration":"{words} words of analysis for that film including the budget/box-office figures naturally"}}] '
        f"(exactly {len(movies)} items in the same order),"
        '"outro":"closing judgment 35-55 words with a specific debate question"}'
    )
    for attempt in range(2):
        try:
            resp = requests.post(
                "https://text.pollinations.ai/",
                json={
                    "messages": [
                        {
                            "role": "system",
                            "content": "You output strict valid JSON only. Write non-repetitive film analysis narration.",
                        },
                        {"role": "user", "content": prompt},
                    ],
                    "model": "openai",
                    "jsonMode": True,
                },
                timeout=90,
            )
            if resp.status_code == 200 and resp.text.strip():
                raw = re.sub(r"^```(?:json)?\s*|\s*```$", "", resp.text.strip(), flags=re.S)
                data = json.loads(raw)
                if isinstance(data, dict):
                    return data
        except Exception:
            pass
        if attempt == 0:
            time.sleep(2)
    return {}


def make_movie_stat_card(base_img_path: str, out_path: str, card: dict, width: int, height: int, genre: str):
    """Overlay movie title + Budget + Box Office text on the poster for list videos."""
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    accent = cfg["colors"][2]
    title = str(card.get("title") or "Movie")
    year = card.get("year")
    budget = str(card.get("budget") or "N/A")
    box_office = str(card.get("box_office") or "N/A")
    index = card.get("index")
    heading = f"#{index}  {title}" if index else title
    if year:
        heading = f"{heading}  ({year})"

    with Image.open(base_img_path).convert("RGBA") as base:
        base = ImageOps.fit(base, (width, height), method=Image.Resampling.LANCZOS, centering=(0.5, 0.3))
        # Bottom gradient so stats stay readable
        overlay = Image.new("RGBA", (width, height), (0, 0, 0, 0))
        od = ImageDraw.Draw(overlay)
        for y in range(int(height * 0.48), height):
            a = int(210 * ((y - height * 0.48) / (height * 0.52)))
            od.line([(0, y), (width, y)], fill=(0, 0, 0, min(220, a)))
        img = Image.alpha_composite(base, overlay)
        draw = ImageDraw.Draw(img)

        title_size = max(34, int(width * 0.042)) if width >= height else max(30, int(width * 0.055))
        stat_size = max(28, int(width * 0.034)) if width >= height else max(26, int(width * 0.045))
        title_font = stat_font = None
        for fp in (
            "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf",
            "/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf",
        ):
            if os.path.exists(fp):
                title_font = ImageFont.truetype(fp, title_size)
                stat_font = ImageFont.truetype(fp, stat_size)
                break
        if title_font is None:
            title_font = ImageFont.load_default()
            stat_font = title_font

        max_chars = 34 if width >= height else 22
        lines = textwrap.wrap(heading, width=max_chars)[:2]
        pad = 28 if width >= height else 22
        box_h = pad * 2 + len(lines) * int(title_size * 1.2) + int(stat_size * 1.25) * 2 + 10
        box_y = height - box_h - (36 if width >= height else 90)
        box_x1 = int(width * 0.05)
        box_x2 = int(width * 0.95)
        draw.rounded_rectangle(
            [box_x1, box_y, box_x2, box_y + box_h],
            radius=18,
            fill=(8, 8, 16, 210),
            outline=(accent[0], accent[1], accent[2], 230),
            width=4,
        )
        y = box_y + pad
        for line in lines:
            draw.text((box_x1 + pad + 2, y + 2), line, font=title_font, fill=(0, 0, 0, 220))
            draw.text((box_x1 + pad, y), line, font=title_font, fill=(255, 255, 255, 255))
            y += int(title_size * 1.2)
        y += 6
        for label, value in (("Budget", budget), ("Box Office", box_office)):
            txt = f"{label}:  {value}"
            draw.text((box_x1 + pad + 2, y + 2), txt, font=stat_font, fill=(0, 0, 0, 200))
            draw.text((box_x1 + pad, y), txt, font=stat_font, fill=(255, 230, 140, 255))
            y += int(stat_size * 1.25)

        img.convert("RGB").save(out_path, "JPEG", quality=97, optimize=True, subsampling=0)


def generate_script(genre: str, topic: str | None, long_form: bool, custom_script: str | None = None) -> dict:
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    topic_text = (topic or "").strip()
    prompt_text = (custom_script or "").strip()

    if is_movie_list_topic(topic_text, prompt_text):
        return generate_movie_list_script(genre, topic_text, long_form, prompt_text)

    # Combine topic + user prompt so the AI writes a clean, polished video covering the full prompt
    if topic_text and prompt_text:
        effective_topic = f"{topic_text}. Follow these detailed instructions/points completely: {prompt_text}"
    else:
        effective_topic = prompt_text or topic_text

    news_context = research_topic(genre, topic_text or prompt_text[:120])
    if news_context:
        print(f"  [research] brief ready: {len(news_context)} chars", flush=True)
    else:
        print("  [research] warning: no Wikipedia/web/news data found — script may be weaker", flush=True)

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
        # Slightly longer lines = more analysis density for YPP authenticity
        w_min, w_max = max(w_min, 16), max(w_max, 28)
        res = _ask_llm_chapter(genre, effective_topic, 1, 1, "", short_scenes, w_min, w_max, news_context)
        if res:
            data, scenes = res
            title = str(data.get("title") or f"{genre.replace('_', ' ').title()} Editorial").strip()[:90]
            return {
                "title": title,
                "description": _ypp_description(
                    title,
                    str(data.get("description") or "").strip()
                    or f"Original Ranking Journal analysis on {topic_text or genre}.",
                    "#shorts #bollywood #hollywood #filmanalysis",
                ),
                "tags": list(dict.fromkeys(cfg["tags"] + ["shorts", "filmanalysis"] + ([topic_text] if topic_text else []))),
                "scenes": scenes,
            }
        # Prefer researched facts over generic cinema filler when LLM fails
        researched = _scenes_from_research(topic_text or effective_topic, news_context, short_scenes, genre)
        if researched:
            angle_name, angle_brief = _editorial_angle(topic_text or genre)
            title = f"{(topic_text or genre.replace('_', ' ')).title()}: {angle_name}"
            return {
                "title": title[:90],
                "description": _ypp_description(
                    title,
                    f"Research-backed Ranking Journal take — {angle_brief}",
                    "#shorts #bollywood #hollywood #filmanalysis",
                ),
                "tags": list(dict.fromkeys(cfg["tags"] + ["shorts", "filmanalysis"] + ([topic_text] if topic_text else []))),
                "scenes": researched,
            }
        fb = cfg["short_fallback"]
        title = f"{topic_text.title()} — {fb['title']}" if topic_text else fb["title"]
        return {
            "title": title[:90],
            "description": _ypp_description(title, "Ranking Journal cinema editorial.", "#shorts #bollywood #hollywood"),
            "tags": list(dict.fromkeys(cfg["tags"] + ["shorts"] + ([topic_text] if topic_text else []))),
            "scenes": [(n, f"{v}, {topic_text}" if topic_text else v) for n, v in fb["scenes"]],
        }

    # Long-form: 10 chapters x 5 scenes = 50 scenes (~65-90 words each -> ~15-30 minutes)
    total_chapters = 10
    scenes_per_chapter = 5
    all_scenes = []
    title = None
    description = None
    prev_summary = ""
    fallback_chapters = cfg.get("long_chapters") or GENRE_CONFIG["box_office"]["long_chapters"]
    research_pool = _scenes_from_research(
        topic_text or effective_topic, news_context, total_chapters * scenes_per_chapter, genre
    )
    research_idx = 0

    for ch in range(1, total_chapters + 1):
        res = _ask_llm_chapter(
            genre, effective_topic, ch, total_chapters, prev_summary, scenes_per_chapter, 65, 90, news_context
        )
        if res:
            data, ch_scenes = res
            if ch == 1:
                title = str(data.get("title") or "").strip()
                description = str(data.get("description") or "").strip()
            prev_summary = str(data.get("summary") or "").strip()
            all_scenes.extend(ch_scenes)
        elif research_pool and research_idx < len(research_pool):
            # Fill failed chapters from researched web facts instead of generic filler
            chunk = research_pool[research_idx : research_idx + scenes_per_chapter]
            research_idx += scenes_per_chapter
            while len(chunk) < scenes_per_chapter and research_pool:
                chunk.append(research_pool[research_idx % len(research_pool)])
                research_idx += 1
            all_scenes.extend(chunk[:scenes_per_chapter])
            prev_summary = chunk[-1][0][:160] if chunk else prev_summary
        else:
            # Cycle built-in fallback scenes so long-form still fills to ~5-30 min if LLM fails
            for i in range(scenes_per_chapter):
                n, v = fallback_chapters[((ch - 1) * scenes_per_chapter + i) % len(fallback_chapters)]
                all_scenes.append((n, f"{v}, {topic_text}" if topic_text else v))

    if not title:
        angle_name, _ = _editorial_angle(topic_text or genre)
        title = (
            f"{topic_text.title()}: {angle_name}"
            if topic_text
            else f"Bollywood & Hollywood {genre.replace('_', ' ').title()} — {angle_name}"
        )
    description = _ypp_description(
        title[:90],
        (description or "").strip()
        or f"Long-form Ranking Journal editorial on {topic_text or genre.replace('_', ' ')} with researched context and original analysis.",
        "#bollywood #hollywood #filmanalysis #editorial",
    )

    return {
        "title": title[:90],
        "description": description,
        "tags": list(dict.fromkeys(cfg["tags"] + ["filmanalysis", "editorial"] + ([topic_text] if topic_text else []))),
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
    img.save(path, "JPEG", quality=96, optimize=True, subsampling=0)


BAD_IMG_DOMAINS = (
    "pngtree.com", "vecteezy.com", "shutterstock.com", "gettyimages.com",
    "istockphoto.com", "dreamstime.com", "123rf.com", "alamy.com",
    "clipart", "easydrawingguides.com", "freepik.com", "depositphotos.com",
    "imimg.com", "indiamart.com", "publicdomainpictures.net", "amazon.com/images/i/",
)


def _min_source_dims(target_w: int, target_h: int) -> tuple[int, int]:
    """Reject soft/low-res sources relative to the output frame."""
    return max(900, int(target_w * 0.55)), max(500, int(target_h * 0.55))


def _upgrade_image_url(url: str) -> str:
    """Rewrite known CDN thumb URLs to request a larger master asset."""
    if not url:
        return url
    # Amazon / IMDb media: ._V1_UX200_CR..._.jpg → high-res
    if "media-amazon.com" in url or "ia.media-imdb.com" in url:
        upgraded = re.sub(r"\._V1_.*?(\.jpg|\.jpeg|\.webp|\.png)", r"._V1_SX1600_\1", url, flags=re.I)
        return upgraded
    # Wikimedia thumbnail path → original file URL
    m = re.match(
        r"(https://upload\.wikimedia\.org/wikipedia/[^/]+)/thumb/(.+?)/[^/]+$",
        url,
    )
    if m:
        return f"{m.group(1)}/{m.group(2)}"
    # Generic WordPress size suffix -1200x900.jpg keep as-is; try stripping size if present
    return url


def _save_fitted_photo(
    content: bytes,
    out_path: str,
    width: int,
    height: int,
    min_w: int = 900,
    min_h: int = 500,
    allow_upscale: bool = False,
) -> bool:
    try:
        from io import BytesIO
        with Image.open(BytesIO(content)) as im:
            # Accept portrait posters/photos: require the long edge + enough pixels, not both axes.
            long_edge = max(im.width, im.height)
            short_edge = min(im.width, im.height)
            if allow_upscale:
                # Official Wikipedia fair-use posters are often ~250–400px — still correct art
                if long_edge < 220 or short_edge < 150 or im.width * im.height < 40_000:
                    return False
            else:
                need_long = max(min_w, min_h, 900)
                need_short = max(500, min(min_w, min_h) // 2)
                if long_edge < need_long or short_edge < need_short:
                    return False
                if im.width * im.height < 700_000:  # ~ reject tiny thumbs even if one side is long
                    return False
            im = im.convert("RGB")
            # Fill 100% of the screen cleanly edge-to-edge; bias slightly toward upper-center so faces aren't cropped
            fitted = ImageOps.fit(im, (width, height), method=Image.Resampling.LANCZOS, centering=(0.5, 0.28))
            sharp = 160 if allow_upscale and long_edge < 900 else 130
            fitted = fitted.filter(ImageFilter.UnsharpMask(radius=1.6 if allow_upscale else 1.4, percent=sharp, threshold=2))
            fitted.save(out_path, "JPEG", quality=97, optimize=True, subsampling=0)
            return True
    except Exception:
        return False


def _wikipedia_film_poster_url(title: str, year: int | None = None) -> str | None:
    """Resolve the official poster from the film's Wikipedia page (most reliable for movie cards)."""
    clean = re.sub(r"\s+", " ", (title or "").strip())
    clean = re.sub(r"\s*\(\s*film\s*\)\s*$", "", clean, flags=re.I).strip()
    if len(clean) < 2:
        return None
    candidates = []
    if year:
        candidates.extend([f"{clean} ({year} film)", f"{clean} ({year})"])
    candidates.extend([f"{clean} (film)", clean])
    # Also try without subtitle noise for some franchises
    if ":" in clean:
        candidates.append(clean.split(":")[0].strip() + (f" ({year} film)" if year else " (film)"))

    for page in candidates:
        slug = page.replace(" ", "_")
        resp = _http_get(
            f"https://en.wikipedia.org/api/rest_v1/page/summary/{urllib.parse.quote(slug)}",
            timeout=12,
        )
        if resp is None:
            continue
        try:
            data = resp.json()
        except Exception:
            continue
        if data.get("type") == "disambiguation":
            continue
        page_title = (data.get("title") or "").lower()
        # Avoid unrelated pages (e.g. generic franchise landing / other films)
        core = re.sub(r"[^a-z0-9]", "", clean.lower())[:12]
        if core and core not in re.sub(r"[^a-z0-9]", "", page_title):
            continue
        for key in ("originalimage", "thumbnail"):
            src = ((data.get(key) or {}).get("source") or "").strip()
            if src and not src.lower().endswith((".svg", ".gif")):
                return src
    return None


def _url_matches_subject(url: str, subject: str) -> bool:
    """Loose check that an image URL relates to the requested film/person/franchise."""
    if not subject or not url:
        return False
    low = urllib.parse.unquote(url).lower()
    tokens = [
        t for t in re.findall(r"[a-z0-9]+", subject.lower())
        if len(t) > 2 and t not in {"the", "and", "film", "movie", "official", "poster"}
    ]
    if not tokens:
        return False
    # Require majority of meaningful tokens (handles Spider-Man / Spiderman)
    hits = 0
    for t in tokens[:4]:
        variants = {t, t.replace("spider", "spiderman")} if "spider" in t else {t}
        if t == "man" and "spider" in tokens:
            continue
        if any(v in low for v in variants):
            hits += 1
    need = 1 if len(tokens) <= 2 else max(2, len(tokens[:4]) // 2)
    # Special-case Spider-Man
    if "spider" in tokens and ("spider" in low or "spiderman" in low):
        return True
    return hits >= need


def _parse_film_from_visual(prompt: str) -> tuple[str | None, int | None]:
    """Parse 'Movie (2012) film' / 'Movie film' visual prompts into title + year."""
    text = re.sub(r"\s+", " ", (prompt or "").strip())
    if not text:
        return None, None
    m = re.match(r"^(.+?)\s*\((\d{4})\)\s*(?:film|movie|poster)?\s*$", text, flags=re.I)
    if m:
        return m.group(1).strip(" :-"), int(m.group(2))
    m = re.match(r"^(.+?)\s+(?:film|movie)\s*$", text, flags=re.I)
    if m:
        title = m.group(1).strip(" :-")
        if len(title) >= 2:
            return title, None
    return None, None


def _search_duckduckgo_images(query: str, used_urls: set) -> list[str]:
    """DuckDuckGo image results (no API key)."""
    try:
        headers = {
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36",
        }
        # First hit the HTML page to get vqd, then i.js
        landing = requests.get(
            "https://duckduckgo.com/",
            params={"q": query},
            headers=headers,
            timeout=12,
        )
        vqd = None
        if landing.status_code == 200:
            m = re.search(r"vqd=([\"']?)([^\"'&]+)\1", landing.text)
            if m:
                vqd = m.group(2)
        params = {"q": query, "o": "json", "p": "1", "f": ",,,,,", "l": "us-en"}
        if vqd:
            params["vqd"] = vqd
        resp = requests.get(
            "https://duckduckgo.com/i.js",
            params=params,
            headers={**headers, "Referer": "https://duckduckgo.com/"},
            timeout=12,
        )
        if resp.status_code != 200:
            return []
        try:
            data = resp.json()
        except Exception:
            return []
        urls = []
        for item in data.get("results") or []:
            u = (item.get("image") or item.get("url") or "").strip()
            if not u or u in used_urls:
                continue
            low = u.lower()
            if any(b in low for b in BAD_IMG_DOMAINS):
                continue
            if low.endswith((".svg", ".gif")):
                continue
            urls.append(u)
        return urls[:12]
    except Exception:
        return []


def _search_openverse_images(query: str, used_urls: set) -> list[str]:
    """Openverse (Creative Commons) image search — free, no key."""
    try:
        resp = _http_get(
            "https://api.openverse.org/v1/images/",
            {"q": query, "page_size": 12, "format": "json"},
            timeout=12,
        )
        if resp is None:
            return []
        data = resp.json()
        urls = []
        for item in data.get("results") or []:
            u = (item.get("url") or "").strip()
            if not u or u in used_urls:
                continue
            w = int(item.get("width") or 0)
            h = int(item.get("height") or 0)
            if w and h and (w < 600 or h < 400):
                continue
            urls.append(u)
        return urls
    except Exception:
        return []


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
                "gsrlimit": 5,
                "prop": "pageimages",
                "piprop": "original|thumbnail",
                "pithumbsize": 2560,
                "pilicense": "any",
                "format": "json",
            },
            headers=headers,
            timeout=12,
        )
        if resp.status_code != 200:
            return []
        pages = resp.json().get("query", {}).get("pages", {})
        urls = []
        for p in sorted(pages.values(), key=lambda x: x.get("index", 99)):
            original = p.get("original") or {}
            thumb = p.get("thumbnail") or {}
            # Prefer full-resolution original when available
            candidates = []
            if original.get("source"):
                candidates.append(original["source"])
            if thumb.get("source"):
                candidates.append(thumb["source"])
            for u in candidates:
                if u and u not in used_urls and not u.lower().endswith((".svg", ".gif")):
                    urls.append(u)
                    break
        return urls
    except Exception:
        return []


def _search_bing_images(query: str, used_urls: set) -> list[str]:
    try:
        headers = {
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36",
            "Accept-Language": "en-US,en;q=0.9",
        }
        # Prefer wallpaper / extra-large real photos first, then large
        size_filters = (
            "+filterui:photo-photo+filterui:imagesize-wallpaper",
            "+filterui:photo-photo+filterui:imagesize-large",
        )
        clean = []
        seen = set(used_urls)
        for qft in size_filters:
            resp = requests.get(
                "https://www.bing.com/images/search",
                params={
                    "q": query,
                    "form": "HDRSC2",
                    "first": 1,
                    "qft": qft,
                },
                headers=headers,
                timeout=12,
            )
            if resp.status_code != 200:
                continue
            urls = re.findall(r'murl&quot;:&quot;(https?://[^&]+?)&quot;', resp.text)
            # Also capture width/height metadata when present to rank larger assets first
            dims = {
                urllib.parse.unquote(u): (int(w), int(h))
                for u, w, h in re.findall(
                    r'murl&quot;:&quot;(https?://[^&]+?)&quot;.*?w&quot;:(\d+).*?h&quot;:(\d+)',
                    resp.text,
                )
            }
            ranked = sorted(
                urls,
                key=lambda u: -(dims.get(u, (0, 0))[0] * dims.get(u, (0, 0))[1]),
            )
            for u in ranked:
                low = u.lower()
                if u in seen:
                    continue
                if any(b in low for b in BAD_IMG_DOMAINS):
                    continue
                if low.endswith((".svg", ".gif", ".ico")):
                    continue
                if not any(ext in low for ext in (".jpg", ".jpeg", ".webp", ".png")):
                    continue
                # Skip obviously tiny CDN thumbs in the URL
                if re.search(r"[_\-/](thumb|tiny|small|100x|150x|200x|240x|320x)[_\-/.]?", low):
                    continue
                w_h = dims.get(u)
                if w_h and (w_h[0] < 1000 or w_h[1] < 560):
                    continue
                seen.add(u)
                clean.append(u)
            if len(clean) >= 10:
                break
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
                "gsrlimit": 12,
                "prop": "imageinfo",
                "iiprop": "url|size|mime",
                "iiurlwidth": 1920,
                "format": "json",
            },
            headers=headers,
            timeout=12,
        )
        if resp.status_code != 200:
            return []
        pages = resp.json().get("query", {}).get("pages", {})
        ranked = []
        for p in pages.values():
            info = (p.get("imageinfo") or [None])[0]
            if not info:
                continue
            u = info.get("url", "")
            mime = info.get("mime", "")
            w = int(info.get("width") or 0)
            h = int(info.get("height") or 0)
            if u and u not in used_urls and mime in ("image/jpeg", "image/png", "image/webp"):
                if w >= 1280 and h >= 720:
                    ranked.append((w * h, u))
        ranked.sort(reverse=True)
        return [u for _, u in ranked]
    except Exception:
        return []


STOPWORDS = {
    "the", "and", "for", "with", "that", "this", "from", "into", "about", "your", "their", "there",
    "where", "when", "what", "which", "while", "after", "before", "over", "under", "between",
    "through", "during", "without", "within", "along", "across", "behind", "beyond", "around",
    "have", "has", "had", "been", "were", "was", "are", "will", "would", "could", "should",
    "make", "made", "take", "took", "give", "gave", "come", "came", "goes", "went", "just",
    "more", "most", "some", "many", "much", "very", "also", "even", "only", "still", "every",
    "than", "then", "them", "they", "here", "back", "down", "once", "each", "both", "such",
    "number", "five", "four", "three", "two", "one", "top", "best", "next", "first", "last",
    "today", "welcome", "watch", "video", "story", "scene", "really", "actually", "almost",
}


def extract_caption_keywords(caption: str) -> list[str]:
    """Extract clean proper-noun phrases and meaningful keywords from a scene's caption."""
    if not caption:
        return []
    queries = []
    # 1. Multi-word Proper Nouns (e.g. "Shah Rukh Khan", "Top Gun Maverick", "Leonardo DiCaprio")
    proper_phrases = re.findall(r"\b[A-Z][a-zA-Z0-9']+(?:\s+[A-Z][a-zA-Z0-9']+){1,3}\b", caption)
    for phrase in proper_phrases:
        clean = phrase.strip()
        if len(clean) >= 4 and clean.lower() not in STOPWORDS:
            queries.append(clean)

    # 2. Meaningful content keywords (non-stopword words, prioritizing longer nouns)
    words = [
        w for w in re.sub(r"[^a-zA-Z0-9\s]", " ", caption).split()
        if len(w) > 3 and w.lower() not in STOPWORDS
    ]
    if words:
        queries.append(" ".join(words[:4]))
        if len(words) > 4:
            queries.append(" ".join(words[2:6]))
    return list(dict.fromkeys(queries))


def _extract_clean_topic(topic: str) -> str:
    if not topic or not topic.strip():
        return ""
    raw_topic = re.split(r"[:—\-|]", topic)[0].strip()
    stripped = re.sub(
        r"\b(box\s+office|collections?|biography|report|today|upcoming|movies?|films?|best|top\s*\d+|"
        r"of|latest|news|roundup|songs?|lyrics|reasons?|how|why|got|destroyed|explained|review|"
        r"story|facts|about|the|singer|actor|actress|day\s*\d+|\d+\s+reasons?)\b",
        " ",
        raw_topic,
        flags=re.I,
    )
    stripped = re.sub(r"\s+", " ", stripped).strip()
    return stripped if len(stripped) >= 3 else raw_topic


def fetch_scene_image(
    prompt: str,
    genre: str,
    width: int,
    height: int,
    out_path: str,
    idx: int,
    api_key: str | None = None,
    topic: str = "",
    used_urls: set | None = None,
    caption: str = "",
    film_title: str | None = None,
    film_year: int | None = None,
):
    if used_urls is None:
        used_urls = set()

    genre_hint = {
        "box_office": "Bollywood Hollywood movie theater",
        "upcoming_movies": "Bollywood Hollywood movie",
        "top_10_movies": "cinema movie scene",
        "actor_biography": "actor celebrity red carpet",
        "filmy_news": "Bollywood Hollywood cinema",
        "song": "music stage concert",
    }.get(genre, genre)

    topic_suffix = {
        "box_office": "official movie poster",
        "upcoming_movies": "official movie poster",
        "top_10_movies": "official movie poster",
        "actor_biography": "actor photo",
        "filmy_news": "movie actor photo",
        "song": "photo",
    }.get(genre, "photo")

    # Prefer franchise-aware subject (Spider-Man etc.) over noisy topic cleanup
    franchise = _normalize_franchise_name(f"{topic} {prompt} {caption}")
    clean_topic = franchise or _extract_clean_topic(topic)
    # Infer film from visual prompt when caller didn't pass film_title (most scenes)
    if not film_title:
        parsed_title, parsed_year = _parse_film_from_visual(prompt)
        if parsed_title:
            film_title, film_year = parsed_title, parsed_year or film_year
    if film_title:
        clean_topic = film_title

    # 1. Subject from LLM visual field + topic + proper nouns & keywords from narration
    clean_visual = re.sub(r"[^a-zA-Z0-9\s\-':]", " ", prompt).strip()
    v_short = " ".join(clean_visual.split()[:6]) if clean_visual else ""
    proper_nouns = [
        p.strip() for p in re.findall(r"\b[A-Z][a-zA-Z0-9']+(?:\s+[A-Z][a-zA-Z0-9']+){1,3}\b", caption)
        if len(p.strip()) >= 4 and p.strip().lower() not in STOPWORDS
    ]
    caption_queries = extract_caption_keywords(caption)

    def _is_named_entity(text: str) -> bool:
        return bool(text and (re.search(r"\bfilm\b", text, flags=re.I) or re.search(r"\b[A-Z][a-z]+\s+[A-Z][a-z]+", text)))

    wiki_queries = []
    if clean_topic:
        if v_short and clean_topic.lower() not in v_short.lower():
            wiki_queries.append(f"{clean_topic} {v_short}")
            if _is_named_entity(v_short):
                wiki_queries.append(v_short)
        elif v_short:
            wiki_queries.append(v_short)
        if genre in ("box_office", "upcoming_movies", "top_10_movies", "filmy_news"):
            wiki_queries.append(f"{clean_topic} film")
        wiki_queries.append(clean_topic)
        for pn in proper_nouns[:3]:
            if clean_topic.lower() not in pn.lower():
                wiki_queries.append(f"{clean_topic} {pn}")
            if re.search(r"\b(movie|film|box office|blockbuster|sequel|directed|cinema|poster)\b", caption, flags=re.I):
                wiki_queries.append(f"{pn} film")
            wiki_queries.append(pn)
    else:
        if v_short:
            wiki_queries.append(v_short)
        for pn in proper_nouns[:3]:
            if re.search(r"\b(movie|film|box office|blockbuster|sequel|directed|cinema|poster)\b", caption, flags=re.I):
                wiki_queries.append(f"{pn} film")
            wiki_queries.append(pn)
    wiki_queries = list(dict.fromkeys(q for q in wiki_queries if q))

    bing_queries = []
    if clean_topic:
        if v_short and clean_topic.lower() not in v_short.lower():
            bing_queries.append(f"{clean_topic} {v_short}")
        for cq in caption_queries[:2]:
            if clean_topic.lower() not in cq.lower():
                bing_queries.append(f"{clean_topic} {cq}")
        bing_queries.append(f"{clean_topic} {topic_suffix}")
        bing_queries.append(f"{clean_topic} photo")
        bing_queries.append(clean_topic)
    else:
        if v_short:
            bing_queries.append(v_short)
        for cq in caption_queries[:2]:
            bing_queries.append(cq)
        bing_queries.append(genre_hint)
    bing_queries = list(dict.fromkeys(q for q in bing_queries if q))

    dl_headers = {
        "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36"
    }
    wiki_headers = {"User-Agent": "FilmyNewsVideoBot/1.0 (https://rabigorkhali.com.np)"}
    min_w, min_h = _min_source_dims(width, height)
    subject_for_match = film_title or clean_topic or prompt

    def _try_download(
        url: str,
        headers: dict,
        floor_w: int,
        floor_h: int,
        timeout: int = 18,
        allow_upscale: bool = False,
        prefer_subject: bool = False,
    ) -> bool:
        # Only hard-reject clearly off-topic Wikipedia/Commons filenames — never CDN hash URLs
        host = (urllib.parse.urlparse(url).netloc or "").lower()
        is_named_host = any(h in host for h in ("wikimedia.org", "wikipedia.org"))
        if prefer_subject and subject_for_match and is_named_host:
            if not _url_matches_subject(url, subject_for_match):
                return False
        candidates = [url]
        upgraded = _upgrade_image_url(url)
        if upgraded != url:
            candidates.insert(0, upgraded)
        for candidate in candidates:
            try:
                r = requests.get(candidate, headers=headers, timeout=timeout)
                ctype = (r.headers.get("content-type") or "").lower()
                if r.status_code != 200:
                    continue
                if not (ctype.startswith("image") or candidate.lower().endswith((".jpg", ".jpeg", ".png", ".webp"))):
                    continue
                if not allow_upscale and len(r.content) < 25_000:
                    continue
                if len(r.content) < 6_000:
                    continue
                if _save_fitted_photo(
                    r.content,
                    out_path,
                    width,
                    height,
                    min_w=floor_w,
                    min_h=floor_h,
                    allow_upscale=allow_upscale,
                ):
                    return True
            except Exception:
                continue
        return False

    def _commit(url: str, source: str) -> None:
        used_urls.add(url)
        print(f"  [image] {source}: {(film_title or clean_topic or prompt)[:60]}", flush=True)

    # 0. Exact film Wikipedia poster — most accurate match for movie scenes
    if film_title:
        poster = _wikipedia_film_poster_url(film_title, film_year)
        if poster and poster not in used_urls:
            if _try_download(poster, wiki_headers, 200, 200, allow_upscale=True):
                _commit(poster, "wikipedia poster")
                return
        year_bit = f" {film_year}" if film_year else ""
        for q in (
            f"{film_title}{year_bit} official theatrical poster",
            f"{film_title}{year_bit} movie poster",
            f"{film_title} film poster",
        ):
            for u in _search_bing_images(q, used_urls)[:10]:
                if _try_download(u, dl_headers, 400, 400, allow_upscale=True) or _try_download(
                    u, dl_headers, min_w, min_h
                ):
                    _commit(u, "bing poster")
                    return

    # 1. Wikipedia pageimages (allow upscale — fair-use posters are often small but REAL)
    for q in wiki_queries[:6]:
        for u in _search_wikipedia_images(q, used_urls)[:4]:
            if _try_download(u, wiki_headers, 200, 200, allow_upscale=True, prefer_subject=True) or _try_download(
                u, wiki_headers, 200, 200, allow_upscale=True
            ):
                _commit(u, f"wikipedia:{q[:40]}")
                return

    # 2. Bing Images — do NOT require subject tokens in URL (Amazon/IMDb CDNs use hashes)
    posterish = bool(film_title) or bool(re.search(r"\b(film|movie|poster)\b", f"{prompt} {caption}", flags=re.I))
    for q in bing_queries[:5]:
        q_use = f"{q} official poster" if posterish and "poster" not in q.lower() else q
        for u in _search_bing_images(q_use, used_urls)[:10]:
            if _try_download(u, dl_headers, 500, 400, allow_upscale=True) or _try_download(u, dl_headers, min_w, min_h):
                _commit(u, f"bing:{q_use[:40]}")
                return

    # 3. DuckDuckGo images
    for q in (bing_queries[:3] or wiki_queries[:2]):
        for u in _search_duckduckgo_images(q, used_urls)[:8]:
            if _try_download(u, dl_headers, 400, 300, allow_upscale=True):
                _commit(u, f"ddg:{q[:40]}")
                return

    # 4. Wikimedia Commons HD
    for q in (wiki_queries[:2] + bing_queries[:2]):
        for u in _search_wikimedia_images(q, used_urls)[:6]:
            if _try_download(u, wiki_headers, 700, 400, allow_upscale=True):
                _commit(u, f"commons:{q[:40]}")
                return

    # 5. Openverse CC images
    for q in (bing_queries[:2] or wiki_queries[:2]):
        for u in _search_openverse_images(q, used_urls)[:8]:
            if _try_download(u, dl_headers, 400, 300, allow_upscale=True):
                _commit(u, f"openverse:{q[:40]}")
                return

    # 6. Topic / person Wikipedia page image
    if clean_topic:
        for page in (f"{clean_topic} (film)", clean_topic, f"{clean_topic} (actor)"):
            poster = _wikipedia_film_poster_url(page.replace(" (actor)", ""), None)
            if page.endswith("(actor)"):
                # person summary image
                resp = _http_get(
                    f"https://en.wikipedia.org/api/rest_v1/page/summary/{urllib.parse.quote(clean_topic.replace(' ', '_'))}"
                )
                if resp is not None:
                    try:
                        data = resp.json()
                        poster = ((data.get("originalimage") or data.get("thumbnail") or {}).get("source"))
                    except Exception:
                        poster = None
            if poster and _try_download(poster, wiki_headers, 200, 200, allow_upscale=True):
                _commit(poster, "wikipedia topic")
                return
        for q in (f"{clean_topic} film", f"{clean_topic} movie poster", clean_topic):
            for u in _search_wikipedia_images(q, set())[:4]:
                if _try_download(u, wiki_headers, 200, 200, allow_upscale=True):
                    _commit(u, "wikipedia reuse")
                    return

    # 7. Optional Pollinations AI if API key is configured
    if api_key:
        cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
        ai_prompt = f"{clean_topic}, {prompt}" if clean_topic and clean_topic.lower() not in prompt.lower() else prompt
        if film_title:
            ai_prompt = f"{film_title} official movie poster, cinematic key art"
        encoded = urllib.parse.quote(
            f"{ai_prompt}, {cfg['style']}, ultra detailed, sharp focus, high resolution photography"
        )
        ai_w = max(width, 1280)
        ai_h = max(height, 720)
        url = (
            f"https://gen.pollinations.ai/image/{encoded}"
            f"?width={ai_w}&height={ai_h}&seed={random.randint(1000,999999)}&nologo=true&enhance=true"
        )
        try:
            r = requests.get(url, headers={"Authorization": f"Bearer {api_key}"}, timeout=90)
            if r.status_code == 200 and _save_fitted_photo(
                r.content, out_path, width, height, min_w=max(640, width // 2), min_h=max(360, height // 2),
                allow_upscale=True,
            ):
                print(f"  [image] pollinations: {(film_title or clean_topic or prompt)[:60]}", flush=True)
                return
        except Exception:
            pass

    print(f"  [image] GRADIENT FALLBACK (no real photo found): {(film_title or clean_topic or prompt)[:80]}", flush=True)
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

        img.convert("RGB").save(out_path, "JPEG", quality=97, optimize=True, subsampling=0)


def build_video(genre: str, topic: str | None, fmt: str, output_mp4: str, meta_output: str, api_key: str | None = None, custom_script: str | None = None):
    ffmpeg_exe = imageio_ffmpeg.get_ffmpeg_exe()
    cfg = GENRE_CONFIG.get(genre, GENRE_CONFIG["box_office"])
    long_form = fmt != "shorts"
    # Full HD output; oversample stills so Ken Burns zoom stays sharp
    width, height = (1920, 1080) if long_form else (1080, 1920)
    img_w, img_h = int(width * 1.25), int(height * 1.25)
    encode_v = ["-c:v", "libx264", "-crf", "17", "-preset", "fast", "-pix_fmt", "yuv420p"]
    encode_a = ["-c:a", "aac", "-b:a", "192k", "-ar", "48000", "-ac", "2"]

    is_song = genre == "song"
    script = generate_song_script(topic, custom_script) if is_song else generate_script(genre, topic, long_form, custom_script)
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
        fetch_scene_image(thumb_text, genre, img_w, img_h, thumb_bg, 999, api_key, topic or "", used_urls)
        make_thumbnail_image(thumb_bg, thumb_img, thumb_text, img_w, img_h, genre)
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
                "-vf", f"scale={width}:{height}:flags=lanczos",
                "-af", af,
                "-r", "30",
                *encode_v,
                *encode_a,
                thumb_seg,
            ],
            check=True,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        segment_files.append(thumb_seg)
        total += 3.0
        movie_cards = script.get("movie_cards") or []
        for idx, (narration, visual_prompt) in enumerate(script["scenes"]):
            img_path = os.path.join(tmp, f"scene_{idx}.jpg")
            mp3_path = os.path.join(tmp, f"scene_{idx}.mp3")
            ass_path = os.path.join(tmp, f"scene_{idx}.ass")
            seg_path = os.path.join(tmp, f"seg_{idx}.mp4")
            card = movie_cards[idx] if idx < len(movie_cards) else None

            # For movie-list cards, fetch that film's official poster by exact title + year
            image_topic = (card.get("title") if card else None) or (topic or "")
            fetch_scene_image(
                visual_prompt,
                genre,
                img_w,
                img_h,
                img_path,
                idx,
                api_key,
                image_topic,
                used_urls,
                caption=narration if not card else f"{card.get('title')} {card.get('year') or ''} official movie poster",
                film_title=(str(card.get("title") or "").strip() or None) if card else None,
                film_year=card.get("year") if card else None,
            )
            if card:
                card_path = os.path.join(tmp, f"scene_{idx}_card.jpg")
                make_movie_stat_card(img_path, card_path, card, img_w, img_h, genre)
                img_path = card_path

            s_rate, s_pitch = script["voice_styles"][idx] if script.get("voice_styles") else (cfg["rate"], cfg["pitch"])
            asyncio.run(synth_audio(narration, cfg["voice"], s_rate, s_pitch, mp3_path))
            dur = max(2.8, get_audio_duration(ffmpeg_exe, mp3_path) + 0.4)
            total += dur
            print(f"scene {idx + 1}/{len(script['scenes'])} {dur:.1f}s (total {total:.1f}s)", file=sys.stderr, flush=True)

            fps = 30
            frames = int(dur * fps)
            # Mild zoom on oversampled stills; output Full HD
            if idx % 2 == 0:
                zp = f"zoompan=z='min(zoom+0.0004,1.10)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d={frames}:s={width}x{height}:fps={fps}"
            else:
                zp = f"zoompan=z='if(lte(on,1),1.10,max(1.0,zoom-0.0004))':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d={frames}:s={width}x{height}:fps={fps}"

            if card:
                # Stats already burned onto the poster — skip captions so the card stays clean
                vf = f"scale={img_w}:{img_h}:flags=lanczos,{zp}"
            else:
                write_scene_ass(ass_path, narration, dur, width, height)
                ass_escaped = ass_path.replace("\\", "/").replace(":", "\\:")
                vf = f"scale={img_w}:{img_h}:flags=lanczos,{zp},ass='{ass_escaped}'"

            cmd = [
                ffmpeg_exe,
                "-y",
                "-loop", "1",
                "-i", img_path,
                "-i", mp3_path,
                "-vf", vf,
                "-t", f"{dur:.2f}",
                *encode_v,
                *encode_a,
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
        make_thumbnail_image(thumb_bg, outro_img, outro_text, img_w, img_h, genre)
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
                "-vf", f"scale={width}:{height}:flags=lanczos",
                "-af", f"apad=whole_dur={outro_dur:.2f}",
                "-r", "30",
                *encode_v,
                *encode_a,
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

        joined_mp4 = os.path.join(tmp, "joined.mp4")
        subprocess.run(
            [
                ffmpeg_exe,
                "-y",
                "-f", "concat",
                "-safe", "0",
                "-i", concat_list,
                "-c", "copy",
                "-movflags", "+faststart",
                joined_mp4,
            ],
            check=True,
            stdout=subprocess.DEVNULL,
            stderr=subprocess.DEVNULL,
        )
        if is_song:
            mux_song_backing(ffmpeg_exe, joined_mp4, output_mp4, total, tmp)
        else:
            shutil.copyfile(joined_mp4, output_mp4)

    # SEO pass: searchable titles/tags + dedicated YouTube thumbnail still
    seo_title = _seo_youtube_title(topic or "", script.get("title") or "", genre)
    seo_tags = _seo_tags(topic or seo_title, genre, script.get("tags") or [])
    if not long_form and "Shorts" not in seo_tags:
        seo_tags = (seo_tags + ["Shorts", "YTShorts"])[:15]
    seo_description = _ypp_description(
        seo_title,
        script.get("description") or "",
        tags_line=" ".join(f"#{re.sub(r'[^A-Za-z0-9]', '', t)}" for t in seo_tags[:8] if t),
        topic=topic or "",
        is_short=not long_form,
    )

    thumb_out = os.path.splitext(output_mp4)[0] + "_thumb.jpg"
    try:
        # Prefer the already-built title card if present in last temp — rebuild a 1280x720 YT thumb
        yt_w, yt_h = 1280, 720
        with tempfile.TemporaryDirectory() as tdir:
            bg = os.path.join(tdir, "yt_bg.jpg")
            fetch_scene_image(
                seo_title,
                genre,
                yt_w,
                yt_h,
                bg,
                998,
                api_key,
                topic or seo_title,
                set(),
                caption=seo_title,
            )
            make_thumbnail_image(bg, thumb_out, seo_title, yt_w, yt_h, genre)
        print(f"  [thumb] saved {thumb_out}", flush=True)
    except Exception as e:
        thumb_out = ""
        print(f"  [thumb] failed: {e}", flush=True)

    print(f"DONE total_duration={total / 60:.1f}min scenes={len(script['scenes'])}", file=sys.stderr, flush=True)

    with open(meta_output, "w") as f:
        json.dump(
            {
                "title": seo_title,
                "description": seo_description,
                "tags": seo_tags,
                "thumbnail": thumb_out if thumb_out and os.path.exists(thumb_out) else None,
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
