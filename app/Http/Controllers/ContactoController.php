<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contactos = Contacto::with('entidad')->get();
        return response()->json($contactos, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('contactos')->where(function ($query) use ($request) {
                    return $query->where('nombre', $request->nombre);
                }),
            ],
            'telefono' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'notas' => 'nullable|string',
            'entidad_id' => 'required|exists:entidades,id',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|integer',
            'identificacion' => 'required|string|unique:contactos,identificacion',
        ]);

        // Custom check for Name + Email uniqueness if email is present
        if ($request->filled('email')) {
             $exists = Contacto::where('nombre', $request->nombre)
                               ->where('email', $request->email)
                               ->exists();
             if ($exists) {
                 return response()->json(['error' => 'El contacto con este nombre y email ya existe.'], 422);
             }
        }

        $contacto = Contacto::create($validatedData);
        return response()->json($contacto, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $contacto = Contacto::with('entidad')->find($id);

        if (!$contacto) {
            return response()->json(['error' => 'Contacto no encontrado'], Response::HTTP_NOT_FOUND);
        }

        return response()->json($contacto, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $contacto = Contacto::find($id);

        if (!$contacto) {
            return response()->json(['error' => 'Contacto no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('contactos')->ignore($contacto->id)->where(function ($query) use ($request, $contacto) {
                    return $query->where('nombre', $request->nombre ?? $contacto->nombre);
                }),
            ],
            'telefono' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'notas' => 'nullable|string',
            'entidad_id' => 'sometimes|required|exists:entidades,id',
            'fecha_nacimiento' => 'nullable|date',
            'creado_por' => 'nullable|integer',
            'identificacion' => 'sometimes|required|string|unique:contactos,identificacion,' . $contacto->id,
        ]);

        $contacto->update($validatedData);
        return response()->json($contacto, Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $contacto = Contacto::find($id);

        if (!$contacto) {
            return response()->json(['error' => 'Contacto no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $contacto->delete();
        return response()->json(['message' => 'Contacto eliminado correctamente'], Response::HTTP_OK);
    }
}
