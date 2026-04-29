<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Product;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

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

Route::get("/user", function () {
    $id = request()->query("id");
});


Route::get('/students', function () {
    return redirect()->action(StudentController::class, 'students');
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
    })->middleware('hello');
});


// Route::get("/product", [Product::class, "index"]);

Route::prefix('api')->group(function () {
    Route::resource('products', ProductController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('books', BookController::class);
    Route::get('login', LoginController::class);
});


// <?php

// use App\Http\Controllers\ProfileController;
// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';




Route::get('/url-generator', function () {
    return [
        'current_url' => url()->current(),
        'fullURL' => url()->previous(),
        'previous' => url()->previous(),
        'url' => url('/home', ['id' => 3]),
        'secure' => url()->secure('/home', ['id' => 3]),
        'route' => route('dashboard'),
        'route-with-parameter' => route('dashboard', ['id' => 3]),
        'Does the route has age' => request()->has('age'),
        'have default value' => request()->input('age', 25),
        'Filled' => request()->filled('name'),
        'Is method get' => request()->isMethod('get'),
        'Request url' => request()->url(),
        'Full url' => request()->fullUrl(),
        'Request only' => request()->only(['name', 'age']),
        'Using query' => request()->query('name'),
        'Header' => request()->header('User-Agent'),
    ];
});



Route::get('/get-form', [FormController::class, 'showForm']);
Route::post('/submit-form', [FormController::class, 'submitForm']);
Route::get('/upload-file', [FormController::class, 'getUploadForm']);
Route::post('/upload-file', [FormController::class, 'uploadFile']);



Route::get('/set-session', function (Request $request) {
    $request->session()->now('info', 'This is a session message.');
    return redirect('/now');
});

Route::get('/now', function (Request $request) {
    return view('now');
});