<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateModeloViabilidadRequest;
use App\Models\ModeloViabilidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModeloViabilidadController extends Controller
{
    public function edit(): View
    {
        $modelo = $this->obtenerModeloActivo();

        return view(
            'configuracion.viabilidad',
            compact('modelo')
        );
    }

    public function update(
        UpdateModeloViabilidadRequest $request
    ): RedirectResponse {
        $modelo = $this->obtenerModeloActivo();

        $datos = $request->validated();

        $modelo->update([
            'nombre' => $datos['nombre'],
            'peso_tecnico' => $datos['peso_tecnico'],
            'peso_financiero' => $datos['peso_financiero'],
            'peso_operativo' => $datos['peso_operativo'],
            'peso_normativo' => $datos['peso_normativo'],
            'umbral_viable' => $datos['umbral_viable'],
            'configurado_por_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('modelo-viabilidad.edit')
            ->with(
                'success',
                'El modelo de viabilidad se actualizó correctamente.'
            );
    }

    private function obtenerModeloActivo(): ModeloViabilidad
    {
        $modelo = ModeloViabilidad::where(
            'activo',
            true
        )
            ->latest('id')
            ->first();

        if ($modelo) {
            return $modelo;
        }

        return ModeloViabilidad::create([
            'nombre' => 'Modelo estándar ASADA',
            'peso_tecnico' => 25.00,
            'peso_financiero' => 25.00,
            'peso_operativo' => 25.00,
            'peso_normativo' => 25.00,
            'umbral_viable' => 70.00,
            'activo' => true,
            'configurado_por_id' => null,
        ]);
    }
}