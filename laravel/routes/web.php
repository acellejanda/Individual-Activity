<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::redirect('/docs', '/docs/index.html');
Route::get('/docs.postman', function () {
    return response()->file(public_path('docs/collection.json'), [
        'Content-Type' => 'application/json',
    ]);
});
