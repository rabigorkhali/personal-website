<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Helper\SeoHelper;

class SeoController extends Controller
{
    /**
     * Generate and return the main sitemap
     */
    public function sitemap()
    {
        $seoConfig = config('seo');
        
        $urls = [
            [
                'loc' => $seoConfig['site']['url'],
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '1.0',
                'images' => [
                    [
                        'loc' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
                        'title' => 'Rabi Gorkhali - Senior Backend & GIS Developer',
                        'caption' => 'Professional profile photo of Rabi Gorkhali'
                    ]
                ]
            ],
            [
                'loc' => $seoConfig['site']['url'] . '/free-ai-text-detector',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'daily',
                'priority' => '0.95',
                'images' => [
                    [
                        'loc' => $seoConfig['site']['url'] . '/assets/img/ai-text-detector-og.png',
                        'title' => 'Free AI Text Detector - AI Content Checker & ChatGPT Detector',
                        'caption' => 'Advanced AI detection tool. Detect ChatGPT, GPT-4, and AI-generated content instantly.'
                    ]
                ]
            ],
            [
                'loc' => $seoConfig['site']['url'] . '/free-website-analyzer',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'daily',
                'priority' => '0.95',
                'images' => [
                    [
                        'loc' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
                        'title' => 'Free Website Audit & Analyzer | Free Website Performance Checker',
                        'caption' => 'Free website audit, free website analyse, and free website performance checker for SEO, mobile, meta tags, and speed.'
                    ]
                ]
            ],
            [
                'loc' => $seoConfig['site']['url'] . '/internet-calculator-hub',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
                'images' => [
                    [
                        'loc' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
                        'title' => 'Internet Calculator Hub - Salary Tax, VAT, BMI, SIP & More',
                        'caption' => 'Free online calculators for salary tax, VAT, inflation, BMI, pregnancy, age, SIP, compound interest, and carbon footprint.'
                    ]
                ]
            ],
            [
                'loc' => $seoConfig['site']['url'] . '/fun-viral-tools',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.9',
                'images' => [
                    [
                        'loc' => $seoConfig['site']['url'] . $seoConfig['site']['logo'],
                        'title' => 'Fun Viral Tools - Website Age, Startup Roast, Color Palette & More',
                        'caption' => 'Viral web tools: how old does your website look, startup roast, first impression test, logo similarity, font finder, color palette, and more.'
                    ]
                ]
            ],
            [
                'loc' => $seoConfig['site']['url'] . '#about',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.9'
            ],
            [
                'loc' => $seoConfig['site']['url'] . '#skills',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'loc' => $seoConfig['site']['url'] . '#resume',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'loc' => $seoConfig['site']['url'] . '#projects',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'loc' => $seoConfig['site']['url'] . '#contact',
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ]
        ];

        // Add project URLs
        foreach ($seoConfig['projects'] as $project) {
            if (isset($project['url']) && $project['url']) {
                $urls[] = [
                    'loc' => $project['url'],
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.7'
                ];
            }
        }

        // Add social media profiles
        foreach ($seoConfig['site']['social'] as $platform => $url) {
            if ($platform !== 'website') {
                $urls[] = [
                    'loc' => $url,
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.5'
                ];
            }
        }

        $xml = $this->generateSitemapXml($urls);
        
        return response($xml, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600') // Cache for 1 hour
            ->header('X-Robots-Tag', 'noindex'); // Don't index sitemap itself
    }

    /**
     * Generate robots.txt with enhanced SEO directives
     */
    public function robots()
    {
        $seoConfig = config('seo');
        $baseUrl = rtrim($seoConfig['site']['url'], '/');
        
        $robots = "# Robots.txt for {$seoConfig['site']['name']}\n";
        $robots .= "# Generated: " . date('Y-m-d H:i:s') . "\n\n";
        
        // Global rules for all crawlers
        $robots .= "User-agent: *\n";
        $robots .= "Allow: /\n\n";
        
        // Sitemaps (primary and additional)
        $robots .= "# Sitemaps\n";
        $robots .= "Sitemap: {$baseUrl}/sitemap.xml\n";
        
        // Check for additional sitemap files
        if (file_exists(public_path('sitemap_page.xml'))) {
            $robots .= "Sitemap: {$baseUrl}/sitemap_page.xml\n";
        }
        if (file_exists(public_path('sitemap_post.xml'))) {
            $robots .= "Sitemap: {$baseUrl}/sitemap_post.xml\n";
        }
        $robots .= "\n";
        
        // Crawl delay for respectful crawling
        $robots .= "# Crawl-delay for respectful crawling\n";
        $robots .= "Crawl-delay: 1\n\n";
        
        // Disallow admin and backend areas
        $robots .= "# Disallow admin and backend areas\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /admin\n";
        $robots .= "Disallow: /login\n";
        $robots .= "Disallow: /register\n";
        $robots .= "Disallow: /password/\n";
        $robots .= "Disallow: /logout\n\n";
        
        // Disallow system directories
        $robots .= "# Disallow system directories\n";
        $robots .= "Disallow: /storage/\n";
        $robots .= "Disallow: /vendor/\n";
        $robots .= "Disallow: /bootstrap/\n";
        $robots .= "Disallow: /config/\n";
        $robots .= "Disallow: /database/\n";
        $robots .= "Disallow: /resources/\n";
        $robots .= "Disallow: /tests/\n";
        $robots .= "Disallow: /node_modules/\n\n";
        
        // Disallow sensitive files
        $robots .= "# Disallow sensitive files\n";
        $robots .= "Disallow: /.env\n";
        $robots .= "Disallow: /.git/\n";
        $robots .= "Disallow: /.gitignore\n";
        $robots .= "Disallow: /composer.json\n";
        $robots .= "Disallow: /composer.lock\n";
        $robots .= "Disallow: /package.json\n";
        $robots .= "Disallow: /package-lock.json\n";
        $robots .= "Disallow: /phpunit.xml\n";
        $robots .= "Disallow: /webpack.mix.js\n";
        $robots .= "Disallow: /*.md$\n\n";
        
        // Disallow upload directories (if private)
        $robots .= "# Upload directories\n";
        $robots .= "Disallow: /public/storage/\n";
        $robots .= "Disallow: /public/uploads/\n\n";
        
        // Allow important public directories
        $robots .= "# Allow important public resources\n";
        $robots .= "Allow: /public/assets/\n";
        $robots .= "Allow: /public/theme/\n";
        $robots .= "Allow: /public/frontend/\n";
        $robots .= "Allow: /public/compiled/\n";
        $robots .= "Allow: /*.css$\n";
        $robots .= "Allow: /*.js$\n";
        $robots .= "Allow: /*.jpg$\n";
        $robots .= "Allow: /*.jpeg$\n";
        $robots .= "Allow: /*.png$\n";
        $robots .= "Allow: /*.gif$\n";
        $robots .= "Allow: /*.svg$\n";
        $robots .= "Allow: /*.webp$\n\n";
        
        // Specific rules for Google bots
        $robots .= "# Google-specific rules\n";
        $robots .= "User-agent: Googlebot\n";
        $robots .= "Allow: /\n";
        $robots .= "Crawl-delay: 0\n\n";
        
        $robots .= "User-agent: Googlebot-Image\n";
        $robots .= "Allow: /public/assets/\n";
        $robots .= "Allow: /public/theme/\n";
        $robots .= "Allow: /public/frontend/\n\n";
        
        // Specific rules for Bing
        $robots .= "# Bing-specific rules\n";
        $robots .= "User-agent: Bingbot\n";
        $robots .= "Allow: /\n";
        $robots .= "Crawl-delay: 1\n\n";
        
        // Block bad bots (optional - uncomment if needed)
        $robots .= "# Block known bad bots (uncomment if needed)\n";
        $robots .= "# User-agent: AhrefsBot\n";
        $robots .= "# Disallow: /\n\n";
        $robots .= "# User-agent: SemrushBot\n";
        $robots .= "# Disallow: /\n\n";
        
        // Host declaration (preferred domain)
        $robots .= "# Preferred domain\n";
        $robots .= "Host: {$baseUrl}\n\n";
        
        // Additional information
        $robots .= "# For more information:\n";
        $robots .= "# Contact: {$seoConfig['site']['contact_email']}\n";
        $robots .= "# Website: {$baseUrl}\n";
        
        return response($robots, 200)
            ->header('Content-Type', 'text/plain')
            ->header('Cache-Control', 'public, max-age=86400'); // Cache for 24 hours
    }

    /**
     * Generate XML sitemap from URLs array
     */
    private function generateSitemapXml($urls)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        $xml .= ' xmlns:xhtml="http://www.w3.org/1999/xhtml"';
        $xml .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
        $xml .= ' xmlns:video="http://www.google.com/schemas/sitemap-video/1.1"';
        $xml .= ' xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "        <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "        <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "        <priority>" . $url['priority'] . "</priority>\n";
            
            if (isset($url['images'])) {
                foreach ($url['images'] as $image) {
                    $xml .= "        <image:image>\n";
                    $xml .= "            <image:loc>" . htmlspecialchars($image['loc']) . "</image:loc>\n";
                    $xml .= "            <image:title>" . htmlspecialchars($image['title']) . "</image:title>\n";
                    $xml .= "            <image:caption>" . htmlspecialchars($image['caption']) . "</image:caption>\n";
                    $xml .= "        </image:image>\n";
                }
            }
            
            $xml .= "    </url>\n";
        }

        $xml .= "</urlset>\n";
        
        return $xml;
    }

    /**
     * Generate JSON-LD schema for specific page
     */
    public function schema($type = 'person')
    {
        $schema = '';
        
        switch ($type) {
            case 'person':
                $schema = SeoHelper::generatePersonSchema();
                break;
            case 'organization':
                $schema = SeoHelper::generateOrganizationSchema();
                break;
            case 'website':
                $schema = SeoHelper::generateWebsiteSchema();
                break;
            case 'projects':
                $schema = SeoHelper::generateProjectsSchema();
                break;
            case 'skills':
                $schema = SeoHelper::generateSkillsSchema();
                break;
            case 'professional-service':
                $schema = SeoHelper::generateProfessionalServiceSchema();
                break;
            case 'local-business':
                $schema = SeoHelper::generateLocalBusinessSchema();
                break;
            case 'contact-point':
                $schema = SeoHelper::generateContactPointSchema();
                break;
            case 'software-application':
                $schema = SeoHelper::generateSoftwareApplicationSchema();
                break;
            case 'course':
                $schema = SeoHelper::generateCourseSchema();
                break;
            case 'job-posting':
                $schema = SeoHelper::generateJobPostingSchema();
                break;
            case 'faq':
                $schema = SeoHelper::generateDefaultFaqSchema();
                break;
            default:
                $schema = SeoHelper::generatePersonSchema();
        }
        
        return response($schema, 200)
            ->header('Content-Type', 'application/json');
    }
}
