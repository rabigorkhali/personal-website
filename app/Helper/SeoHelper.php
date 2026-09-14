<?php

namespace App\Helper;

class SeoHelper
{
    /**
     * Generate JSON-LD schema markup for Person
     */
    public static function generatePersonSchema()
    {
        $seoConfig = config('seo');
        $person = $seoConfig['person'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $person['name'],
            'jobTitle' => $person['job_title'],
            'description' => $person['description'],
            'birthDate' => $person['birth_date'],
            'age' => $person['age'],
            'url' => $seoConfig['site']['url'],
            'image' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
            'email' => $seoConfig['site']['contact_email'],
            'telephone' => $seoConfig['site']['contact_phone'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $seoConfig['site']['location']['city'],
                'addressRegion' => $seoConfig['site']['location']['region'],
                'addressCountry' => $seoConfig['site']['location']['country']
            ],
            'sameAs' => array_values($seoConfig['site']['social']),
            'knowsAbout' => array_column($person['skills'], 'name'),
            'hasOccupation' => [
                '@type' => 'Occupation',
                'name' => $person['job_title'],
                'description' => $person['description']
            ]
        ];

        // Add education
        if (!empty($person['education'])) {
            $schema['alumniOf'] = [];
            foreach ($person['education'] as $education) {
                $schema['alumniOf'][] = [
                    '@type' => 'EducationalOrganization',
                    'name' => $education['institution'],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => $education['location']
                    ]
                ];
            }
        }

        // Add work experience
        if (!empty($person['work_experience'])) {
            $schema['worksFor'] = [];
            foreach ($person['work_experience'] as $work) {
                $schema['worksFor'][] = [
                    '@type' => 'Organization',
                    'name' => $work['company'],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => $work['location']
                    ]
                ];
            }
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JSON-LD schema markup for Organization
     */
    public static function generateOrganizationSchema()
    {
        $seoConfig = config('seo');
        $organization = $seoConfig['organization'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $organization['name'],
            'description' => $organization['description'],
            'url' => $organization['url'],
            'logo' => $organization['url'] . $organization['logo'],
            'foundingDate' => $organization['founding_date'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'name' => $organization['contact_point']['name'],
                'email' => $organization['contact_point']['email'],
                'telephone' => $organization['contact_point']['telephone'],
                'contactType' => 'customer service'
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $organization['address']['street_address'],
                'addressLocality' => $organization['address']['address_locality'],
                'addressRegion' => $organization['address']['address_region'],
                'addressCountry' => $organization['address']['address_country']
            ],
            'sameAs' => $organization['same_as']
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JSON-LD schema markup for Website
     */
    public static function generateWebsiteSchema()
    {
        $seoConfig = config('seo');
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $seoConfig['site']['name'],
            'description' => $seoConfig['site']['description'],
            'url' => $seoConfig['site']['url'],
            'author' => [
                '@type' => 'Person',
                'name' => $seoConfig['person']['name']
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $seoConfig['organization']['name'],
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $seoConfig['site']['url'] . $seoConfig['site']['logo']
                ]
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $seoConfig['site']['url'] . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JSON-LD schema markup for Projects/Portfolio
     */
    public static function generateProjectsSchema()
    {
        $seoConfig = config('seo');
        $projects = $seoConfig['projects'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Portfolio Projects',
            'description' => 'Professional projects and work history showcasing expertise in GIS development, Laravel applications, and geospatial solutions',
            'itemListElement' => []
        ];

        foreach ($projects as $index => $project) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'CreativeWork',
                    'name' => $project['name'],
                    'description' => $project['description'],
                    'url' => $project['url'] ?? null,
                    'keywords' => implode(', ', $project['technologies']),
                    'locationCreated' => [
                        '@type' => 'Place',
                        'name' => $project['location']
                    ],
                    'creator' => [
                        '@type' => 'Person',
                        'name' => $seoConfig['person']['name']
                    ]
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JSON-LD schema markup for Skills
     */
    public static function generateSkillsSchema()
    {
        $seoConfig = config('seo');
        $skills = $seoConfig['person']['skills'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Technical Skills & Expertise',
            'description' => 'Technical skills and expertise gained through 8+ years of professional experience',
            'itemListElement' => []
        ];

        foreach ($skills as $index => $skill) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'DefinedTerm',
                    'name' => $skill['name'],
                    'description' => $skill['category'],
                    'additionalProperty' => [
                        '@type' => 'PropertyValue',
                        'name' => 'proficiency',
                        'value' => $skill['level'] . '%'
                    ]
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate meta tags for SEO
     */
    public static function generateMetaTags($title = null, $description = null, $keywords = null, $canonical = null, $image = null)
    {
        $seoConfig = config('seo');
        $defaultMeta = $seoConfig['default_meta'];
        
        $title = $title ?: $defaultMeta['title'];
        $description = $description ?: $defaultMeta['description'];
        $keywords = $keywords ?: implode(', ', $seoConfig['site']['keywords']);
        $canonical = $canonical ?: $seoConfig['site']['url'];
        $image = $image ?: $seoConfig['site']['url'] . $seoConfig['site']['logo'];
        
        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'image' => $image,
            'author' => $defaultMeta['author'],
            'robots' => $defaultMeta['robots'],
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $image,
            'og_url' => $canonical,
            'og_type' => $defaultMeta['og_type'],
            'og_site_name' => $seoConfig['site']['name'],
            'twitter_card' => $defaultMeta['twitter_card'],
            'twitter_site' => $defaultMeta['twitter_site'],
            'twitter_creator' => $defaultMeta['twitter_creator'],
            'twitter_title' => $title,
            'twitter_description' => $description,
            'twitter_image' => $image
        ];
    }

    /**
     * Generate breadcrumb schema
     */
    public static function generateBreadcrumbSchema($items)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];

        foreach ($items as $index => $item) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? null
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate FAQ schema
     */
    public static function generateFaqSchema($faqs)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => []
        ];

        foreach ($faqs as $faq) {
            $schema['mainEntity'][] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer']
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate ProfessionalService schema
     */
    public static function generateProfessionalServiceSchema()
    {
        $seoConfig = config('seo');
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Rabi Gorkhali - Professional Web Development & GIS Services',
            'description' => 'Professional web development and GIS services specializing in Laravel, PHP, PostgreSQL, PostGIS, and geospatial solutions.',
            'url' => $seoConfig['site']['url'],
            'logo' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
            'image' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
            'telephone' => $seoConfig['site']['contact_phone'],
            'email' => $seoConfig['site']['contact_email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $seoConfig['site']['location']['address'],
                'addressLocality' => $seoConfig['site']['location']['city'],
                'addressRegion' => $seoConfig['site']['location']['region'],
                'addressCountry' => $seoConfig['site']['location']['country']
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '27.67369917620187',
                'longitude' => '85.43085777616514'
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Nepal'
            ],
            'serviceType' => [
                'Web Development',
                'GIS Development',
                'Laravel Development',
                'PHP Development',
                'PostGIS Development',
                'Database Design',
                'API Development',
                'Spatial Analysis',
                'GPS Tracking Systems',
                'Geospatial Solutions'
            ],
            'provider' => [
                '@type' => 'Person',
                'name' => $seoConfig['person']['name'],
                'jobTitle' => $seoConfig['person']['job_title'],
                'email' => $seoConfig['site']['contact_email'],
                'telephone' => $seoConfig['site']['contact_phone']
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Web Development & GIS Services',
                'itemListElement' => [
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'Laravel Web Development',
                            'description' => 'Custom Laravel applications and web development services'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'GIS Development',
                            'description' => 'Geographic Information System development using PostGIS and PgRouting'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'Database Design',
                            'description' => 'PostgreSQL and MySQL database design and optimization'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'API Development',
                            'description' => 'RESTful API development and integration services'
                        ]
                    ]
                ]
            ],
            'sameAs' => array_values($seoConfig['site']['social'])
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate LocalBusiness schema
     */
    public static function generateLocalBusinessSchema()
    {
        $seoConfig = config('seo');
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'Rabi Gorkhali - Professional Services',
            'description' => 'Professional web development and GIS services in Bhaktapur, Nepal',
            'url' => $seoConfig['site']['url'],
            'logo' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
            'image' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
            'telephone' => $seoConfig['site']['contact_phone'],
            'email' => $seoConfig['site']['contact_email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $seoConfig['site']['location']['address'],
                'addressLocality' => $seoConfig['site']['location']['city'],
                'addressRegion' => $seoConfig['site']['location']['region'],
                'addressCountry' => $seoConfig['site']['location']['country']
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '27.67369917620187',
                'longitude' => '85.43085777616514'
            ],
            'openingHours' => 'Mo-Fr 09:00-18:00',
            'priceRange' => '$$',
            'currenciesAccepted' => 'NPR, USD',
            'paymentAccepted' => 'Cash, Bank Transfer, PayPal',
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Nepal'
            ],
            'founder' => [
                '@type' => 'Person',
                'name' => $seoConfig['person']['name']
            ],
            'foundingDate' => '2016',
            'sameAs' => array_values($seoConfig['site']['social'])
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate ContactPoint schema
     */
    public static function generateContactPointSchema()
    {
        $seoConfig = config('seo');
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact Rabi Gorkhali',
            'description' => 'Get in touch for collaboration opportunities, project discussions, or any inquiries about services',
            'url' => $seoConfig['site']['url'] . '#contact',
            'mainEntity' => [
                '@type' => 'ContactPoint',
                'name' => 'Rabi Gorkhali Contact Information',
                'telephone' => $seoConfig['site']['contact_phone'],
                'email' => $seoConfig['site']['contact_email'],
                'contactType' => 'customer service',
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Nepal'
                ],
                'availableLanguage' => ['English', 'Nepali', 'Newari', 'Hindi'],
                'hoursAvailable' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '09:00',
                    'closes' => '18:00'
                ]
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $seoConfig['site']['location']['address'],
                'addressLocality' => $seoConfig['site']['location']['city'],
                'addressRegion' => $seoConfig['site']['location']['region'],
                'addressCountry' => $seoConfig['site']['location']['country']
            ]
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate SoftwareApplication schema for projects
     */
    public static function generateSoftwareApplicationSchema()
    {
        $seoConfig = config('seo');
        $projects = $seoConfig['projects'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Software Applications & Projects',
            'description' => 'Professional software applications and projects developed by Rabi Gorkhali',
            'itemListElement' => []
        ];

        foreach ($projects as $index => $project) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'SoftwareApplication',
                    'name' => $project['name'],
                    'description' => $project['description'],
                    'url' => $project['url'] ?? null,
                    'applicationCategory' => 'WebApplication',
                    'operatingSystem' => 'Web Browser',
                    'softwareVersion' => '1.0',
                    'datePublished' => '2020-01-01',
                    'author' => [
                        '@type' => 'Person',
                        'name' => $seoConfig['person']['name']
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => $project['company'] ?? 'Independent Project'
                    ],
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'USD',
                        'availability' => 'https://schema.org/InStock'
                    ],
                    'keywords' => implode(', ', $project['technologies']),
                    'programmingLanguage' => array_filter($project['technologies'], function($tech) {
                        return in_array(strtolower($tech), ['php', 'javascript', 'laravel', 'node.js', 'html', 'css']);
                    })
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate Course schema for educational background
     */
    public static function generateCourseSchema()
    {
        $seoConfig = config('seo');
        $education = $seoConfig['person']['education'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Educational Background',
            'description' => 'Educational qualifications and courses completed by Rabi Gorkhali',
            'itemListElement' => []
        ];

        foreach ($education as $index => $edu) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'Course',
                    'name' => $edu['degree'],
                    'description' => $edu['degree'] . ' from ' . $edu['institution'],
                    'provider' => [
                        '@type' => 'EducationalOrganization',
                        'name' => $edu['institution'],
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => $edu['location']
                        ]
                    ],
                    'courseMode' => 'OnSite',
                    'educationalLevel' => $index === 0 ? 'Graduate' : ($index === 1 ? 'Undergraduate' : 'Diploma'),
                    'timeRequired' => 'P' . ($edu['end_date'] - $edu['start_date']) . 'Y',
                    'datePublished' => $edu['start_date'] . '-01-01',
                    'inLanguage' => 'English'
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JobPosting schema for work experience
     */
    public static function generateJobPostingSchema()
    {
        $seoConfig = config('seo');
        $workExperience = $seoConfig['person']['work_experience'];
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Professional Work Experience',
            'description' => 'Professional work experience and career history of Rabi Gorkhali',
            'itemListElement' => []
        ];

        foreach ($workExperience as $index => $job) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'JobPosting',
                    'title' => $job['title'],
                    'description' => $job['description'],
                    'datePosted' => $job['start_date'] . '-01-01',
                    'validThrough' => $job['end_date'] === 'Present' ? null : $job['end_date'] . '-12-31',
                    'employmentType' => 'FULL_TIME',
                    'hiringOrganization' => [
                        '@type' => 'Organization',
                        'name' => $job['company'],
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => $job['location']
                        ]
                    ],
                    'jobLocation' => [
                        '@type' => 'Place',
                        'name' => $job['location']
                    ],
                    'applicantLocationRequirements' => [
                        '@type' => 'Country',
                        'name' => 'Nepal'
                    ],
                    'skills' => [
                        'Laravel Development',
                        'PHP Programming',
                        'GIS Development',
                        'PostgreSQL',
                        'JavaScript',
                        'Web Development'
                    ]
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate default FAQ schema for common questions
     */
    public static function generateDefaultFaqSchema()
    {
        $faqs = [
            [
                'question' => 'What services does Rabi Gorkhali offer?',
                'answer' => 'Rabi Gorkhali offers comprehensive web development services including Laravel development, PHP programming, GIS development using PostGIS and PgRouting, database design with PostgreSQL and MySQL, API development, and geospatial solutions for GPS tracking systems.'
            ],
            [
                'question' => 'What is the experience level of Rabi Gorkhali?',
                'answer' => 'Rabi Gorkhali has over 8 years of professional experience in web development and GIS technologies, with expertise in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting. He has worked on various projects including the National Ambulance GPS System for Nepal Government.'
            ],
            [
                'question' => 'Where is Rabi Gorkhali located?',
                'answer' => 'Rabi Gorkhali is located in Bhaktapur, Nepal, and provides services both locally and internationally through remote work arrangements.'
            ],
            [
                'question' => 'What technologies does Rabi Gorkhali specialize in?',
                'answer' => 'Rabi specializes in GIS (PostGIS, PgRouting), PHP (Laravel, CodeIgniter, WordPress, Livewire), Database (PostgreSQL, MySQL, PL/SQL), JavaScript (Node.js, jQuery, Vanilla), Frontend (HTML, CSS, Bootstrap), and Project Management Tools (Redmine, GitLab, Jira).'
            ],
            [
                'question' => 'How can I contact Rabi Gorkhali?',
                'answer' => 'You can contact Rabi Gorkhali via email at rabigorkhaly@gmail.com or phone at +977 9843169319. He is also available on social media platforms including LinkedIn, Twitter, Facebook, and Instagram.'
            ],
            [
                'question' => 'Does Rabi Gorkhali work on freelance projects?',
                'answer' => 'Yes, Rabi Gorkhali is available for freelance projects and remote work. He has experience working with international clients and teams from various countries including USA, Japan, and Nepal.'
            ]
        ];

        return self::generateFaqSchema($faqs);
    }

    /**
     * Public frontend URLs that should appear in sitemap.xml for SEO / AI discovery.
     *
     * @return list<array{path:string,priority:float,changefreq:string,title?:string}>
     */
    public static function frontendSeoUrls(): array
    {
        return [
            [
                'path' => '/',
                'priority' => 1.0,
                'changefreq' => 'daily',
                'title' => 'Home',
            ],
            [
                'path' => '/free-file-converter',
                'priority' => 0.98,
                'changefreq' => 'daily',
                'title' => 'Free PDF to Word / Word to PDF / Image Converter',
            ],
            [
                'path' => '/free-ai-text-detector',
                'priority' => 0.95,
                'changefreq' => 'daily',
                'title' => 'Free AI Text Detector',
            ],
            [
                'path' => '/free-website-analyzer',
                'priority' => 0.95,
                'changefreq' => 'daily',
                'title' => 'Free Website Audit & Analyzer',
            ],
            [
                'path' => '/internet-calculator-hub',
                'priority' => 0.9,
                'changefreq' => 'weekly',
                'title' => 'Internet Calculator Hub',
            ],
            [
                'path' => '/fun-viral-tools',
                'priority' => 0.9,
                'changefreq' => 'weekly',
                'title' => 'Fun Viral Tools',
            ],
            [
                'path' => '/games',
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'title' => 'Games',
            ],
        ];
    }

    /**
     * Absolute base URL for sitemap generation (never localhost in production files).
     */
    public static function sitemapBaseUrl(): string
    {
        $configured = rtrim((string) config('seo.site.url', config('app.url')), '/');

        if ($configured === '' || str_contains($configured, 'localhost') || str_contains($configured, '127.0.0.1')) {
            return 'https://rabigorkhali.com.np';
        }

        return $configured;
    }
}
