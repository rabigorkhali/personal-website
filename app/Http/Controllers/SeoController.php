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
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate robots.txt
     */
    public function robots()
    {
        $seoConfig = config('seo');
        
        $robots = "User-agent: *\n";
        $robots .= "Allow: /\n\n";
        $robots .= "# Sitemaps\n";
        $robots .= "Sitemap: {$seoConfig['site']['url']}/sitemap.xml\n\n";
        $robots .= "# Crawl-delay for respectful crawling\n";
        $robots .= "Crawl-delay: 1\n\n";
        $robots .= "# Disallow admin areas\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /admin\n";
        $robots .= "Disallow: /login\n";
        $robots .= "Disallow: /password/\n";
        $robots .= "Disallow: /storage/\n";
        $robots .= "Disallow: /vendor/\n";
        $robots .= "Disallow: /bootstrap/cache/\n";
        $robots .= "Disallow: /config/\n";
        $robots .= "Disallow: /database/\n";
        $robots .= "Disallow: /resources/\n";
        $robots .= "Disallow: /tests/\n";
        $robots .= "Disallow: /.env\n";
        $robots .= "Disallow: /.git/\n";
        $robots .= "Disallow: /node_modules/\n";
        $robots .= "Disallow: /public/storage/\n";
        $robots .= "Disallow: /public/uploads/\n\n";
        $robots .= "# Allow important files\n";
        $robots .= "Allow: /public/assets/\n";
        $robots .= "Allow: /public/theme/\n";
        $robots .= "Allow: /public/frontend/\n\n";
        $robots .= "# Host declaration\n";
        $robots .= "Host: {$seoConfig['site']['url']}\n";
        
        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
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
