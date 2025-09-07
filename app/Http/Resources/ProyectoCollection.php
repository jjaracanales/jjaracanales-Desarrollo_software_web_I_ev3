<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Collection para serializar una lista de proyectos
 * Controla cómo se presenta una colección de proyectos en las respuestas JSON de la API
 */
class ProyectoCollection extends ResourceCollection
{
    /**
     * Transforma la colección de proyectos en un array para respuesta JSON
     *
     * @param Request $request
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'datos' => $this->collection,
            'resumen' => [
                'total_proyectos' => $this->collection->count(),
                'marca_tiempo' => now()->format('Y-m-d H:i:s'),
                'zona_horaria' => 'America/Santiago'
            ],
            'enlaces' => [
                'actual' => request()->url(),
            ]
        ];
    }

    /**
     * Obtiene información adicional que se incluye con la colección
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'estado' => 'exitoso',
            'mensaje' => 'Proyectos obtenidos correctamente',
            'version_api' => '1.0.0'
        ];
    }
}
