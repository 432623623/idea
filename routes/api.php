<?php

use App\Models\Idea;
use Illuminate\Support\Facades\Route;

Route::get('/ideas', fn () => Idea::all());
