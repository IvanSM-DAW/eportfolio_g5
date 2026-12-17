<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id = null)
    {
        if ($id === null) {
            $usuarioActual = User::with('modulosMatriculados')->findOrFail($id);
        } else {
            $usuarioActual = $request->user();
        }
        return view('perfil', ['id' => $id, 'usuarioActual' => $usuarioActual]);
    }
}
