<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /** Show the registration page */
    public function register()
    {
        return view('auth.register');
    }

    /** Store New User */
    public function storeUser(Request $request)
    {
        try {
           // Create an instance of the User model
            $users = new User();
            // Call the saveNewuser method
            return $users->saveNewuser($request);
            return redirect('login');
        } catch (\Exception $e) {
            Log::error($e);
            return redirect()->back();
        }
    }
}