<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Spatie\Sitemap\Sitemap;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('backend.system.dashboard');
    }

    public function generateSitemap()
    {
        try {
            $baseUrl = \App\Helper\SeoHelper::sitemapBaseUrl();
            $today = now();
            $publicDir = public_path();

            $addUrl = function (Sitemap $sitemap, string $url, $lastmod, float $priority, string $changefreq) {
                $date = $lastmod instanceof \DateTimeInterface
                    ? $lastmod
                    : (($lastmod && strtotime((string) $lastmod)) ? new \DateTime((string) $lastmod) : now());

                $sitemap->add(
                    \Spatie\Sitemap\Tags\Url::create($url)
                        ->setLastModificationDate($date)
                        ->setChangeFrequency($changefreq)
                        ->setPriority($priority)
                );
            };

            $writeSitemap = function (Sitemap $sitemap, string $filename) use ($publicDir) {
                $xml = $sitemap->render();
                // Also keep a copy in project root for backward compatibility
                File::put(base_path($filename), $xml);
                File::put($publicDir.DIRECTORY_SEPARATOR.$filename, $xml);
            };

            /* SITE MAP FOR SEO FRONTEND TOOLS */
            $toolsSitemap = Sitemap::create();
            foreach (\App\Helper\SeoHelper::frontendSeoUrls() as $item) {
                $addUrl(
                    $toolsSitemap,
                    $baseUrl.($item['path'] === '/' ? '' : $item['path']),
                    $today,
                    (float) $item['priority'],
                    $item['changefreq']
                );
            }
            $writeSitemap($toolsSitemap, 'sitemap_tools.xml');
            /* SITE MAP FOR SEO FRONTEND TOOLS */

            /* SITE MAP FOR POST */
            $sitemap = Sitemap::create();
            $addUrl($sitemap, $baseUrl, $today, 1.0, 'daily');
            $posts = Post::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($posts as $post) {
                $addUrl($sitemap, $baseUrl.'/blogs/'.$post->slug, $post->updated_at, 0.9, 'daily');
            }
            $writeSitemap($sitemap, 'sitemap_post.xml');
            /* SITE MAP FOR POST */

            /* SITE MAP FOR PAGE */
            $sitemap = Sitemap::create();
            $addUrl($sitemap, $baseUrl, $today, 1.0, 'daily');
            $pages = Page::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($pages as $page) {
                $addUrl($sitemap, $baseUrl.'/'.$page->slug, $page->updated_at, 0.9, 'monthly');
            }
            $writeSitemap($sitemap, 'sitemap_page.xml');
            /* SITE MAP FOR PAGE */

            /* SITE MAP FOR COURSE */
            $sitemap = Sitemap::create();
            $addUrl($sitemap, $baseUrl, $today, 1.0, 'daily');
            if (class_exists(Course::class) && \Illuminate\Support\Facades\Schema::hasTable('courses')) {
                $courses = Course::where('status', 1)->orderBy('created_at', 'desc')->get();
                foreach ($courses as $course) {
                    $addUrl($sitemap, $baseUrl.'/course/'.$course->slug, $course->updated_at, 0.9, 'monthly');
                }
            }
            $writeSitemap($sitemap, 'sitemap_course.xml');
            /* SITE MAP FOR COURSE */

            /* SITE MAP FOR SERVICE */
            $sitemap = Sitemap::create();
            $addUrl($sitemap, $baseUrl, $today, 1.0, 'daily');
            if (class_exists(Service::class) && \Illuminate\Support\Facades\Schema::hasTable('services')) {
                $services = Service::where('status', 1)->orderBy('created_at', 'desc')->get();
                foreach ($services as $service) {
                    $addUrl($sitemap, $baseUrl.'/service/'.$service->slug, $service->updated_at, 0.9, 'monthly');
                }
            }
            $writeSitemap($sitemap, 'sitemap_service.xml');
            /* SITE MAP FOR SERVICE */

            /* MAIN SITEMAP: all SEO frontend URLs + CMS content */
            $main = Sitemap::create();
            foreach (\App\Helper\SeoHelper::frontendSeoUrls() as $item) {
                $addUrl(
                    $main,
                    $baseUrl.($item['path'] === '/' ? '' : $item['path']),
                    $today,
                    (float) $item['priority'],
                    $item['changefreq']
                );
            }
            foreach ($posts as $post) {
                $addUrl($main, $baseUrl.'/blogs/'.$post->slug, $post->updated_at, 0.9, 'daily');
            }
            foreach ($pages as $page) {
                $addUrl($main, $baseUrl.'/'.$page->slug, $page->updated_at, 0.9, 'monthly');
            }
            if (isset($courses)) {
                foreach ($courses as $course) {
                    $addUrl($main, $baseUrl.'/course/'.$course->slug, $course->updated_at, 0.9, 'monthly');
                }
            }
            if (isset($services)) {
                foreach ($services as $service) {
                    $addUrl($main, $baseUrl.'/service/'.$service->slug, $service->updated_at, 0.9, 'monthly');
                }
            }
            $writeSitemap($main, 'sitemap.xml');

            /* SITEMAP INDEX (optional companion file) */
            $index = \Spatie\Sitemap\SitemapIndex::create()
                ->add($baseUrl.'/sitemap_tools.xml')
                ->add($baseUrl.'/sitemap_page.xml')
                ->add($baseUrl.'/sitemap_post.xml')
                ->add($baseUrl.'/sitemap_course.xml')
                ->add($baseUrl.'/sitemap_service.xml');
            $indexXml = $index->render();
            File::put(base_path('sitemap_index.xml'), $indexXml);
            File::put(public_path('sitemap_index.xml'), $indexXml);

            $toolCount = count(\App\Helper\SeoHelper::frontendSeoUrls());

            return redirect()->back()->with(
                'success',
                "Sitemap generated successfully! Included {$toolCount} SEO frontend tool URLs (file converter, AI detector, website analyzer, calculator hub, fun viral tools, games) plus pages/posts."
            );
        } catch (\Throwable $throwable) {
            return redirect()->back()->with('error', $throwable->getMessage());
        }
    }
    /**
     * Download database backup
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function backupDatabase()
    {
        // Get database configuration
        $database = Config::get('database.connections.mysql.database');
        $username = Config::get('database.connections.mysql.username');
        $password = Config::get('database.connections.mysql.password');

        // Generate filename with timestamp
        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';

        // Return the response with the backup file
        return response()->streamDownload(function () use ($database, $username, $password) {
            $command = sprintf(
                'mysqldump -u %s -p%s %s',
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database)
            );

            passthru($command);
        }, $filename);
    }

    /**
     * Download project backup
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function backupProject()
    {
        try {
            // Set unlimited execution time for this operation
            set_time_limit(0);
            ini_set('memory_limit', '512M');

            // Create a timestamp for the file name
            $timestamp = date('Y-m-d-H-i-s');
            $fileName = 'public-backup-' . $timestamp . '.tar';

            // Use PHP's temp directory
            $tempFile = tempnam(sys_get_temp_dir(), 'backup');

            // Create TAR file using native PHP functions
            $phar = new \PharData($tempFile . '.tar');

            // Get the public directory path
            $publicPath = public_path();

            // Create a RecursiveDirectoryIterator with SKIP_DOTS flag
            $directory = new RecursiveDirectoryIterator(
                $publicPath,
                RecursiveDirectoryIterator::SKIP_DOTS | RecursiveDirectoryIterator::FOLLOW_SYMLINKS
            );

            // Create a RecursiveIteratorIterator with SELF_FIRST
            $iterator = new RecursiveIteratorIterator(
                $directory,
                RecursiveIteratorIterator::SELF_FIRST
            );

            // Add files to the archive manually, skipping symlinks to outside public directory
            foreach ($iterator as $file) {
                if ($file->isFile()) {  // Only process files, not directories
                    $filePath = $file->getRealPath();
                    if (strpos($filePath, $publicPath) === 0) {  // Only include files within public directory
                        $localName = substr($filePath, strlen($publicPath) + 1);
                        if ($localName !== false && !empty($localName)) {
                            $phar->addFile($filePath, $localName);
                        }
                    }
                }
            }

            // Return the file for download
            return response()->download($tempFile . '.tar', $fileName)
                ->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            \Log::error("Backup failed: " . $e->getMessage());
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }
}
