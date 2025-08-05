<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingPageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [LandingPageController::class, 'landing_page_index'])->name('landing-page');
Route::get('/landing-page/favoritos', [LandingPageController::class, 'landing_page_favoritos'])->name('landing-page.favoritos');
Route::get('/landing-page/avaliacoes', [LandingPageController::class, 'landing_page_avaliacoes'])->name('landing-page.avaliacoes');
Route::get('/landing-page/planos', [LandingPageController::class, 'landing_page_planos'])->name('landing-page.planos');
Route::get('/landing-page/aprenda', [LandingPageController::class, 'landing_page_aprenda'])->name('landing-page.aprenda');
Route::get('/landing-page/video-ecommerce', [LandingPageController::class, 'landing_page_video_ecommerce'])->name('landing-page.video-ecommerce');
Route::get('/landing-page/izy-lead', [LandingPageController::class, 'landing_page_izy_lead'])->name('landing-page.izy-lead');
Route::get('/landing-page/buscas-inteligentes', [LandingPageController::class, 'landing_page_buscas_inteligentes'])->name('landing-page.buscas-inteligentes');
Route::get('/landing-page/vitrine-recomendacoes', [LandingPageController::class, 'landing_page_vitrine_recomendacoes'])->name('landing-page.vitrine-recomendacoes');
Route::get('/landing-page/crm', [LandingPageController::class, 'landing_page_crm'])->name('landing-page.crm');
Route::get('/landing-page/cadastro-inteligente', [LandingPageController::class, 'landing_page_cadastro_inteligente'])->name('landing-page.cadastro-inteligente');
Route::get('/landing-page/trocas-devolucoes', [LandingPageController::class, 'landing_page_trocas_devolucoes'])->name('landing-page.trocas-devolucoes');
Route::get('/landing-page/live-shop', [LandingPageController::class, 'landing_page_live_shop'])->name('landing-page.live-shop');
Route::get('/landing-page/promocoes-marketing', [LandingPageController::class, 'landing_page_promocoes_marketing'])->name('landing-page.promocoes-marketing');
Route::get('/landing-page/afiliados', [LandingPageController::class, 'landing_page_afiliados'])->name('landing-page.afiliados');
Route::get('/landing-page/print-demand', [LandingPageController::class, 'landing_page_print_demand'])->name('landing-page.print-demand');
Route::get('/landing-page/dropshipping', [LandingPageController::class, 'landing_page_dropshipping'])->name('landing-page.dropshipping');
Route::get('/landing-page/atacado-b2b', [LandingPageController::class, 'landing_page_atacado_b2b'])->name('landing-page.atacado-b2b');
Route::get('/landing-page/trade', [LandingPageController::class, 'landing_page_trade'])->name('landing-page.trade');
Route::get('/landing-page/pdv', [LandingPageController::class, 'landing_page_pdv'])->name('landing-page.pdv');
Route::get('/landing-page/marketplaces', [LandingPageController::class, 'landing_page_marketplaces'])->name('landing-page.marketplaces');
Route::get('/landing-page/analise-performance', [LandingPageController::class, 'landing_page_analise_performance'])->name('landing-page.analise-performance');
Route::get('/landing-page/multi-contas', [LandingPageController::class, 'landing_page_multi_contas'])->name('landing-page.multi-contas');

Route::get('/aprenda/{categoria}', [LandingPageController::class, 'aprenda_categoria'])->name('aprenda.categoria');
Route::get('/aprenda/{categoria}/{slug}', [LandingPageController::class, 'aprenda_artigo'])->name('aprenda.artigo');

Route::get('/teste', function () {
    return 'Rota teste funcionando!';
})->name('teste');

