<?php

namespace App\Http\Controllers;

use App\Models\Directors;
use Illuminate\Http\Request;
use App\Http\Requests\DirectorsRequest;

class DirectorsController extends Controller
{
    /**
     * @api {get} /directors Összes rendező lekérése
     * @apiName GetDirectors
     * @apiGroup Directors
     * @apiVersion 1.0.0
     * 
     * @apiSuccess {Object[]} director Rendezők listája.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "director": [
     *     { "id": 1, "name": "Christopher Nolan", "birth_year": 1970 },
     *     { "id": 2, "name": "Quentin Tarantino", "birth_year": 1963 }
     *   ]
     * }
     */
    public function index()
    {
        $director = Directors::all();
        return response()->json([
            'director' => $director,
        ]);
    }

    /**
     * @api {post} /directors Új rendező létrehozása
     * @apiName CreateDirector
     * @apiGroup Directors
     * @apiVersion 1.0.0
     * 
     * @apiBody {String} name A rendező neve.
     * @apiBody {Number} birth_year A rendező születési éve.
     * 
     * @apiSuccess {Object} director A létrehozott rendező objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 201 Created
     * {
     *   "director": {
     *     "id": 3,
     *     "name": "Steven Spielberg",
     *     "birth_year": 1946
     *   }
     * }
     */
    public function store(DirectorsRequest $request)
    {
        $director = Directors::create($request->all());

        return response()->json([
            'director' => $director,
        ], 201);
    }

    /**
     * @api {put} /directors/:id Rendező adatainak frissítése
     * @apiName UpdateDirector
     * @apiGroup Directors
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A rendező azonosítója.
     * @apiBody {String} [name] A rendező új neve.
     * @apiBody {Number} [birth_year] A születési éve.
     * 
     * @apiSuccess {Object} director A frissített rendező objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "director": {
     *     "id": 2,
     *     "name": "Quentin Tarantino",
     *     "birth_year": 1963
     *   }
     * }
     */
    public function update(DirectorsRequest $request, $id)
    {
        $director = Directors::findOrFail($id);
        $director->update($request->all());

        return response()->json([
            'director' => $director,
        ]);
    }

    /**
     * @api {delete} /directors/:id Rendező törlése
     * @apiName DeleteDirector
     * @apiGroup Directors
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A törlendő rendező azonosítója.
     * 
     * @apiSuccess {String} message Üzenet a törlés sikerességéről.
     * @apiSuccess {Number} id A törölt rendező azonosítója.
     * 
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "message": "Director deleted successfully",
     *   "id": 2
     * }
     */
    public function destroy($id)
    {
        $director = Directors::findOrFail($id);
        $director->delete();
        return response()->json([
            'message' => 'Director deleted successfully',
            'id' => $id
        ]);
    }
}
