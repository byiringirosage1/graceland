<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AboutController;
use App\Controllers\DestinationController;
use App\Controllers\PackageController;
use App\Controllers\AccommodationController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\BlogController;
use App\Controllers\GalleryController;
use App\Controllers\ContactController;
use App\Controllers\FaqController;
use App\Controllers\AiController;
use App\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Controllers\Admin\DashboardController as AdminDashboard;
use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\PackageApiController;
use App\Controllers\Api\DestinationApiController;
use App\Controllers\Api\BookingApiController;
use App\Controllers\Api\SearchApiController;
use App\Controllers\Api\AiApiController;
use Core\Router;

/** @var Router $router */

// Public
$router->get('/', [HomeController::class, 'index'], 'home');
$router->get('/search', [HomeController::class, 'search'], 'search');
$router->post('/newsletter', [HomeController::class, 'newsletter'], 'newsletter');
$router->post('/theme', [HomeController::class, 'setTheme']);
$router->post('/locale', [HomeController::class, 'setLocale']);

$router->get('/about', [AboutController::class, 'index'], 'about');

$router->get('/destinations', [DestinationController::class, 'index'], 'destinations');
$router->get('/destinations/{slug}', [DestinationController::class, 'show'], 'destinations.show');

$router->get('/packages', [PackageController::class, 'index'], 'packages');
$router->get('/packages/{slug}', [PackageController::class, 'show'], 'packages.show');
$router->get('/safaris', [PackageController::class, 'safaris'], 'safaris');
$router->get('/experiences', [PackageController::class, 'experiences'], 'experiences');

$router->get('/accommodation', [AccommodationController::class, 'index'], 'accommodation');
$router->get('/accommodation/{slug}', [AccommodationController::class, 'show'], 'accommodation.show');

$router->get('/blog', [BlogController::class, 'index'], 'blog');
$router->get('/blog/{slug}', [BlogController::class, 'show'], 'blog.show');

$router->get('/gallery', [GalleryController::class, 'index'], 'gallery');

$router->get('/contact', [ContactController::class, 'index'], 'contact');
$router->post('/contact', [ContactController::class, 'store']);

$router->get('/faq', [FaqController::class, 'index'], 'faq');

$router->get('/ai-planner', [AiController::class, 'planner'], 'ai.planner');
$router->post('/ai/plan', [AiController::class, 'plan']);
$router->post('/ai/chat', [AiController::class, 'chat']);
$router->post('/ai/recommend', [AiController::class, 'recommend']);

// Auth
$router->group(['middleware' => ['guest']], function (Router $router) {
    $router->get('/login', [AuthController::class, 'showLogin'], 'login');
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'showRegister'], 'register');
    $router->post('/register', [AuthController::class, 'register']);
    $router->get('/forgot-password', [AuthController::class, 'showForgot'], 'password.forgot');
    $router->post('/forgot-password', [AuthController::class, 'forgot']);
    $router->get('/reset-password', [AuthController::class, 'showReset'], 'password.reset');
    $router->post('/reset-password', [AuthController::class, 'reset']);
});
$router->post('/logout', [AuthController::class, 'logout'], 'logout');

// Booking
$router->get('/book/{slug}', [BookingController::class, 'start'], 'booking.start');
$router->post('/booking/calculate', [BookingController::class, 'calculate']);
$router->post('/booking', [BookingController::class, 'store'], 'booking.store');
$router->get('/booking/confirmation/{number}', [BookingController::class, 'confirmation'], 'booking.confirmation');

// Customer
$router->group(['prefix' => '/dashboard', 'middleware' => ['auth']], function (Router $router) {
    $router->get('/', [CustomerDashboard::class, 'index'], 'dashboard');
    $router->get('/bookings', [CustomerDashboard::class, 'bookings'], 'dashboard.bookings');
    $router->get('/bookings/{number}', [CustomerDashboard::class, 'bookingShow'], 'dashboard.booking');
    $router->get('/profile', [CustomerDashboard::class, 'profile'], 'dashboard.profile');
    $router->post('/profile', [CustomerDashboard::class, 'updateProfile']);
    $router->get('/wishlist', [CustomerDashboard::class, 'wishlist'], 'dashboard.wishlist');
    $router->post('/wishlist', [CustomerDashboard::class, 'toggleWishlist']);
    $router->get('/invoices', [CustomerDashboard::class, 'invoices'], 'dashboard.invoices');
    $router->get('/notifications', [CustomerDashboard::class, 'notifications'], 'dashboard.notifications');
});

// Admin
$router->group(['prefix' => '/admin', 'middleware' => ['auth', 'admin']], function (Router $router) {
    $router->get('/', [AdminDashboard::class, 'index'], 'admin');
    $router->get('/bookings', [AdminDashboard::class, 'bookings'], 'admin.bookings');
    $router->post('/bookings/{id}/status', [AdminDashboard::class, 'updateBookingStatus']);
    $router->get('/packages', [AdminDashboard::class, 'packages'], 'admin.packages');
    $router->get('/destinations', [AdminDashboard::class, 'destinations'], 'admin.destinations');
    $router->get('/customers', [AdminDashboard::class, 'customers'], 'admin.customers');
    $router->get('/messages', [AdminDashboard::class, 'messages'], 'admin.messages');
    $router->get('/reviews', [AdminDashboard::class, 'reviews'], 'admin.reviews');
    $router->post('/reviews/{id}/approve', [AdminDashboard::class, 'approveReview']);
    $router->get('/settings', [AdminDashboard::class, 'settings'], 'admin.settings');
    $router->post('/settings', [AdminDashboard::class, 'saveSettings']);
});

// REST API
$router->group(['prefix' => '/api', 'middleware' => ['rate.limit']], function (Router $router) {
    $router->post('/auth/login', [AuthApiController::class, 'login']);
    $router->post('/auth/register', [AuthApiController::class, 'register']);

    $router->get('/packages', [PackageApiController::class, 'index']);
    $router->get('/packages/{slug}', [PackageApiController::class, 'show']);
    $router->get('/destinations', [DestinationApiController::class, 'index']);
    $router->get('/destinations/{slug}', [DestinationApiController::class, 'show']);
    $router->get('/search', [SearchApiController::class, 'index']);

    $router->post('/ai/chat', [AiApiController::class, 'chat']);
    $router->post('/ai/plan', [AiApiController::class, 'plan']);
    $router->post('/ai/recommend', [AiApiController::class, 'recommend']);

    $router->group(['middleware' => ['api.auth']], function (Router $router) {
        $router->get('/auth/me', [AuthApiController::class, 'me']);
        $router->get('/bookings', [BookingApiController::class, 'index']);
        $router->post('/bookings', [BookingApiController::class, 'store']);
        $router->get('/bookings/{number}', [BookingApiController::class, 'show']);
    });
});
