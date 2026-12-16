<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\Admin\EditorImageController;
use App\Http\Controllers\Admin\EditorImageUploadController;
use App\Http\Controllers\Admin\EditorUploadController;
use App\Http\Controllers\QuoteDataController;
use App\Http\Controllers\HubController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AreaHubController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\LegalController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap', [SitemapController::class, 'page'])->name('sitemap.page');
Route::get('/api/homepage/companies/{sort}', [HomeController::class, 'getCompaniesBySort'])->name('api.homepage.companies');
Route::get('/api/companies/{sort}', [CompaniesController::class, 'getCompaniesBySort'])->name('api.companies');
Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');

// 旧: 数字だけのslugだった会社ページへの301リダイレクト（legacy_slugで引き当てる）
Route::get('/companies/{legacyId}/reviews', function (string $legacyId) {
    $company = \App\Models\Company::where('legacy_slug', $legacyId)->first();
    abort_unless($company, 404);
    return redirect('/companies/' . $company->slug . '/reviews', 301);
})->where('legacyId', '[0-9]+')->name('companies.legacy-reviews-redirect');

Route::get('/companies/{legacyId}', function (string $legacyId) {
    $company = \App\Models\Company::where('legacy_slug', $legacyId)->first();
    abort_unless($company, 404);
    return redirect('/companies/' . $company->slug, 301);
})->where('legacyId', '[0-9]+')->name('companies.legacy-redirect');

Route::get('/companies/{company:slug}', [CompanyController::class, 'show'])->name('companies.show');
Route::get('/companies/{company:slug}/reviews', [CompanyController::class, 'reviews'])->name('companies.reviews');

// Hub pages (SEO landing pages, category/condition axis)
Route::get('/hub/{slug}', [HubController::class, 'category'])->name('hub.category');

// Area pages (SEO landing pages, prefecture axis)
Route::get('/area/{slug}', [AreaController::class, 'show'])->name('area.show');

// Area x Hub combination pages (SEO landing pages, prefecture x method axis)
Route::get('/area/{areaSlug}/{hubSlug}', [AreaHubController::class, 'show'])->name('area.hub.show');
Route::post('/compare/add/{company}', [CompareController::class, 'add'])->name('compare.add');
Route::delete('/compare/remove/{company}', [CompareController::class, 'remove'])->name('compare.remove');
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::get('/quote', [QuoteController::class, 'create'])->middleware('form.guard:quote')->name('quote.create');
Route::post('/quote', [QuoteController::class, 'store'])->middleware(['form.guard:quote', 'throttle:5,10'])->name('quote.store');
Route::view('/simulator/wall-inspection', 'simulator.wall-inspection')->name('simulator.wall-inspection');
Route::view('/simulator/window-cleaning', 'simulator.window-cleaning')->name('simulator.window-cleaning');
Route::get('/quote/complete', [QuoteController::class, 'complete'])->name('quote.complete');

// Quote Data routes
// データが0件のため検索結果に出さない(データが集まったら外す)
Route::middleware(\App\Http\Middleware\NoIndex::class)->group(function () {
    Route::get('/quote-data', [QuoteDataController::class, 'index'])->name('quote-data.index');
    Route::get('/quote-data/create', [QuoteDataController::class, 'create'])->name('quote-data.create');
    Route::post('/quote-data', [QuoteDataController::class, 'store'])->name('quote-data.store');
    Route::get('/quote-data/complete', [QuoteDataController::class, 'complete'])->name('quote-data.complete');
});

// Contact routes
Route::get('/contact', [ContactController::class, 'create'])->middleware('form.guard:contact')->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->middleware(['form.guard:contact', 'throttle:5,10'])->name('contact.store');
Route::get('/contact/complete', [ContactController::class, 'complete'])->name('contact.complete');

// Partner (提携相談) routes
Route::get('/partner', [\App\Http\Controllers\PartnerController::class, 'create'])->name('partner.create');
Route::post('/partner', [\App\Http\Controllers\PartnerController::class, 'store'])->middleware('throttle:5,1')->name('partner.store');
Route::get('/partner/complete', [\App\Http\Controllers\PartnerController::class, 'complete'])->name('partner.complete');

// News routes
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
// 旧スラッグ"10"（自動生成バグで数字のみになっていた）からのリダイレクト
Route::redirect('/news/10', '/news/fukuoka-window-cleaning', 301);
// 都道府県別窓ガラス清掃記事とハブページのカニバリ解消のため、記事内容をハブページへ統合し記事は非公開化。旧URLはハブページへ301リダイレクト
Route::redirect('/news/chiba-window-cleaning', '/area/chiba/window-cleaning', 301);
Route::redirect('/news/kanagawa-window-cleaning', '/area/kanagawa/window-cleaning', 301);
Route::redirect('/news/saitama-window-cleaning', '/area/saitama/window-cleaning', 301);
Route::redirect('/news/ibaraki-window-cleaning', '/area/ibaraki/window-cleaning', 301);
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');

// Review routes
Route::get('/reviews', [ReviewController::class, 'selectCompany'])->name('reviews.index');
Route::get('/reviews/select-company', [ReviewController::class, 'selectCompany'])->name('reviews.select-company');

// 旧: 数字だけのlegacy_slugを使っていた口コミ投稿URLへの301リダイレクト(companies側と同じパターン)。
// GSCの「見つかりませんでした(404)」で60件検出されたため対応(2026-10-08)
Route::get('/reviews/create/{legacyId}', function (string $legacyId) {
    $company = \App\Models\Company::where('legacy_slug', $legacyId)->first();
    abort_unless($company, 404);
    return redirect('/reviews/create/' . $company->slug, 301);
})->where('legacyId', '[0-9]+')->name('reviews.create.legacy-redirect');

Route::get('/reviews/create/{company:slug}', [ReviewController::class, 'create'])->name('reviews.create');
Route::post('/reviews/{company:slug}', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/reviews/complete/{company:slug}', [ReviewController::class, 'complete'])->name('reviews.complete');

// Legal / static info routes
Route::view('/about', 'legal.about')->name('legal.about');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/disclaimer', [LegalController::class, 'disclaimer'])->name('legal.disclaimer');

// Guide routes
Route::get('/guide/window-cleaning-price', [GuideController::class, 'windowCleaningPrice'])->name('guide.window-cleaning-price');
Route::get('/guide/window-cleaning-contractor-selection', [GuideController::class, 'windowCleaningContractorSelection'])->name('guide.window-cleaning-contractor-selection');
Route::get('/guide/exterior-wall-painting-pricing', [GuideController::class, 'exteriorWallPaintingPricing'])->name('guide.exterior-wall-painting-pricing');
Route::get('/guide/exterior-wall-painting-contractor-selection', [GuideController::class, 'exteriorWallPaintingContractorSelection'])->name('guide.exterior-wall-painting-contractor-selection');
Route::get('/guide/wall-repair-price', [GuideController::class, 'wallRepairPrice'])->name('guide.wall-repair-price');
Route::get('/guide/exterior-cleaning-price', [GuideController::class, 'exteriorCleaningPrice'])->name('guide.exterior-cleaning-price');
Route::get('/guide/exterior-inspection-price', [GuideController::class, 'exteriorInspectionPrice'])->name('guide.exterior-inspection-price');
Route::get('/guide/signboard-price', [GuideController::class, 'signboardPrice'])->name('guide.signboard-price');
Route::get('/guide/bird-control-price', [GuideController::class, 'birdControlPrice'])->name('guide.bird-control-price');

// Admin Editor Image Upload Routes (Filament管理者のみ)
Route::middleware(['web', 'auth'])->prefix('admin')->group(function () {
    Route::get('/articles/preview/{token}', [\App\Http\Controllers\Admin\ArticlePreviewController::class, 'show'])->name('admin.articles.preview');
    Route::post('/upload-image', [\App\Http\Controllers\Admin\EditorImageController::class, 'upload'])->name('admin.upload-image');
    Route::post('/editor/upload-image', [\App\Http\Controllers\Admin\EditorUploadController::class, 'uploadImage'])->name('admin.editor.upload-image');
    Route::delete('/editor/delete-image', [\App\Http\Controllers\Admin\EditorImageUploadController::class, 'delete'])->name('admin.editor.delete-image');
    
    // テスト用エンドポイント
    Route::get('/test-upload', function() {
        return response()->json(['message' => 'Test endpoint working', 'timestamp' => now()]);
    });
    Route::post('/test-upload', [\App\Http\Controllers\TestUploadController::class, 'test'])->name('admin.test-upload');
});
