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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return redirect()->route('visits.index');
});

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\PurposeController;
use App\Http\Controllers\VisitorCardController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\BlacklistController;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\DeviceGateController;
use App\Http\Controllers\DeviceGroupController;

Route::resource('admin/companies', CompanyController::class);
Route::resource('admin/departments', DepartmentController::class);
Route::resource('admin/branches', BranchController::class);
Route::get('admin/user_profiles/export', [UserProfileController::class, 'exportExcel'])->name('user_profiles.export');
Route::post('admin/user_profiles/import', [UserProfileController::class, 'importExcel'])->name('user_profiles.import');
Route::resource('admin/user_profiles', UserProfileController::class);
Route::post('admin/user_profiles/sync', [UserProfileController::class, 'syncToDevice'])->name('user_profiles.sync');
Route::get('admin/user_profiles/{user_profile}/photo', [UserProfileController::class, 'showPhoto'])->name('user_profiles.photo');
Route::resource('admin/purposes', PurposeController::class);
Route::resource('admin/visitor_cards', VisitorCardController::class);
Route::resource('admin/blacklists', BlacklistController::class);
Route::resource('admin/apis', ApiController::class);
Route::resource('admin/device_gates', DeviceGateController::class);
Route::post('admin/device_gates/{device_gate}/open', [DeviceGateController::class, 'openGate'])->name('device_gates.open');
Route::post('admin/device_gates/{device_gate}/reboot', [DeviceGateController::class, 'rebootGate'])->name('device_gates.reboot');
Route::resource('admin/device_groups', DeviceGroupController::class);

Route::get('admin/visitors/search', [VisitController::class, 'searchVisitor'])->name('visitors.search');
Route::get('admin/visitors/faces', [VisitController::class, 'faces'])->name('visitors.faces');
Route::patch('admin/visits/{visit}/checkout', [VisitController::class, 'checkout'])->name('visits.checkout');
Route::get('admin/visits/history', [VisitController::class, 'history'])->name('visits.history');
Route::resource('admin/visits', VisitController::class)->except(['edit', 'update', 'destroy']);
