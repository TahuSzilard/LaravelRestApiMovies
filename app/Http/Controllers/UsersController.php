<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * @api {post} /login Felhasználó bejelentkezése
     * @apiName LoginUser
     * @apiGroup Users
     * @apiVersion 1.0.0
     *
     * @apiBody {String} email A felhasználó e-mail címe.
     * @apiBody {String} password A felhasználó jelszava.
     *
     * @apiSuccess {Object} user A bejelentkezett felhasználó adatai és azonosító tokenje.
     * @apiSuccess {Number} user.id Felhasználó azonosítója.
     * @apiSuccess {String} user.name Felhasználó neve.
     * @apiSuccess {String} user.email Felhasználó e-mail címe.
     * @apiSuccess {String} user.token Hozzáférési token (Sanctum).
     *
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "user": {
     *     "id": 1,
     *     "name": "John Doe",
     *     "email": "john@example.com",
     *     "token": "1|ZXY12AbcTokenMinta"
     *   }
     * }
     *
     * @apiErrorExample {json} Hibás hitelesítési adatok:
     * HTTP/1.1 401 Unauthorized
     * {
     *   "message": "Invalid email or password"
     * }
     *
     * @apiErrorExample {json} Validációs hiba:
     * HTTP/1.1 422 Unprocessable Entity
     * {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "email": ["The email field is required."],
     *     "password": ["The password field is required."]
     *   }
     * }
     */
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $password ? $user->password : '')) {
            return response()->json([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $user->tokens()->delete();
        $user->token = $user->createToken('access')->plainTextToken;

        return response()->json([
            'user' => $user,
        ]);
    }

    /**
     * @api {get} /users Összes felhasználó lekérése
     * @apiName GetUsers
     * @apiGroup Users
     * @apiVersion 1.0.0
     *
     * @apiSuccess {Object[]} users Felhasználók listája.
     * @apiSuccess {Number} users.id Felhasználó azonosítója.
     * @apiSuccess {String} users.name Felhasználó neve.
     * @apiSuccess {String} users.email Felhasználó e-mail címe.
     *
     * @apiSuccessExample {json} Sikeres válasz:
     * HTTP/1.1 200 OK
     * {
     *   "users": [
     *     { "id": 1, "name": "John Doe", "email": "john@example.com" },
     *     { "id": 2, "name": "Jane Smith", "email": "jane@example.com" }
     *   ]
     * }
     */
    public function index(Request $request)
    {
        $users = User::all();
        return response()->json([
            'users' => $users,
        ]);
    }
}
