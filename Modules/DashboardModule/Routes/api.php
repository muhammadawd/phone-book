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
Route::group(['prefix' => 'statistics'],function (){
    Route::get('/test',function (){
        $stat = new \Modules\DashboardModule\Services\Statistics\StatisticsService();
        return $stat->statistics(['branch_id' => 1]);
    });

});
