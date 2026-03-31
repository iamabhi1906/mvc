<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Product;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Termwind\Components\Raw;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});
Route::get('/services', function () {
    return view('services');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});
Route::get("/add/{num1}/{num2}", function ($num1, $num2) {
    $sum = $num1 + $num2;
    return "The sum of {$num1} and {$num2} is: " . $sum;
});


Route::get('/students', function () {
    return redirect()->action([StudentController::class, 'students']);
});

Route::get("/student/{id?}", [StudentController::class, "student"]);

// Route::get("/login/{email?}/{password?}", [AuthController::class, "login"]);

Route::get("/new-dashboard", function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/error', function () {
    return view('error');
});

Route::prefix('admin')->group(function () {

    Route::prefix('users')->group(function () {

        Route::get('/create', function () {
            return 'Create an user';
        });

        Route::get('/list', function () {
            return "Get a list of the User..!!";
        });
    });
});


Route::prefix("api")->group(function () {
    Route::get("/user", function () {
        return response()->json([
            'id' => 1,
            'name' => 'Abhishek'
        ])->header('Content-Type', 'text/plain')->header('X-Who-am-i', 'PHP');
    });

    Route::get("/set-cookie", function () {
        return response()->json([
            'id' => 1,
            'name' => 'Abhishek'
        ])
            ->cookie('name', 'Abhishek', 1);
    });

    Route::get('/read-cookie', function (Request $request) {
        $name = $request->cookie('name');
        return response()->json([
            'name' => $name
        ]);
    });

    Route::get('/read-cookie2', function (Request $request) {
        $name = Cookie::get('name');
        return response()->json([
            'name' => $name
        ]);
    });
});


// Route::get("/product", [Product::class, "index"]);

Route::prefix('api')->group(function () {
    Route::resource('products', ProductController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('books', BookController::class);
    Route::get('login', LoginController::class);
});
