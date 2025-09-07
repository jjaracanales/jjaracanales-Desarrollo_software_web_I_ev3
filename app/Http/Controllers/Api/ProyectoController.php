<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProyectoResource;
use App\Http\Resources\ProyectoCollection;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

/**
 * Controlador API para la gestión de proyectos
 * Maneja todas las operaciones CRUD para proyectos a través de API REST
 */
class ProyectoController extends Controller
{
    /**
     * Obtener lista de todos los proyectos
     * GET /api/proyectos
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            // Obtener todos los proyectos con información del usuario creador
            $proyectos = Proyecto::with('usuario')->get();
            
            // Si no hay proyectos, retornar array vacío con código 200
            if ($proyectos->isEmpty()) {
                return response()->json([
                    'datos' => [],
                    'resumen' => [
                        'total_proyectos' => 0,
                        'mensaje' => 'No hay proyectos registrados en el sistema',
                        'marca_tiempo' => now()->format('Y-m-d H:i:s')
                    ]
                ], 200);
            }

            // Retornar colección de proyectos usando el Resource
            return (new ProyectoCollection($proyectos))->response()->setStatusCode(200);
            
        } catch (\Exception $e) {
            Log::error('Error al obtener lista de proyectos: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno del servidor',
                'mensaje' => 'No se pudieron obtener los proyectos'
            ], 500);
        }
    }

    /**
     * Crear un nuevo proyecto
     * POST /api/proyectos
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'estado' => 'required|string|max:100',
            'responsable' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0'
        ], [
            'nombre.required' => 'El nombre del proyecto es obligatorio',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'estado.required' => 'El estado del proyecto es obligatorio',
            'responsable.required' => 'El responsable del proyecto es obligatorio',
            'monto.required' => 'El monto del proyecto es obligatorio',
            'monto.numeric' => 'El monto debe ser un número válido',
            'monto.min' => 'El monto debe ser mayor o igual a cero'
        ]);

        // Si hay errores de validación, retornar 422
        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'errores' => $validator->errors()
            ], 422);
        }

        try {
            // Preparar datos para crear el proyecto
            $datos = $request->only(['nombre', 'fecha_inicio', 'estado', 'responsable', 'monto']);
            $datos['created_by'] = $request->user_id; // ID del usuario desde el middleware JWT

            // Crear el proyecto en la base de datos
            $proyecto = Proyecto::create($datos);
            $proyecto->load('usuario'); // Cargar relación con el usuario

            Log::info('Proyecto creado exitosamente vía API', [
                'proyecto_id' => $proyecto->id,
                'usuario_id' => $request->user_id
            ]);

            // Retornar el proyecto creado con código 201
            return (new ProyectoResource($proyecto))->response()->setStatusCode(201);

        } catch (\Exception $e) {
            Log::error('Error al crear proyecto vía API: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno del servidor',
                'mensaje' => 'No se pudo crear el proyecto'
            ], 500);
        }
    }

    /**
     * Obtener un proyecto específico por su ID
     * GET /api/proyectos/{id}
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            // Buscar el proyecto por ID con información del usuario
            $proyecto = Proyecto::with('usuario')->find($id);

            // Si no existe, retornar 404
            if (!$proyecto) {
                return response()->json([
                    'error' => 'Proyecto no encontrado',
                    'mensaje' => "No existe un proyecto con ID: {$id}"
                ], 404);
            }

            // Retornar el proyecto encontrado con código 200
            return (new ProyectoResource($proyecto))->response()->setStatusCode(200);

        } catch (\Exception $e) {
            Log::error('Error al obtener proyecto específico: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno del servidor',
                'mensaje' => 'No se pudo obtener el proyecto solicitado'
            ], 500);
        }
    }

    /**
     * Actualizar un proyecto existente (PUT/PATCH)
     * PUT/PATCH /api/proyectos/{id}
     *
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            // Buscar el proyecto por ID
            $proyecto = Proyecto::find($id);

            // Si no existe, retornar 404
            if (!$proyecto) {
                return response()->json([
                    'error' => 'Proyecto no encontrado',
                    'mensaje' => "No existe un proyecto con ID: {$id}"
                ], 404);
            }

            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:255',
                'fecha_inicio' => 'required|date',
                'estado' => 'required|string|max:100',
                'responsable' => 'required|string|max:255',
                'monto' => 'required|numeric|min:0'
            ], [
                'nombre.required' => 'El nombre del proyecto es obligatorio',
                'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
                'estado.required' => 'El estado del proyecto es obligatorio',
                'responsable.required' => 'El responsable del proyecto es obligatorio',
                'monto.required' => 'El monto del proyecto es obligatorio'
            ]);

            // Si hay errores de validación, retornar 422
            if ($validator->fails()) {
                return response()->json([
                    'error' => 'Datos de validación incorrectos',
                    'errores' => $validator->errors()
                ], 422);
            }

            // Actualizar el proyecto con los nuevos datos
            $datos = $request->only(['nombre', 'fecha_inicio', 'estado', 'responsable', 'monto']);
            $proyecto->update($datos);
            $proyecto->load('usuario'); // Recargar relación con el usuario

            Log::info('Proyecto actualizado exitosamente vía API', [
                'proyecto_id' => $proyecto->id,
                'usuario_id' => $request->user_id
            ]);

            // Retornar el proyecto actualizado con código 200
            return (new ProyectoResource($proyecto))->response()->setStatusCode(200);

        } catch (\Exception $e) {
            Log::error('Error al actualizar proyecto: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno del servidor',
                'mensaje' => 'No se pudo actualizar el proyecto'
            ], 500);
        }
    }

    /**
     * Eliminar un proyecto específico
     * DELETE /api/proyectos/{id}
     *
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Buscar el proyecto por ID
            $proyecto = Proyecto::find($id);

            // Si no existe, retornar 404
            if (!$proyecto) {
                return response()->json([
                    'error' => 'Proyecto no encontrado',
                    'mensaje' => "No existe un proyecto con ID: {$id}"
                ], 404);
            }

            // Eliminar el proyecto de la base de datos
            $proyecto->delete();

            Log::info('Proyecto eliminado exitosamente vía API', [
                'proyecto_id' => $id,
                'usuario_id' => request()->user_id
            ]);

            // Retornar respuesta vacía con código 204 (sin contenido)
            return response()->json([], 204);

        } catch (\Exception $e) {
            Log::error('Error al eliminar proyecto: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno del servidor',
                'mensaje' => 'No se pudo eliminar el proyecto'
            ], 500);
        }
    }
}
