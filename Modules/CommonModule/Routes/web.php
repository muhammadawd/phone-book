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

Route::group([
    'prefix' => 'dashboard',
    'middleware' => ['language', 'auth:admin']
], function () {
    Route::group([
        'prefix' => '/',
    ], function () {
        Route::get('loggers/registry', 'CommonModuleController@getLoggerData')->name('getLoggerData')->middleware('can:site-logger');
        Route::get('/notifications', 'CommonModuleController@getNotificationData')->name('getNotificationData');
        Route::post('/readNotification', 'CommonModuleController@readNotification')->name('readNotification');
    });
});
