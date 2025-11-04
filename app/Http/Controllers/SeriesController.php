<?php

namespace App\Http\Controllers;

use App\Models\Series;
use Illuminate\Http\Request;
use App\Http\Requests\SeriesRequest;

class SeriesController extends Controller
{
    /**
     * @api {get} /series Összes sorozat lekérése
     * @apiName GetSeries
     * @apiGroup Series
     * @apiVersion 1.0.0
     * 
     * @apiSuccess {Object[]} series Sorozatok listája.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "series": [
     *     { "id": 1, "title": "Breaking Bad", "year": 2008, "seasons": 5 },
     *     { "id": 2, "title": "Stranger Things", "year": 2016, "seasons": 4 }
     *   ]
     * }
     */
    public function index()
    {
        $Series = Series::all();
        return response()->json([
            'series' => $Series,
        ]);
    }

    /**
     * @api {post} /series Új sorozat létrehozása
     * @apiName CreateSeries
     * @apiGroup Series
     * @apiVersion 1.0.0
     * 
     * @apiBody {String} title A sorozat címe.
     * @apiBody {Number} year A sorozat kezdési éve.
     * @apiBody {Number} seasons Évadok száma.
     * 
     * @apiSuccess {Object} series A létrehozott sorozat objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 201 Created
     * {
     *   "series": {
     *     "id": 3,
     *     "title": "The Witcher",
     *     "year": 2019,
     *     "seasons": 3
     *   }
     * }
     */
    public function store(SeriesRequest $request)
    {
        $series = Series::create($request->all());

        return response()->json([
            'series' => $series,
        ], 201);
    }

    /**
     * @api {put} /series/:id Sorozat adatainak frissítése
     * @apiName UpdateSeries
     * @apiGroup Series
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A sorozat azonosítója.
     * @apiBody {String} [title] A sorozat új címe.
     * @apiBody {Number} [year] A kezdési év módosítása.
     * @apiBody {Number} [seasons] Az évadok számának módosítása.
     * 
     * @apiSuccess {Object} series A frissített sorozat objektum.
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "series": {
     *     "id": 2,
     *     "title": "Stranger Things",
     *     "year": 2016,
     *     "seasons": 5
     *   }
     * }
     */
    public function update(SeriesRequest $request, $id)
    {
        $series = Series::findOrFail($id);
        $series->update($request->all());

        return response()->json([
            'series' => $series,
        ]);
    }

    /**
     * @api {delete} /series/:id Sorozat törlése
     * @apiName DeleteSeries
     * @apiGroup Series
     * @apiVersion 1.0.0
     * 
     * @apiParam {Number} id A törlendő sorozat azonosítója.
     * 
     * @apiSuccess {String} message Üzenet a törlés sikerességéről.
     * @apiSuccess {Number} id A törölt sorozat azonosítója.
     * 
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "message": "Series deleted successfully",
     *   "id": 1
     * }
     */
    public function destroy($id)
    {
        $series = Series::findOrFail($id);
        $series->delete();
        return response()->json([
            'message' => 'Series deleted successfully',
            'id' => $id
        ]);
    }
}
