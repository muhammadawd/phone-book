<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => '','namespace' => 'Api'],function (){

    Route::group(['prefix' => 'common'],function (){

        Route::get('/governorates','CommonApiController@getAllGovernorates');
        Route::get('/cities','CommonApiController@getAllCities')->name('getAllCities');
        Route::get('/logger','CommonApiController@logger');
        Route::post('/updateFile','CommonApiController@updateFile');


    });

});
