<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource para serializar un proyecto individual
 * Controla cómo se presenta un proyecto en las respuestas JSON de la API
 */
class ProyectoResource extends JsonResource
{
    /**
     * Transforma el modelo de proyecto en un array para respuesta JSON
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'fecha_inicio' => $this->fecha_inicio->format('Y-m-d'),
            'estado' => $this->estado,
            'responsable' => $this->responsable,
            'monto' => [
                'valor' => (float) $this->monto,
                'formato_chileno' => '$' . number_format($this->monto, 0, ',', '.')
            ],
            'creado_por' => $this->created_by,
            'fechas' => [
                'creado_en' => $this->created_at->format('Y-m-d H:i:s'),
                'actualizado_en' => $this->updated_at->format('Y-m-d H:i:s')
            ],
            // Incluir información del usuario que creó el proyecto si existe la relación
            'usuario_creador' => $this->whenLoaded('usuario', function () {
                return [
                    'id' => $this->usuario->id,
                    'nombre' => $this->usuario->nombre,
                    'correo' => $this->usuario->correo
                ];
            })
        ];
    }

    /**
     * Obtiene información adicional que se incluye con el resource
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'metadatos' => [
                'marca_tiempo' => now()->format('Y-m-d H:i:s'),
                'zona_horaria' => 'America/Santiago',
                'moneda' => 'CLP'
            ]
        ];
    }
}
