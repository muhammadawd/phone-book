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


Route::group(['prefix' => 'v1','namespace' => 'Api'],function (){

    Route::group(['prefix' => 'branches'],function (){
        Route::get('/','BranchApiController@index')->name('getAllBranchesApi');
        Route::get('/{id}','BranchApiController@find');
        Route::post('/create','BranchApiController@create');
        Route::post('/update','BranchApiController@update');
        Route::post('/delete','BranchApiController@delete');
    });

    Route::group(['prefix' => 'admin'],function (){
        Route::get('/','AdminApiController@index')->name('getAllAdminsApi');
        Route::get('/{id}','AdminApiController@find');
        Route::post('/create','AdminApiController@create');
        Route::post('/update','AdminApiController@update');
        Route::post('/delete','AdminApiController@delete');
    });

    Route::group(['prefix' => 'role'],function (){
        Route::get('/','RoleApiController@index');
        Route::get('/permissions','RoleApiController@permissions');
        Route::get('/{id}','RoleApiController@find');
        Route::post('/create','RoleApiController@create');
        Route::post('/update','RoleApiController@update');
        Route::post('/delete','RoleApiController@delete');
    });

});
