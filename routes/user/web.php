<?php


use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\FrontendController;
use App\SEO\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/signup', function () {
    return view('backend.pages.auth.signup');
})->name('signup');
Route::get('/generate-sitemap', [SitemapController::class, 'generate']);




//index/home
Route::get('/', [FrontendController::class, 'index'])->name('home');
//about
Route::get('/about', [FrontendController::class, 'about'])->name('about');
//contact
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

// Policies
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/refund-policy', [FrontendController::class, 'refundPolicy'])->name('refund-policy');
Route::get('/payment-policy', [FrontendController::class, 'paymentPolicy'])->name('payment-policy');

//courses
Route::get('/courses', [CourseController::class, 'index'])->name('courses');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('course.show');

// Checkout receives the selected course and slot IDs as query parameters.
Route::get('/course', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/course/checkout', [CheckoutController::class, 'checkout'])->name('checkout.submit');
Route::get('/success', [CheckoutController::class, 'success'])->name('success');

