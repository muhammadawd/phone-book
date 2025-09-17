<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/language/{locale}', 'DashboardModuleController@swapLanguage')->name('swapLanguage');
Route::group([
    'prefix' => 'dashboard',
    'middleware' => ['language','auth:admin']
], function () {
    Route::group([
        'prefix' => '/',
    ], function () {
        Route::get('/', 'DashboardModuleController@index')->name('getDashboardHome');
    });
    Route::group([
        'prefix' => '/contacts',
    ], function () {
        Route::get('/', 'DashboardModuleController@indexContacts')->name('indexContacts');
        Route::get('/create', 'DashboardModuleController@createContacts')->name('getCreateContacts');
        Route::post('/create', 'DashboardModuleController@handleCreateContact')->name('handleCreateContact');
        Route::get('/create-bulk', 'DashboardModuleController@createContactsBulk')->name('createContactsBulk');
        Route::post('/create-bulk', 'DashboardModuleController@handleCreateContactBulk')->name('handleCreateContactBulk');
        Route::get('/edit/{id}', 'DashboardModuleController@editContacts')->name('getEditContacts');
        Route::post('/edit/{id}', 'DashboardModuleController@handleEditContact')->name('handleEditContact');
        Route::post('/deleteContact', 'DashboardModuleController@deleteContact')->name('deleteContact');
        Route::get('/downloadSample', 'DashboardModuleController@downloadSample')->name('downloadSampleContact');
    });
});
