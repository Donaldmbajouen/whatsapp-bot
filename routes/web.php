<?php

use App\Http\Controllers\BusinessContextController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('faq.index'));

Route::resource('faq', FaqController::class)->except(['show']);
Route::post('faq/{faq}/media', [FaqController::class, 'storeMedia'])->name('faq.media.store');
Route::delete('faq/media/{media}', [FaqController::class, 'destroyMedia'])->name('faq.media.destroy');
Route::resource('conversations', ConversationController::class)->only(['index', 'show']);

Route::get('context', [BusinessContextController::class, 'edit'])->name('context.edit');
Route::put('context', [BusinessContextController::class, 'update'])->name('context.update');
