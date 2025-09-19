<?php

use Illuminate\Support\Facades\Route;
// 使用するコントローラーをインポート
use App\Http\Controllers\TopController;

Route::get('/', function () {
    return view('welcome');
});

// スタート画面
Route::get('/top', [TopController::class, 'HOME'])->name("top");

// ゲーム開始
Route::post('/game/black_jack', [TopController::class, 'startGame'])->name('game.black_jack');

Route::prefix('game')->group(function() {
    Route::get('/', [TopController::class, 'main'])->name("game");
});

Route::put('/draw', [TopController::class, 'draw'])->name('draw');
Route::put('/deal', [TopController::class, 'deal'])->name('deal');

Route::get('/result', [TopController::class, 'result'])->name('result');