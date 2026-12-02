<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\saisonC;

Route::get('/', [saisonC::class, 'index']);

Route::get('/consulter', [saisonC::class, 'choixsaison']);

Route::get('/alimentparsaison/{idSais}', [saisonC::class, 'alimentparsais']);
