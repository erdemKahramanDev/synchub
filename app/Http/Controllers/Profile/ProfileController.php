<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\UserTypes;
use App\Traits\CreateUsersTrait;

class ProfileController extends Controller
{
  use AuthenticatesUsers;
  use CreateUsersTrait;

  public function index()
  {
    $user = User::all();
    return view('Profile.pages-profile-user', compact('user'));
  }


  public function projects()
  {

    return view('Profile.pages-profile-projects');
  }


  public function create()
  {
    $user = Auth()->user();
    $userTypes = UserTypes::all();

    return view('Profile.pages-account-settings-account', compact('user', 'userTypes'));
  }


  public function userCreate(Request $request)
  {
    $this->validateUserData($request->all());


    $user = $this->createUser($request->all());

    return redirect()->route('profile-create')->with('success', 'Kullanıcı başarıyla kaydedildi!');
  }


  public function allProfiles()
  {
    return view('Profile.pages-all-profiles');
  }
}
