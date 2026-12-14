<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// Route::middleware(["auth:api"])->group(function(){
    Route::apiResource("users",userController::class,["as"=>"api"]);
    

// });

Route::apiResource("products",ProductController::class,["as"=>"api"]);
Route::get('/products/workflow/{channel}', [ProductController::class, 'workflowProducts'])
    ->whereIn('channel', ['stand', 'online'])
    ->name('products.workflow.index');
Route::get("/productsdashboard",[ProductController::class,"dashboard"]);
