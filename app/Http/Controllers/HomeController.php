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
            /* SITE MAP FOR POST */
            $sitemap = Sitemap::create();
            $sitemap->add(URL::to('/'), date('y-m-d'), '1.0', 'daily'); //static url
//            $sitemap->add(URL::to('page'), '2012-08-26T12:30:00+02:00', '0.9', 'monthly');
            $posts = Post::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($posts as $post) {
                $sitemap->add(URL::to('/') . '/blogs/' . $post->slug, $post->updated_at, 0.9, 'daily');
            }
            $sitemapXml = $sitemap->render('xml');
            $sitemapXml = preg_replace('/^.*?(?=<\?xml version)/s', '', $sitemapXml);
            $filePath = base_path('sitemap_post.xml');
            File::put($filePath, $sitemapXml);
            /* SITE MAP FOR POST */


            /* SITE MAP FOR PAGE */
            $sitemap = Sitemap::create();
            $sitemap->add(URL::to('/'), date('y-m-d'), '1.0', 'daily'); //static url
            $posts = Page::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($posts as $post) {
                $sitemap->add(URL::to('/') . '/' . $post->slug, $post->updated_at, 0.9, 'monthly');
            }
            $sitemapXml = $sitemap->render('xml');
            $sitemapXml = preg_replace('/^.*?(?=<\?xml version)/s', '', $sitemapXml);
            $filePath = base_path('sitemap_page.xml');
            File::put($filePath, $sitemapXml);
            /* SITE MAP FOR PAGE */

            /* SITE MAP FOR COURSE */
            $sitemap = Sitemap::create();
            $sitemap->add(URL::to('/'), date('y-m-d'), '1.0', 'daily'); //static url
            $posts = Course::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($posts as $post) {
                $sitemap->add(URL::to('/') . '/course/' . $post->slug, $post->updated_at, 0.9, 'monthly');
            }
            $sitemapXml = $sitemap->render('xml');
            $sitemapXml = preg_replace('/^.*?(?=<\?xml version)/s', '', $sitemapXml);
            $filePath = base_path('sitemap_course.xml');
            File::put($filePath, $sitemapXml);
            /* SITE MAP FOR COURSE */

            /* SITE MAP FOR SERVICE */
            $sitemap = Sitemap::create();
            $sitemap->add(URL::to('/'), date('y-m-d'), '1.0', 'daily'); //static url
            $posts = Service::where('status', 1)->orderBy('created_at', 'desc')->get();
            foreach ($posts as $post) {
                $sitemap->add(URL::to('/') . '/service/' . $post->slug, $post->updated_at, 0.9, 'monthly');
            }
            $sitemapXml = $sitemap->render('xml');
            $sitemapXml = preg_replace('/^.*?(?=<\?xml version)/s', '', $sitemapXml);
            $filePath = base_path('sitemap_service.xml');
            File::put($filePath, $sitemapXml);
            /* SITE MAP FOR SERVICE */

            /* SITE MAP FOR COURSE */
            $sitemap = Sitemap::create();
            $sitemap->add(URL::to('/sitemap_page.xml'));
            $sitemap->add(URL::to('/sitemap_post.xml'));
            $sitemap->add(URL::to('/sitemap_course.xml'));
            $sitemap->add(URL::to('/sitemap_service.xml'));
            $sitemapXml = $sitemap->render('xml');
            $sitemapXml = preg_replace('/^.*?(?=<\?xml version)/s', '', $sitemapXml);
            $filePath = base_path('sitemap.xml');
            File::put($filePath, $sitemapXml);
            /* SITE MAP FOR COURSE */
            return redirect()->back()->with('success', 'Sitemap generated successfully!');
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
