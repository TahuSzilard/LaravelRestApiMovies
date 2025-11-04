<?php

namespace App\Http\Controllers;

use App\Models\Films;
use Illuminate\Http\Request;
use App\Http\Requests\FilmsRequest;

class FilmsController extends Controller
{
    /**
     * @api {get} /films Összes film lekérése
     * @apiName GetFilms
     * @apiGroup Films
     * @apiVersion 1.0.0
     * 
     * @apiSuccess {Object[]} films Filmek listája.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "films": [
     *     { "id": 1, "title": "Inception", "year": 2010, "director_id": 1 },
     *     { "id": 2, "title": "Pulp Fiction", "year": 1994, "director_id": 2 }
     *   ]
     * }
     */
    public function index()
    {
        $films = Films::all();
        return response()->json([
            'films' => $films,
        ]);
    }

    /**
     * @api {post} /films Új film létrehozása
     * @apiName CreateFilm
     * @apiGroup Films
     * @apiVersion 1.0.0
     * 
     * @apiBody {String} title A film címe.
     * @apiBody {Number} year A film megjelenési éve.
     * @apiBody {Number} director_id A rendező azonosítója.
     * 
     * @apiSuccess {Object} film A létrehozott film objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 201 Created
     * {
     *   "film": {
     *     "id": 3,
     *     "title": "The Matrix",
     *     "year": 1999,
     *     "director_id": 4
     *   }
     * }
     */
    public function store(FilmsRequest $request)
    {
        $film = Films::create($request->all());

        return response()->json([
            'film' => $film,
        ], 201);
    }

    /**
     * @api {put} /films/:id Film adatainak frissítése
     * @apiName UpdateFilm
     * @apiGroup Films
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A film azonosítója.
     * @apiBody {String} [title] A film új címe.
     * @apiBody {Number} [year] A film új megjelenési éve.
     * @apiBody {Number} [director_id] A film rendezőjének azonosítója.
     * 
     * @apiSuccess {Object} films A frissített film objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "films": {
     *     "id": 2,
     *     "title": "Pulp Fiction",
     *     "year": 1994,
     *     "director_id": 2
     *   }
     * }
     */
    public function update(FilmsRequest $request, $id)
    {
        $film = Films::findOrFail($id);
        $film->update($request->all());

        return response()->json([
            'films' => $film,
        ]);
    }

    /**
     * @api {delete} /films/:id Film törlése
     * @apiName DeleteFilm
     * @apiGroup Films
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A törlendő film azonosítója.
     * 
     * @apiSuccess {String} message Üzenet a törlés sikerességéről.
     * @apiSuccess {Number} id A törölt film azonosítója.
     * 
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "message": "Film deleted successfully",
     *   "id": 3
     * }
     */
    public function destroy($id)
    {
        $film = Films::findOrFail($id);
        $film->delete();
        return response()->json([
            'message' => 'Film deleted successfully',
            'id' => $id
        ]);
    }
}
