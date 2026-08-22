<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Curso;

class CursoControllerApi extends Controller
{
    // GET /api/curso -> lista todos os registros
    public function index()
    {
        return Curso::all();
    }

    // GET /api/curso/{id} -> mostra um registro específico
    public function show($id)
    {
        $curso = Curso::find($id);

        if ($curso !== null) {
            return response($curso, 200); // encontrou
        } else {
            return response('', 404); // não encontrou
        }
    }

    // POST /api/curso -> armazena um novo registro
    public function store(Request $req)
    {
        $novoCurso = Curso::create($req->all());
        return response($novoCurso, 201); // 201 = criado com sucesso
    }

    // PUT/PATCH /api/curso/{id} -> altera um registro existente
    public function update(Request $req, $id)
    {
        $curso = Curso::find($id);

        if ($curso === null) {
            return response('', 404);
        }

        $curso->update($req->all());
        return response('OK', 200);
    }

    // DELETE /api/curso/{id} -> exclui um registro
    public function destroy($id)
    {
        $cursoEncontrado = Curso::find($id);

        if ($cursoEncontrado) {
            if ($cursoEncontrado->delete()) {
                return response('OK', 200);
            } else {
                return response('', 400);
            }
        } else {
            return response('', 404);
        }
    }
}
