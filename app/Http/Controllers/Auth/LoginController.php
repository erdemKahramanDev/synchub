<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }



    public function showLogin()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('Auth.auth-login-cover', ['pageConfigs' => $pageConfigs]);
    }

    public function login(LoginRequest $request)
    {
        $email = $request->email;
        $password = $request->password;
        $remember = !is_null($request->remember);

        $user = User::where("email", $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            
            if ($user->status == 1) {
                Auth::login($user, $remember); 
                $user->last_login = now('Europe/Istanbul');
                $user->save();
                return redirect()->route('home')->with('success', 'Giriş başarılı!');
            } else {
                return redirect()->route("login")->withErrors([
                    'email' => "Kullanıcınız aktif değil."
                ])->onlyInput("email");
            }
        } else {
            return redirect()->route("login")->withErrors([
                'email' => "Verdiğiniz bilgilerle eşleşen bir kullanıcı bulunamadı."
            ])->onlyInput("email");
        }
    }



    public function logout(Request $request)
    {
        if (Auth::check())
        {
            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()->route("login");
        }
    }

}
