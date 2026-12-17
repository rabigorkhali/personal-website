<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\System\ConfigController;
use App\Http\Controllers\System\UserController;
use App\Http\Controllers\System\RoleController;
use App\Http\Controllers\System\ProfileController;
use App\Http\Controllers\System\PageController;
use App\Http\Controllers\System\PostCategoryController;
use App\Http\Controllers\System\PostController;
use App\Http\Controllers\System\TestimonialController;
use App\Http\Controllers\System\TeamController;
use App\Http\Controllers\System\ContactUsController;
use App\Http\Controllers\System\EventController;
use App\Http\Controllers\System\MenuController;
use App\Http\Controllers\System\ResourceMonitorController;
use App\Http\Controllers\System\RedirectionController;
use App\Http\Controllers\System\ActivityController;
use App\Http\Controllers\System\PartnerController;
use App\Http\Controllers\System\FileManagerController;
use App\Http\Controllers\Public\IndexController;
use App\Http\Controllers\System\SliderController;
use App\Http\Controllers\System\NewsletterSubscriptionController;
use App\Http\Controllers\System\EmailController;
use App\Http\Controllers\System\SmsController;
use App\Http\Controllers\System\AiVideoController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\FileConverterController;

//Route::get('/', function () {
//    return view('index');
//});


Auth::routes();
Route::get('admin', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('admin', [App\Http\Controllers\Auth\LoginController::class, 'login']);

Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
/*FRONTEND ROUTE*/
// New frontend routes with theme integration
Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('frontend.contact.submit');
Route::get('/games', [FrontendController::class, 'games'])->name('frontend.games');
Route::get('/free-ai-text-detector', [FrontendController::class, 'aiTextDetector'])->name('frontend.ai-text-detector');
Route::post('/api/free-analyze-ai-text', [FrontendController::class, 'analyzeAiText'])->name('api.analyze-ai-text');
Route::post('/api/free-humanize-ai-text', [FrontendController::class, 'humanizeAiText'])->name('api.humanize-ai-text');
Route::get('/free-website-analyzer', [FrontendController::class, 'websiteAnalyzer'])->name('frontend.website-analyzer');
Route::post('/api/free-analyze-website', [FrontendController::class, 'analyzeWebsite'])->name('api.analyze-website');
Route::get('/internet-calculator-hub', [FrontendController::class, 'calculatorHub'])->name('frontend.calculator-hub');
Route::get('/fun-viral-tools', [FrontendController::class, 'funViralTools'])->name('frontend.fun-viral-tools');
Route::post('/api/fun-viral/{tool}', [FrontendController::class, 'funViralApi'])->name('api.fun-viral');
Route::get('/free-file-converter', [FileConverterController::class, 'index'])->name('frontend.file-converter');
Route::post('/api/free-file-converter', [FileConverterController::class, 'convert'])->name('api.file-converter');
Route::get('/proposal', [FrontendController::class, 'proposal'])->name('frontend.proposal');

// SEO Routes
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/schema/{type}', [SeoController::class, 'schema'])->name('seo.schema');

// Legacy frontend routes (keeping for backward compatibility)
if (\Illuminate\Support\Facades\Schema::hasTable('pages')) {
    $pages = \App\Models\Page::where('status', 1)->get();
    foreach ($pages as $page) {
        Route::get('/' . $page->slug, [IndexController::class, 'pageDirectUrl'])->name('page' . $page->slug);
    }
}
Route::get('/ai-videos', [AiVideoController::class, 'index'])->middleware('auth')->name('ai-videos.index');

/*FRONTEND ROUTE*/
Route::prefix(getSystemPrefix())->middleware(['auth', 'permission.routes', 'log'])->group(function () {
    Route::get('/ai-videos', fn () => redirect()->route('ai-videos.index'));
    Route::get('/generate-sitemap', [HomeController::class, 'generateSitemap'])->name('generateSitemap');
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');
    Route::get('/admin', [HomeController::class, 'index'])->name('home.index');
    Route::get('/login', [HomeController::class, 'index'])->name('home.index');
    Route::get('/admin', [HomeController::class, 'index'])->name('home.index');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/youtube/connect', [AiVideoController::class, 'connectYoutube'])->name('youtube.connect');
    Route::get('/youtube/callback', [AiVideoController::class, 'youtubeCallback'])->name('youtube.callback');
    Route::post('/youtube/disconnect', [AiVideoController::class, 'disconnectYoutube'])->name('youtube.disconnect');
    Route::get('/facebook/connect', [AiVideoController::class, 'connectFacebook'])->name('facebook.connect');
    Route::get('/facebook/callback', [AiVideoController::class, 'facebookCallback'])->name('facebook.callback');
    Route::post('/facebook/disconnect', [AiVideoController::class, 'disconnectFacebook'])->name('facebook.disconnect');
    Route::get('/tiktok/connect', [AiVideoController::class, 'connectTiktok'])->name('tiktok.connect');
    Route::get('/tiktok/callback', [AiVideoController::class, 'tiktokCallback'])->name('tiktok.callback');
    Route::post('/tiktok/disconnect', [AiVideoController::class, 'disconnectTiktok'])->name('tiktok.disconnect');
    Route::post('/ai-video/generate', [AiVideoController::class, 'generate'])->name('ai-video.generate');
    Route::get('/ai-video/status', [AiVideoController::class, 'status'])->name('ai-video.status');
    Route::post('/ai-video/{aiVideo}/upload', [AiVideoController::class, 'uploadExisting'])->name('ai-video.upload');
    Route::post('/ai-video/{aiVideo}/upload-facebook', [AiVideoController::class, 'uploadFacebook'])->name('ai-video.upload-facebook');
    Route::post('/ai-video/{aiVideo}/upload-tiktok', [AiVideoController::class, 'uploadTiktok'])->name('ai-video.upload-tiktok');
    Route::get('/ai-video/{aiVideo}/download', [AiVideoController::class, 'download'])->name('ai-video.download');
    Route::get('/ai-video/{aiVideo}/stream', [AiVideoController::class, 'stream'])->name('ai-video.stream');
    Route::post('/ai-video/{aiVideo}/delete-file', [AiVideoController::class, 'deleteFile'])->name('ai-video.delete-file');
    Route::post('/ai-video/bulk-delete', [AiVideoController::class, 'bulkDelete'])->name('ai-video.bulk-delete');
    Route::get('/backup-database', [HomeController::class, 'backupDatabase'])->name('backup.database');
    Route::get('/backup-project', [HomeController::class, 'backupProject'])->name('backup.project');
    Route::resource('/profile', ProfileController::class)->except(['show']);
    Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change.password');
    Route::put('/change-password', [ProfileController::class, 'changePasswordUpdate'])->name('change.password.update');
    Route::resource('/configs', ConfigController::class)->except(['show']); //configs.index, configs.create, configs.store, configs.show, configs.edit, configs.update, configs.destroy
    Route::resource('/users', UserController::class, ['except' => ['show']]);
    Route::resource('/roles', RoleController::class, ['except' => ['show']]);
    Route::resource('/pages', PageController::class, ['except' => ['show']]);
    Route::resource('/post-categories', PostCategoryController::class, ['except' => ['show']]);
    Route::resource('/posts', PostController::class, ['except' => ['show']]);
    Route::resource('/testimonials', TestimonialController::class);
    Route::resource('/teams', controller: TeamController::class);
    Route::get('/file-manager', [FileManagerController::class, 'index'])->name('file-manager.index');
    Route::resource('/contact-us', ContactUsController::class);
    Route::resource('/events', EventController::class, ['except' => ['show']]);
    Route::get('/events/delete-gallery/{id}', [EventController::class, 'deleteGallery'])->name('deleteGallery');
    Route::resource('/menus', MenuController::class, ['except' => ['show']]);
    Route::get('monitor', [ResourceMonitorController::class, 'index'])->name('monitor.index');
    Route::resource('/redirections', RedirectionController::class);
    Route::resource('/activities', ActivityController::class);
    Route::resource('/partners', PartnerController::class);
    Route::post('/ckeditor-upload', [FileManagerController::class, 'ckeditorUpload'])->name('ckeditor.upload')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
    Route::resource('/sliders', SliderController::class);
    Route::resource('/newsletter-subscriptions', NewsletterSubscriptionController::class);
    Route::resource('/emails', EmailController::class);
    Route::resource('/sms', SmsController::class);
});
