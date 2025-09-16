<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('test',function (Request $request) {

    $permissions = public_path('/imports/permission/permissions.json');

    $permissions = collect(json_decode(file_get_contents($permissions), true));
    foreach ($permissions as $permission){
        \Modules\AdminModule\Entities\Permission::updateOrCreate(['name' => $permission['name'] ?? ''],$permission);
    }
    $role = \Modules\AdminModule\Entities\Role::where('id',1)->first();

    $role->permissions()->sync(\Modules\AdminModule\Entities\Permission::all()->pluck('id')->toArray());

    return "ok";

});
Route::get('test-features',function (Request $request) {

    $features = public_path('/imports/features/features.json');

    $features = collect(json_decode(file_get_contents($features), true));
    foreach ($features as $feature){
        \Modules\AdminModule\Entities\PlanFeatures::updateOrCreate(['name' => $feature['name'] ?? ''],$feature);
    }

    return "ok";

});

Route::get('/test-mail', function (Request $request) {
    Mail::send([], [], function ($message) {
        $message->to('devmohamedawd@gmail.com')
            ->subject('Test Mail from Laravel via Office 365')
            ->html('This is a plain text test email sent using Office 365 SMTP.', 'text/plain');
    });
    return "SEND";
});
