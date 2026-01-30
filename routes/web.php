<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

// Page d'accueil du jeu
Route::get('/', [GameController::class, 'home'])->name('game.home');
Route::post('/', [GameController::class, 'storePlayerName'])->name('game.storeName');

// Page 1 - Introduction
Route::get('/page1', [GameController::class, 'page1'])->name('game.page1');
Route::post('/page1', [GameController::class, 'page1Choice'])->name('game.page1.choice');

// Page 2 - Magasin
Route::get('/page2', [GameController::class, 'page2'])->name('game.page2');
Route::post('/page2', [GameController::class, 'page2Choice'])->name('game.page2.choice');

// Page 3 - Pyramide
Route::get('/page3', [GameController::class, 'page3'])->name('game.page3');
Route::post('/page3', [GameController::class, 'page3Choice'])->name('game.page3.choice');

// Page 4 - Route corde
Route::get('/page4', [GameController::class, 'page4'])->name('game.page4');

// Page 5 - Game Over (potion)
Route::get('/page5', [GameController::class, 'page5'])->name('game.page5');

// Page 6 - Jeu dichotomique
Route::match(['get', 'post'], '/page6', [GameController::class, 'page6'])->name('game.page6');

// Page 7 - Pont sacré
Route::get('/page7', [GameController::class, 'page7'])->name('game.page7');
Route::post('/page7', [GameController::class, 'page7Check'])->name('game.page7.check');

// Page 8 - Puzzle de la clé
Route::get('/page8', [GameController::class, 'page8'])->name('game.page8');
Route::post('/page8', [GameController::class, 'page8Check'])->name('game.page8.check');

// Page 9 - Échec pont
Route::get('/page9', [GameController::class, 'page9'])->name('game.page9');

// Page 10 - Échec puzzle
Route::get('/page10', [GameController::class, 'page10'])->name('game.page10');

// Page 11 - Victoire
Route::get('/page11', [GameController::class, 'page11'])->name('game.page11');
