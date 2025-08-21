<?php

use App\Http\Controllers\Api\CategoriaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\ReporteController;

// La ruta de registro no necesita cambios.
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    return User::create([
        'nombre' => $request->name,
        'email' => $request->email,
        'contrasena' => Hash::make($request->password),
    ]);
});

// --- RUTA DE LOGIN MODIFICADA ---
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($request->only('email', 'password'))) {
        throw ValidationException::withMessages([
            'email' => ['Las credenciales proporcionadas son incorrectas.'],
        ]);
    }

    $user = User::where('email', $request->email)->firstOrFail();

    // Creamos un nuevo token para el usuario.
    $token = $user->createToken('auth_token')->plainTextToken;

    // Devolvemos el token y los datos del usuario.
    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user,
    ]);
});


// --- RUTAS PROTEGIDAS POR TOKEN ---
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // La ruta de logout ahora revoca el token.
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->noContent();
    });
});

use App\Http\Controllers\Api\ProductoController;

// Agrupamos las rutas de productos bajo el middleware de autenticación de Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('productos/search', [ProductoController::class, 'search']); 
    Route::apiResource('productos', ProductoController::class);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('productos', ProductoController::class);
    Route::get('categorias', [CategoriaController::class, 'index']);
    Route::get('ventas', [VentaController::class, 'index']);
    Route::post('ventas', [VentaController::class, 'store']); 
    Route::get('ventas/{venta}/recibo', [VentaController::class, 'generarRecibo']); 


    Route::prefix('reportes')->group(function () {
        Route::get('ventas-periodo', [ReporteController::class, 'ventasDelPeriodo']);
        Route::get('ventas-7dias', [ReporteController::class, 'ventasUltimos7Dias']);
        Route::get('productos-mas-vendidos', [ReporteController::class, 'productosMasVendidos']);
        Route::get('productos-bajo-stock', [ReporteController::class, 'productosBajoStock']);
    });
});

