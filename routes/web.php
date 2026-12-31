<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LandingPopupController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\VirtualOfficePackageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/virtual-office-bsd', [HomeController::class, 'virtualOfficeBsd'])->name('virtual-office.bsd');
Route::get('/rooms', [HomeController::class, 'roomsCatalog'])->name('rooms.catalog');
Route::get('/rooms/{slug}', [HomeController::class, 'roomDetail'])->name('rooms.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/inquiry', [HomeController::class, 'storeInquiry'])->name('inquiry.store');

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, \App\Http\Middleware\SetLocale::SUPPORTED_LOCALES, true)) {
        session(['locale' => $locale]);

        return redirect()->back(fallback: route('home'))
            ->withCookie(cookie()->forever('locale', $locale));
    }

    return redirect()->back(fallback: route('home'));
})->name('lang.switch');

Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Authenticated Admin Panel Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

        // Rooms CRUD
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::get('/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

        // Virtual Office CRUD
        Route::resource('virtual-offices', VirtualOfficePackageController::class)->names('virtual-offices');

        // Hero Carousel Slides CRUD
        Route::resource('hero-slides', HeroSlideController::class)->names('hero-slides');

        // Landing Page Popup
        Route::get('/popup', [LandingPopupController::class, 'edit'])->name('popup.edit');
        Route::put('/popup', [LandingPopupController::class, 'update'])->name('popup.update');

        // Blog Articles CRUD
        Route::resource('articles', ArticleController::class)->names('articles');

        // Per-Page SEO Manager
        Route::get('seo', [PageSeoController::class, 'index'])->name('seo.index');
        Route::get('seo/{pageSeo}/edit', [PageSeoController::class, 'edit'])->name('seo.edit');
        Route::put('seo/{pageSeo}', [PageSeoController::class, 'update'])->name('seo.update');

        // Dropzone & Media Endpoints
        Route::post('/rooms/upload-temp-media', [RoomController::class, 'uploadTempMedia'])->name('rooms.upload_temp_media');
        Route::post('/rooms/{room}/media', [RoomController::class, 'uploadRoomMedia'])->name('rooms.upload_media');
        Route::delete('/media/{media}', [RoomController::class, 'deleteMedia'])->name('media.destroy');
        Route::post('/media/{media}/primary', [RoomController::class, 'setPrimaryMedia'])->name('media.primary');

        // Inquiries Management
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.update_status');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    });
});
