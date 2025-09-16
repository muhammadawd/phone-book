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
    'middleware' => 'language',
], function () {

    Route::group([
        'prefix' => 'auth',
    ], function () {
        Route::get('/login', 'AuthModuleController@index')->name('getLoginAdmin')->middleware('guest:admin');
        Route::post('/login', 'AuthModuleController@handleLoginAdmin')->name('handleLoginAdmin');
        Route::get('/logout', 'AuthModuleController@handleLogoutAdmin')->name('handleLogoutAdmin');
    });

//    Route::group([
//        'prefix' => 'admins',
//        'middleware' => 'auth:admin',
//    ], function () {
//        Route::get('/', 'AdminModuleController@index')->name('getAllAdmins')->middleware('can:all-admins');
//        Route::get('/create', 'AdminModuleController@create')->name('getCreateAdmin')->middleware('can:create-admin');
//        Route::post('/create', 'AdminModuleController@store')->name('handleCreateAdmin')->middleware('can:create-admin');
//        Route::get('/edit/{id}', 'AdminModuleController@edit')->name('getEditAdmin')->middleware('can:show-admin');
//        Route::post('/edit/{id}', 'AdminModuleController@update')->name('handleEditAdmin')->middleware('can:update-admin');
//        Route::post('/delete', 'AdminModuleController@delete')->name('deleteAdmin')->middleware('can:delete-admin');
//        Route::get('/profile', 'AdminModuleController@show')->name('getMyProfileAdmin');
//        Route::get('/showLoginRegistryAdmin/{id}', 'AdminModuleController@showLoginRegistryAdmin')->name('showLoginRegistryAdmin')->middleware('can:show-admin-login-registry');
//        Route::post('/handleUpdateUserData', 'AdminModuleController@handleUpdateUserData')->name('handleUpdateUserData');
//        Route::post('/handleUpdateUserPassword', 'AdminModuleController@handleUpdateUserPassword')->name('handleUpdateUserPassword');
//    });
//
//    Route::group([
//        'prefix' => 'roles',
//        'middleware' => 'auth:admin',
//    ], function () {
//        Route::get('/', 'RoleModuleController@index')->name('getAllRoles')->middleware('can:all-roles');
//        Route::get('/create', 'RoleModuleController@create')->name('getCreateRole')->middleware('can:create-role');
//        Route::post('/create', 'RoleModuleController@store')->name('handleCreateRole')->middleware('can:create-role');
//        Route::get('/edit/{id}', 'RoleModuleController@edit')->name('getEditRole')->middleware('can:show-role');
//        Route::post('/edit/{id}', 'RoleModuleController@update')->name('handleEditRole')->middleware('can:update-role');
//        Route::post('/delete}', 'RoleModuleController@delete')->name('deleteRole')->middleware('can:delete-role');
//    });
//
//    Route::group([
//        'prefix' => 'branches',
//        'middleware' => 'auth:admin',
//    ], function () {
//        Route::get('/', 'BranchModuleController@index')->name('getAllBranches')->middleware('can:all-branches');
//        Route::get('/create', 'BranchModuleController@create')->name('getCreateBranch')->middleware('can:create-branch');
//        Route::post('/create', 'BranchModuleController@store')->name('handleCreateBranch')->middleware('can:create-branch');
//        Route::get('/edit/{id}', 'BranchModuleController@edit')->name('getEditBranch')->middleware('can:show-branch');
//        Route::post('/edit/{id}', 'BranchModuleController@update')->name('handleEditBranch')->middleware('can:update-branch');
//        Route::post('/delete', 'BranchModuleController@delete')->name('deleteBranch')->middleware('can:delete-branch');
//        Route::get('/setBranch/{branch_id?}', 'BranchModuleController@setBranch')->name('setBranch');
//
//    });

});
