<?php

use App\Http\Controllers\AlbumController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AlbumController::class, 'index'])->name('album.index');