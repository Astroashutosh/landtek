<?php

use App\Http\Controllers\CmsBuilderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConnectController;

Route::get('/', function () {
    return view('index');
});

Route::view('connect','connect_us')->name('connect');

Route::post('/connect-submit', [ConnectController::class, 'send'])->name('connect_submit');






// new cms start




Route::prefix('/cms')->group(function () {

    // ADD (already done)
    Route::get('{page}', [CmsBuilderController::class,'index'])
        ->name('cms.builder.index');

    Route::post('save', [CmsBuilderController::class,'save'])
        ->name('cms.builder.save');

    // 🔥 LIST
    Route::get('{page}/list', [CmsBuilderController::class,'list'])
        ->name('cms.builder.list');

    // 🔥 EDIT
    Route::get('edit/{id}', [CmsBuilderController::class,'edit'])
        ->name('cms.builder.edit');

    // 🔥 UPDATE
    Route::post('update/{id}', [CmsBuilderController::class,'update'])
        ->name('cms.builder.update');

    // 🔥 DELETE
    Route::delete('{id}', [CmsBuilderController::class,'delete'])
        ->name('cms.builder.delete');
});



// Route::get('cms', function(){
//     return view('manage.admin.general.cms.pages');
// });

// Route::get(
//     'cms-builder/{page}',
//     [CmsBuilderController::class,'index']
// )->name('cms.builder');

// Route::post(
//     'cms-builder/save',
//     [CmsBuilderController::class,'save']
// )->name('cms.builder.save');

Route::post(
    'cms-builder/upload',
    [CmsBuilderController::class,'upload']
)->name('cms.builder.upload');
