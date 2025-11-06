<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function getprofile()
    {
        $currentuser = Auth::user();

        $user = User::find($currentuser->id);
        if ($user->profile) {
            $profile = Profile::where('user_id', $user->id)->first();
            return view('profile.update', compact('profile'));
        } else {
            return view('profile.index');
        }

    }

    public function store(Request $request)
    {
        $request->validate(
            [
        'age' => 'required',
        'bio' => 'required',
        ],
            [
                'required' => 'Inputan :attribute tidak boleh kosong'
            ]
        );

        $currentuser = Auth::user();

        $profile = new Profile();
        $profile->age = $request->input('age');
        $profile->bio = $request->input('bio');
        $profile->user_id = $currentuser->id;
        $profile->save();

        return redirect('/profile')->with('success', 'Berhasil buat profile');
    }

    public function update(Request $request)
    {
        $request->validate(
            [
        'age' => 'required',
        'bio' => 'required',
        ]
        );

        $currentuser = Auth::user();

        $profile = Profile::where('user_id', $currentuser->id)->first();
        $profile->age = $request->input('age');
        $profile->bio = $request->input('bio');
        $profile->save();

        return redirect('/profile')->with('success', 'Berhasil update profile');
    }
}
