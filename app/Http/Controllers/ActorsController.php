<?php

namespace App\Http\Controllers;

use App\Models\Actors;
use Illuminate\Http\Request;
use App\Http\Requests\ActorsRequest;

class ActorsController extends Controller
{
    /**
     * @api {get} /actors Összes színész lekérése
     * @apiName GetActors
     * @apiGroup Actors
     * @apiVersion 1.0.0
     * 
     * @apiSuccess {Object[]} actor Színészek listája.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "actor": [
     *     { "id": 1, "name": "Leonardo DiCaprio", "birth_year": 1974 },
     *     { "id": 2, "name": "Natalie Portman", "birth_year": 1981 }
     *   ]
     * }
     */
    public function index()
    {
        $actor = Actors::all();
        return response()->json([
            'actor' => $actor,
        ]);
    }

    /**
     * @api {post} /actors Új színész létrehozása
     * @apiName CreateActor
     * @apiGroup Actors
     * @apiVersion 1.0.0
     * 
     * @apiBody {String} name A színész neve.
     * @apiBody {Number} birth_year A születési éve.
     * 
     * @apiSuccess {Object} actor A létrehozott színész objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 201 Created
     * {
     *   "actor": {
     *     "id": 3,
     *     "name": "Tom Hanks",
     *     "birth_year": 1956
     *   }
     * }
     */
    public function store(ActorsRequest $request)
    {
        $actor = Actors::create($request->all());

        return response()->json([
            'actor' => $actor,
        ], 201);
    }

    /**
     * @api {put} /actors/:id Színész adatainak frissítése
     * @apiName UpdateActor
     * @apiGroup Actors
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A színész azonosítója.
     * @apiBody {String} [name] A színész új neve.
     * @apiBody {Number} [birth_year] A születési éve.
     * 
     * @apiSuccess {Object} actor A frissített színész objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "actor": {
     *     "id": 2,
     *     "name": "Natalie Portman",
     *     "birth_year": 1981
     *   }
     * }
     */
    public function update(ActorsRequest $request, $id)
    {
        $actor = Actors::findOrFail($id);
        $actor->update($request->all());

        return response()->json([
            'actor' => $actor,
        ]);
    }

    /**
     * @api {delete} /actors/:id Színész törlése
     * @apiName DeleteActor
     * @apiGroup Actors
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A törlendő színész azonosítója.
     * 
     * @apiSuccess {String} message Üzenet a törlés sikerességéről.
     * @apiSuccess {Number} id A törölt színész azonosítója.
     * 
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "message": "Actor deleted successfully",
     *   "id": 2
     * }
     */
    public function destroy($id)
    {
        $actor = Actors::findOrFail($id);
        $actor->delete();
        return response()->json([
            'message' => 'Actor deleted successfully',
            'id' => $id
        ]);
    }
}
