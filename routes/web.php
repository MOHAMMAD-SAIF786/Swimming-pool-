<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\SeoController;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/', [HomeController::class, 'index']);
Route::get('/about-us', [HomeController::class, 'about'])
->name('about');

Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact');

Route::post('/contact-us', [HomeController::class, 'storeInquiry'])->name('contact.store');

Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms.conditions');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy.policy');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');

Route::get('/blog-details/{slug}', [BlogController::class, 'show'])->name('blogs.show');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/category/{title}', [ProductController::class, 'categoryProducts'])->name('products.category');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/services', [App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [App\Http\Controllers\ServiceController::class, 'show'])->name('services.show');

Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AdminAuthController::class, 'register'])->name('register.submit');
});

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// Admin panel routes
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // General Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    // Banner Management 
    Route::get('/banners', [BannerController::class, 'index'])->name('admin.banners');
    Route::post('/banners', [BannerController::class, 'store'])->name('admin.banners.store');
    Route::delete('/banners/{id}', [BannerController::class, 'destroy'])->name('admin.banners.destroy');

    // About & Work process Management 
    Route::get('/about', [AboutController::class, 'index'])->name('admin.about');
    Route::post('/about', [AboutController::class, 'update'])->name('admin.about.update');
    Route::post('/about/process', [AboutController::class, 'storeProcess'])->name('admin.process.store');
    Route::delete('/about/process/{id}', [AboutController::class, 'destroyProcess'])->name('admin.process.destroy');

    // Testimonials / feedback Managent 
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('admin.testimonials.index');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::delete('/testimonials/{id}', [TestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');
    
    // contact management 
    Route::get('/contact', [ContactController::class, 'index'])->name('admin.contact');
    Route::post('/contact', [ContactController::class, 'update'])->name('admin.contact.update');

    // Contact Leads / Inquiries Routes
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('admin.inquiries.index');
    Route::get('/inquiries/{id}', [InquiryController::class, 'show'])->name('admin.inquiries.show');
    Route::delete('/inquiries/{id}', [InquiryController::class, 'destroy'])->name('admin.inquiries.destroy');

    Route::resource('blogs', AdminBlogController::class, ['names' => 'admin.blogs']);

    Route::get('videos', [AdminVideoController::class, 'index'])->name('admin.videos.index');
    Route::post('videos', [AdminVideoController::class, 'store'])->name('admin.videos.store');
    Route::delete('videos/{video}', [AdminVideoController::class, 'destroy'])->name('admin.videos.destroy');

    Route::get('gallery', [AdminGalleryController::class, 'index'])->name('admin.gallery.index');
    Route::post('gallery', [AdminGalleryController::class, 'store'])->name('admin.gallery.store');
    Route::delete('gallery/{gallery}', [AdminGalleryController::class, 'destroy'])->name('admin.gallery.destroy');
     
    Route::resource('services', App\Http\Controllers\Admin\ServiceController::class, ['names' => 'admin.services']);

    // Products Management (Admin)
    Route::get('/products/category/{category}/edit', [AdminProductController::class, 'editCategory'])
    ->name('admin.products.category.edit');

    Route::put('/products/category/{category}', [AdminProductController::class, 'updateCategory'])
    ->name('admin.products.category.update');

    Route::resource('products', AdminProductController::class, ['names' => 'admin.products']);

    Route::get('/why-work-with-us', [\App\Http\Controllers\Admin\WhyWorkWithUsController::class, 'edit'])
    ->name('admin.why-work-with-us.edit');
    
    Route::put('/why-work-with-us', [\App\Http\Controllers\Admin\WhyWorkWithUsController::class, 'update'])
    ->name('admin.why-work-with-us.update');

    
});
