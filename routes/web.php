<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneticAlgorithmController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CourseHubController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VideoAudioController;


Route::get('/supplier/{slug}', [SupplierController::class, 'show'])->name('supplier.show');
Route::get('/store/video-audio', [VideoAudioController::class, 'index'])->name('store.video-audio');

// --- Routes principales ---
Route::get('/ai-shopify-store', [GeneticAlgorithmController::class, 'show'])->name('ai-shopify-store');
Route::post('/ga/optimize', [GeneticAlgorithmController::class, 'optimize'])->name('ga.optimize');
Route::get('/', [ProductController::class, 'showWelcomePage'])->name('home');

// --- Route pour le catalogue de produits ---
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// --- Routes statiques ---
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// --- Autres pages statiques ---
Route::get('/why-us', function () {
    return view('pages.why-us');
})->name('why-us');

Route::get('/documentation', [\App\Http\Controllers\DocumentationController::class, 'index'])->name('documentation.index');
Route::get('/help-center', [\App\Http\Controllers\PageController::class, 'showHelpCenter'])->name('help-center.index');
Route::get('/blog', [\App\Http\Controllers\PageController::class, 'showBlog'])->name('blog.index');

// --- Produit unique ---
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// --- Article de blog unique ---
Route::get('/blog/{slug}', [\App\Http\Controllers\PageController::class, 'showPost'])->name('blog.show');

Route::get('/integrations', function () {
    return view('pages.integrations');
})->name('integrations');

Route::get('/suppliers', function () {
    return view('pages.suppliers');
})->name('suppliers');

Route::get('/resources', function () {
    return view('pages.resources');
})->name('resources');

Route::get('/pricing', function () {
    return view('pages.pricing');
})->name('pricing');

Route::get('/store/templates-tools', [ProductController::class, 'templatesTools'])->name('store.templates-tools');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');
Route::get('/checkout/success', [ProductController::class, 'success'])->name('checkout.success');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// --- Learning Course Hub (catégories de formations) ---
Route::get('/courses/{slug}', [CourseHubController::class, 'show'])->name('course.hub');

// --- ROUTES APPRENTISSAGE (PLAYER) ---
Route::get('/course/{slug}', [CourseController::class, 'show'])->name('course.show');
Route::get('/courses/{slug}/learn', [CourseController::class, 'learn'])->name('course.learn');
Route::get('/courses/{slug}/video/{lesson_id}', [CourseController::class, 'video'])->name('course.video');

// --- ROUTE CHATBOT DÉDIÉ ---
Route::get('/chatbot', [CourseController::class, 'chatbot'])->name('chatbot.dedicated');
