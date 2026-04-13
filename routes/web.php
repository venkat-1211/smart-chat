<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pending-students', function () {
    return view('pending');
});
Route::get('/pending-students1', function () {
    return view('pending1');
});
Route::get('/pending-students2', function () {
    return view('pending2');
});
Route::get('/pending-students3', function () {
    return view('pending3');
});
Route::get('/pending-students4', function () {
    return view('pending4');
});
Route::get('/pen-students', function () {
    return view('pen');
});
Route::get('/pen1-students', function () {
    return view('pen1');
});
Route::get('/pen2-students', function () {
    return view('pen2');
});
Route::get('/pen3-students', function () {
    return view('pen3');
});
Route::get('/pen4-students', function () {
    return view('pen4');
});
Route::get('/pen5-students', function () {
    return view('pen5');
});
Route::get('/pen6-students', function () {
    return view('pen6');
});
Route::get('/pen7-students', function () {
    return view('pen7');
});
Route::get('/pen8-students', function () {
    return view('pen8');
});


Route::get('/login', [App\Http\Controllers\CommonController::class, 'loginIndex'])->name('login');
Route::post('/login', [App\Http\Controllers\CommonController::class, 'loginPost'])->name('login.post');
Route::get('/logout', [App\Http\Controllers\CommonController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/chat', [App\Http\Controllers\CommonController::class, 'chatIndex'])->name('chat')->middleware(['auth', 'cf.cache']);
Route::get('/user-ajax-list', [App\Http\Controllers\CommonController::class, 'userAllAjax'])->name('user.ajax.list')->middleware('auth');
Route::POST('/session-store', [App\Http\Controllers\CommonController::class, 'sessionStore'])->name('session.store')->middleware('auth');
Route::POST('/message-store', [App\Http\Controllers\CommonController::class, 'messageStore'])->name('message.store')->middleware('auth');
Route::POST('/archive-store', [App\Http\Controllers\CommonController::class, 'archiveStore'])->name('archive.store')->middleware('auth');
Route::POST('/pin-store', [App\Http\Controllers\CommonController::class, 'pinStore'])->name('pin.store')->middleware('auth');
Route::POST('/fav-store', [App\Http\Controllers\CommonController::class, 'favStore'])->name('fav.store')->middleware('auth');
Route::POST('/block-store', [App\Http\Controllers\CommonController::class, 'blockStore'])->name('block.store')->middleware('auth');
Route::POST('/delete-chat', [App\Http\Controllers\CommonController::class, 'deleteChat'])->name('delete.chat')->middleware('auth');
Route::POST('/react-store', [App\Http\Controllers\CommonController::class, 'reactStore'])->name('react.store')->middleware('auth');
Route::POST('/edit-chat-name', [App\Http\Controllers\CommonController::class, 'editChatName'])->name('edit.chat.name')->middleware('auth');
Route::get('/load-message', [App\Http\Controllers\CommonController::class, 'loadMessage'])->name('load.message')->middleware('auth');

