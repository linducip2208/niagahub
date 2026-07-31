<?php

use App\Http\Controllers\DocsController;

Route::get('/docs', [DocsController::class, 'index'])->name('docs');

require base_path('routes/pair-routes.php');
