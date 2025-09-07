<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ProyectoController as ApiProyectoController;

/*
|--------------------------------------------------------------------------
| Rutas API REST
|--------------------------------------------------------------------------
|
| Rutas API REST para el sistema de gestión de proyectos Tech Solutions.
| Todas las rutas de proyectos están protegidas con autenticación JWT.
| 
| Códigos de respuesta HTTP implementados:
| - 200: Operación exitosa (GET, PUT, PATCH)
| - 201: Recurso creado exitosamente (POST)
| - 204: Recurso eliminado sin contenido (DELETE)
| - 404: Recurso no encontrado
| - 422: Error de validación de datos
| - 500: Error interno del servidor
|
| Autor: José Jara Canales
| Curso: Desarrollo de Software Web I - EV3
|
*/

// ==================== RUTAS PÚBLICAS DE AUTENTICACIÓN ====================

// Registro de nuevo usuario en el sistema
Route::post('/registro', [AuthController::class, 'registro'])
    ->name('api.registro');

// Inicio de sesión y generación de token JWT
Route::post('/login', [AuthController::class, 'login'])
    ->name('api.login');

// ==================== RUTAS PROTEGIDAS CON AUTENTICACIÓN JWT ====================

Route::middleware('jwt.auth')->group(function () {
    
    // ==================== OPERACIONES CRUD DE PROYECTOS ====================
    
    // Obtener todos los proyectos del sistema (Código: 200)
    // Retorna array vacío si no hay proyectos
    Route::get('/proyectos', [ApiProyectoController::class, 'index'])
        ->name('api.proyectos.listar');
    
    // Crear un nuevo proyecto (Código: 201)
    // Requiere todos los campos obligatorios
    Route::post('/proyectos', [ApiProyectoController::class, 'store'])
        ->name('api.proyectos.crear');
    
    // Obtener un proyecto específico por ID (Códigos: 200 o 404)
    // Solo acepta IDs numéricos
    Route::get('/proyectos/{id}', [ApiProyectoController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('api.proyectos.mostrar');
    
    // Actualizar proyecto completo con método PUT (Códigos: 200 o 404)
    // Requiere todos los campos
    Route::put('/proyectos/{id}', [ApiProyectoController::class, 'update'])
        ->where('id', '[0-9]+')
        ->name('api.proyectos.actualizar_completo');
    
    // Actualizar proyecto parcial con método PATCH (Códigos: 200 o 404)
    // Permite actualización de campos específicos
    Route::patch('/proyectos/{id}', [ApiProyectoController::class, 'update'])
        ->where('id', '[0-9]+')
        ->name('api.proyectos.actualizar_parcial');
    
    // Eliminar un proyecto del sistema (Códigos: 204 o 404)
    // Retorna respuesta vacía si es exitoso
    Route::delete('/proyectos/{id}', [ApiProyectoController::class, 'destroy'])
        ->where('id', '[0-9]+')
        ->name('api.proyectos.eliminar');
    
    // ==================== INFORMACIÓN DEL USUARIO AUTENTICADO ====================
    
    // Obtener información del usuario actualmente autenticado
    Route::get('/usuario', function (Request $request) {
        return response()->json([
            'exito' => true,
            'datos_usuario' => [
                'id_usuario' => $request->user_id,
                'correo_usuario' => $request->user_email
            ],
            'metadatos' => [
                'marca_tiempo' => now()->format('Y-m-d H:i:s'),
                'zona_horaria' => 'America/Santiago'
            ]
        ], 200);
    })->name('api.usuario.informacion');
});

// ==================== ENDPOINTS PÚBLICOS DE INFORMACIÓN ====================

// Estado y documentación de la API (sin autenticación requerida)
Route::get('/estado', function () {
    return response()->json([
        'estado_api' => 'activa',
        'mensaje' => 'API de Gestión de Proyectos - Tech Solutions',
        'version' => '1.0.0',
        'autor' => 'José Jara Canales',
        'curso' => 'Desarrollo de Software Web I - EV3',
        'marca_tiempo' => now()->format('Y-m-d H:i:s'),
        'zona_horaria' => 'America/Santiago',
        'endpoints_disponibles' => [
            'autenticacion' => [
                'POST /api/registro' => 'Registro de nuevos usuarios',
                'POST /api/login' => 'Inicio de sesión con JWT'
            ],
            'gestion_proyectos' => [
                'GET /api/proyectos' => 'Listar todos los proyectos (requiere autenticación)',
                'POST /api/proyectos' => 'Crear nuevo proyecto (requiere autenticación)',
                'GET /api/proyectos/{id}' => 'Obtener proyecto específico (requiere autenticación)',
                'PUT /api/proyectos/{id}' => 'Actualizar proyecto completo (requiere autenticación)',
                'PATCH /api/proyectos/{id}' => 'Actualizar proyecto parcial (requiere autenticación)',
                'DELETE /api/proyectos/{id}' => 'Eliminar proyecto (requiere autenticación)'
            ],
            'informacion' => [
                'GET /api/usuario' => 'Información del usuario autenticado (requiere autenticación)',
                'GET /api/estado' => 'Estado y documentación de la API (público)'
            ]
        ],
        'codigos_respuesta' => [
            '200' => 'Operación exitosa',
            '201' => 'Recurso creado',
            '204' => 'Recurso eliminado (sin contenido)',
            '404' => 'Recurso no encontrado',
            '422' => 'Error de validación',
            '500' => 'Error interno del servidor'
        ]
    ], 200);
})->name('api.estado');
