<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CursoControllerApi;

Route::apiResource('curso', CursoControllerApi::class);
