<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/product-feed-en.xml', function (\Illuminate\Http\Request $request) {

    $feed = \Wearepixel\LaravelGoogleShoppingFeed\LaravelGoogleShoppingFeed::init(
        'Product Feed',
        'rever App product Feed',
        url('/')
    );

    $riyadh_products = (new \Modules\CommonModule\Services\External\ApiService())->getUserHome([
        'lat' => 24.7136,
        'lng' => 46.6753,
        'lang' => 'en'
    ])['data']['data']['products'] ?? [];
    foreach ($riyadh_products ?? [] as $product) {
        $feed->addItem([
            'id' => $product['contract_id'] . $product['product']['id'],
            'title' => $product['product']['title'],
            'brand' => 'rever Water',
            'description' => $product['product']['title'] . ' ' . $product['product']['packing'],
            'link' => route('getLandingProductDetailsPage', ['lang' => 'en', 'slug' => stringToSlug($product['product']['title']), 'pId' => $product['product_id'], 'cId' => $product['contract_id']]),
            'image_link' => $product['product']['image'],
            'g:image_link' => $product['product']['image'],
            'price' => $product['product_contract_price'] . ' SAR',
            'g:price' => $product['product_contract_price'] . ' SAR',
            'availability' => 'In stock'
        ]);
    }

    return $feed->generate();
});
Route::get('/product-feed-ar.xml', function (\Illuminate\Http\Request $request) {

    $feed = \Wearepixel\LaravelGoogleShoppingFeed\LaravelGoogleShoppingFeed::init(
        'منتجات مياه هنا',
        'منتجات مياه هنا',
        url('/')
    );

    $riyadh_products = (new \Modules\CommonModule\Services\External\ApiService())->getUserHome([
        'lat' => 24.7136,
        'lng' => 46.6753,
        'lang' => 'ar'
    ])['data']['data']['products'] ?? [];
    foreach ($riyadh_products ?? [] as $product) {
        $feed->addItem([
            'id' => $product['contract_id'] . $product['product']['id'],
            'title' => $product['product']['title'],
            'brand' => 'مياه هنا',
            'description' => $product['product']['title'] . ' ' . $product['product']['packing'],
            'link' => route('getLandingProductDetailsPage', ['lang' => 'ar', 'slug' => stringToSlug($product['product']['title']), 'pId' => $product['product_id'], 'cId' => $product['contract_id']]),
            'image_link' => $product['product']['image'],
            'g:image_link' => $product['product']['image'],
            'price' => $product['product_contract_price'] . ' SAR',
            'g:price' => $product['product_contract_price'] . ' SAR',
            'availability' => 'In stock'
        ]);
    }

    return $feed->generate();
});
