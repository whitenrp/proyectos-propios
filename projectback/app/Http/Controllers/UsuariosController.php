<?php

namespace App\Http\Controllers;

use App\Models\usuarios;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     * Se usa para devolver la vista/formulario donde el usuario rellena datos.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * Se ejecuta cuando envías el formulario (POST) y guarda en la base de datos.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(usuarios $usuarios)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(usuarios $usuarios)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * Carga los datos existentes y muestra el formulario para modificarlos.
     */
    public function update(Request $request, usuarios $usuarios)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * Recibe los datos editados y actualiza la base de datos.
     */
    public function destroy(usuarios $usuarios)
    {
        //
    }
}
