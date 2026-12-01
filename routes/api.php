<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/orders', function (Request $request) {
    $request->validate([
        'quantity' => ['required', 'integer', 'min:1'],
    ]);

    return response()->json([
        'message' => 'Chức năng tạo đơn đang được phát triển.',
    ], 501);
});