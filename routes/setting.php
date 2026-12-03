<?php

use App\Http\Controllers\Backend\Setting\SettingController;
use Illuminate\Support\Facades\Route ;


Route::middleware(['auth'])->group(function () {

Route::get('/admin/user-agent', [SettingController::class, 'userAgent'])->name('admin.user.agent')->middleware('auth')->middleware('permission:user-agent');
Route::post('/admin/user-agent-add', [SettingController::class, 'userAgentAdd'])->name('admin.user.agent.add')->middleware('auth')->middleware('permission:user-agent-add');
Route::post('/admin/employee-login-security', [SettingController::class, 'updateEmployeeLoginSecurity'])->name('admin.employee.login.security.update')->middleware('permission:user-agent-add');
Route::post('/admin/employee-login-security/allowed-ip', [SettingController::class, 'addEmployeeAllowedIp'])->name('admin.employee.login.security.ip.add')->middleware('permission:user-agent-add');
Route::delete('/admin/employee-login-security/allowed-ip/{id}', [SettingController::class, 'deleteEmployeeAllowedIp'])->name('admin.employee.login.security.ip.delete')->middleware('permission:user-agent-add');



// Social Media
Route::get('/admin/social-medias', [SettingController::class, 'socialMedia'])->name('admin.social.media');
Route::post('/admin/add-social-media-account', [SettingController::class, 'socialMediaAdd'])->name('admin.add.social.media');
Route::delete('admin/social-media/{id}', [SettingController::class, 'destroy'])->name('admin.delete.social.media');

Route::get('/admin/get-social-media/{id}', [SettingController::class, 'getSocialMedia']);
Route::post('/admin/update-social-media/{id}', [SettingController::class, 'updateSocialMedia']);


Route::post('/admin/package-amount/{id}', [SettingController::class, 'updatePackageAmount'])->name('admin.package.amount.update');
Route::get('/admin/package-amount', [SettingController::class, 'packageAmount'])->name('admin.package.amount');
Route::post('/admin/package-add', [SettingController::class, 'addPackageAmount'])->name('admin.package.add');

Route::get('/admin/popup-system', [SettingController::class, 'popupSystem'])->name('admin.popup.system');
Route::post('/admin/popup-system', [SettingController::class, 'addPopupSystem'])->name('admin.popup.system.add');
Route::put('/admin/popup-system/{id}', [SettingController::class, 'updatePopupSystem'])->name('admin.popup.system.update');
Route::delete('/admin/popup-system/{id}', [SettingController::class, 'deletePopupSystem'])->name('admin.popup.system.delete');

});
