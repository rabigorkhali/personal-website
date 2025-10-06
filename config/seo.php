<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SEO Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for SEO optimization including
    | meta tags, schema markup, and social media optimization.
    |
    */

    'site' => [
        'name' => 'Rabi Gorkhali',
        'description' => 'Senior Backend & GIS Developer with 8+ years of experience in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting. Passionate about technology and social service.',
        'url' => env('APP_URL', 'https://rabigorkhali.com.np'),
        'logo' => '/assets/img/rabigorkhaliphoto.png',
        'favicon' => '/assets/img/rabigorkhaliphoto.png',
        'keywords' => [
            'Rabi Gorkhali',
            'Senior Backend Developer',
            'GIS Developer',
            'Laravel Expert',
            'PHP Developer',
            'PostGIS Developer',
            'PgRouting',
            'PostgreSQL',
            'Full Stack Developer',
            'Nepal Developer',
            'Bhaktapur Developer',
            'Web Development',
            'Geographic Information System',
            'Spatial Analysis',
            'GPS Tracking',
            'Geospatial Solutions',
            'Software Development',
            'Database Design',
            'API Development',
            'Project Management'
        ],
        'author' => 'Rabi Gorkhali',
        'contact_email' => 'rabigorkhaly@gmail.com',
        'contact_phone' => '+977 9843169319',
        'location' => [
            'address' => 'Bhaktapur, Nepal',
            'country' => 'Nepal',
            'region' => 'Bagmati Province',
            'city' => 'Bhaktapur'
        ],
        'social' => [
            'twitter' => 'https://x.com/RabiGorkhali',
            'facebook' => 'https://www.facebook.com/hiRabiGorkhali',
            'instagram' => 'https://www.instagram.com/rabi_gorkhali/',
            'linkedin' => 'https://www.linkedin.com/in/rabi-gorkhali-b47598132/',
            'github' => 'https://github.com/rabigorkhali',
            'website' => 'https://rabigorkhali.com.np'
        ]
    ],

    'person' => [
        'name' => 'Rabi Gorkhali',
        'job_title' => 'Senior Backend & GIS Developer',
        'description' => 'Passionate about technology and social service, dedicated to creating solutions that make a positive impact on the world.',
        'birth_date' => '1994-09-18',
        'age' => 31,
        'education' => [
            [
                'degree' => 'Master of Business Administration (Project Management + HR Management)',
                'institution' => 'Himalayan College of Management',
                'location' => 'Kamalpokhari-Kathmandu, Nepal',
                'affiliation' => 'Infrastructure Kuala Lumpur University, Malaysia',
                'start_date' => '2023',
                'end_date' => '2025'
            ],
            [
                'degree' => 'Bachelor Honors in Computing',
                'institution' => 'The British College',
                'location' => 'Thapathali-Kathmandu, Nepal',
                'affiliation' => 'Leeds Beckett University, UK',
                'start_date' => '2015',
                'end_date' => '2018'
            ],
            [
                'degree' => 'Diploma Engineering in IT',
                'institution' => 'Nepal Banepa Polytechnic Institute',
                'location' => 'Banepa, Kavre, Nepal',
                'affiliation' => 'CTEVT',
                'start_date' => '2011',
                'end_date' => '2014'
            ]
        ],
        'skills' => [
            [
                'name' => 'GIS (PostGIS, PgRouting)',
                'level' => 100,
                'category' => 'Geographic Information Systems'
            ],
            [
                'name' => 'PHP (Laravel, CodeIgniter, WordPress, Livewire)',
                'level' => 100,
                'category' => 'Backend Development'
            ],
            [
                'name' => 'Database (PostgreSQL, MySQL, PL/SQL)',
                'level' => 100,
                'category' => 'Database Management'
            ],
            [
                'name' => 'JavaScript (Node.js, jQuery, Vanilla)',
                'level' => 80,
                'category' => 'Frontend Development'
            ],
            [
                'name' => 'Frontend (HTML, CSS, Bootstrap)',
                'level' => 80,
                'category' => 'Frontend Development'
            ],
            [
                'name' => 'Project Management Tools (Redmine, GitLab, Jira)',
                'level' => 80,
                'category' => 'Project Management'
            ]
        ],
        'languages' => [
            [
                'name' => 'English',
                'level' => 'Professional',
                'rating' => 4
            ],
            [
                'name' => 'Nepali',
                'level' => 'Native',
                'rating' => 5
            ],
            [
                'name' => 'Newari',
                'level' => 'Conversational',
                'rating' => 3
            ],
            [
                'name' => 'Hindi',
                'level' => 'Basic',
                'rating' => 3
            ]
        ],
        'work_experience' => [
            [
                'title' => 'Laravel Developer/Web technology Manager',
                'company' => 'SermonView',
                'location' => 'USA (Remote)',
                'start_date' => '2023',
                'end_date' => 'Present',
                'description' => 'Develop and maintain Laravel-based applications for church management, work on WordPress plugins and custom solutions, collaborate with international team on SaaS platform development.'
            ],
            [
                'title' => 'Senior Backend (Laravel/Node) & GIS Developer',
                'company' => 'Ekbana Solution',
                'location' => 'Patan, Nepal',
                'start_date' => '2018',
                'end_date' => '2024',
                'description' => 'Developed complex GIS applications using PostGIS and PgRouting, built backend systems for GPS tracking and geospatial analysis, led development of National Ambulance GPS System for Nepal Government.'
            ],
            [
                'title' => 'Full Stack Web Developer (Intern & Junior)',
                'company' => 'Softwarise IT',
                'location' => 'Bhaktapur, Nepal',
                'start_date' => '2016',
                'end_date' => '2018',
                'description' => 'Developed web applications using PHP, Laravel, and JavaScript, worked on database design and implementation, gained foundational experience in full-stack development.'
            ]
        ],
        'hobbies' => [
            'Trekking & Hiking',
            'Coding',
            'Futsal',
            'Playing Musical Instruments',
            'Learning new things',
            'Reading Books',
            'Helping Others'
        ],
        'achievements' => [
            [
                'title' => 'President - Rotaract Club',
                'description' => 'Led Rotaract Club of Bhaktapur (2017-2018), planning activities, recruiting members, and collaborating with organizations for community service',
                'date' => '2017-2018',
                'type' => 'Leadership'
            ],
            [
                'title' => 'National Ambulance GPS System',
                'description' => 'Led development of humanitarian project by Nepal Government to track live nearest ambulance locations',
                'date' => '2018-2024',
                'type' => 'Technical Achievement'
            ]
        ]
    ],

    'organization' => [
        'name' => 'Rabi Gorkhali - Professional Services',
        'description' => 'Professional web development and GIS services specializing in Laravel, PHP, PostgreSQL, and geospatial solutions.',
        'url' => env('APP_URL', 'https://rabigorkhali.com.np'),
        'logo' => '/assets/img/rabigorkhaliphoto.png',
        'founding_date' => '2016',
        'contact_point' => [
            'name' => 'Rabi Gorkhali',
            'email' => 'rabigorkhaly@gmail.com',
            'telephone' => '+977 9843169319'
        ],
        'address' => [
            'street_address' => 'Bhaktapur',
            'address_locality' => 'Bhaktapur',
            'address_region' => 'Bagmati Province',
            'address_country' => 'Nepal'
        ],
        'same_as' => [
            'https://x.com/RabiGorkhali',
            'https://www.facebook.com/hiRabiGorkhali',
            'https://www.instagram.com/rabi_gorkhali/',
            'https://www.linkedin.com/in/rabi-gorkhali-b47598132/',
            'https://github.com/rabigorkhali'
        ]
    ],

    'projects' => [
        [
            'name' => 'National Ambulance GPS System',
            'description' => 'Humanitarian project by Nepal Government to track live nearest ambulance locations based on patient location via mobile app or call.',
            'url' => 'https://ambulance.gov.np',
            'technologies' => ['Laravel', 'JavaScript', 'HTML', 'CSS', 'Bootstrap', 'GIT', 'Node.js', 'PgRouting', 'PostGIS', 'PostgreSQL', 'GPS Configs'],
            'location' => 'Kathmandu, Nepal',
            'status' => 'Completed',
            'team_size' => 8,
            'role' => 'Built backend system & API using Laravel, database design and implementation, guided junior developers.',
            'company' => 'Nepal Government',
            'client' => 'Ministry of Health, Nepal'
        ],
        [
            'name' => 'Chatty EC - Cryptocurrency E-commerce',
            'description' => 'Japanese online shopping platform using CHATTY cryptocurrency for buying and selling goods.',
            'url' => 'https://chattyec.com',
            'technologies' => ['Laravel', 'JavaScript', 'Bootstrap', 'REST API', 'GIT', 'MySQL'],
            'location' => 'Japan',
            'status' => 'Completed',
            'team_size' => 4,
            'role' => 'Built frontend and backend system, integrated CHATTY API for payment features, database design.',
            'company' => 'Chatty Corporation',
            'client' => 'Japanese E-commerce Platform'
        ],
        [
            'name' => 'Interest Tracker - Church Management SaaS',
            'description' => 'Complete SaaS for Adventist churches to manage interests, events and church activities.',
            'url' => 'https://interesttracker.org',
            'technologies' => ['Laravel', 'JavaScript', 'HTML', 'CSS', 'Bootstrap', 'GIT', 'MySQL', 'WordPress'],
            'location' => 'USA',
            'status' => 'Monthly Service',
            'team_size' => 15,
            'role' => 'Developed entire system except designing, WordPress plugins.',
            'company' => 'SermonView',
            'client' => 'Adventist Churches'
        ],
        [
            'name' => 'Donatepur - Crowdfunding Platform',
            'description' => 'Crowdfunding platform for social causes and community support.',
            'url' => 'https://donatepur.com',
            'technologies' => ['Laravel', 'JavaScript', 'HTML', 'CSS', 'Bootstrap', 'GIT', 'MySQL', 'Redis', 'GeoData'],
            'location' => 'Nepal',
            'status' => 'Development Phase',
            'team_size' => 1,
            'role' => 'Developed entire system solely.',
            'company' => 'Independent Project',
            'client' => 'Social Causes & Community Support'
        ]
    ],

    'default_meta' => [
        'title' => 'Rabi Gorkhali - Senior Backend & GIS Developer',
        'description' => 'Senior Backend & GIS Developer with 8+ years of experience in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting. Passionate about technology and social service.',
        'keywords' => 'Rabi Gorkhali, Senior Backend Developer, GIS Developer, Laravel Expert, PHP Developer, PostGIS Developer, Nepal Developer',
        'author' => 'Rabi Gorkhali',
        'robots' => 'index, follow',
        'canonical' => null,
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_site' => '@RabiGorkhali',
        'twitter_creator' => '@RabiGorkhali'
    ]
];
