<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $path = $avatar->store('avatars', 'public');
            // delete old avatar if exists
            if (!empty($user->avatar) && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = 'storage/' . $path;
        }

        $user->fill($data);
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated.');
    }

    public function removeAvatar(Request $request)
    {
        $user = Auth::user();
        if (!empty($user->avatar)) {
            // stored path in db may include 'storage/' prefix
            $stored = str_replace('storage/', '', $user->avatar);
            if (\Storage::disk('public')->exists($stored)) {
                \Storage::disk('public')->delete($stored);
            }
            $user->avatar = null;
            $user->save();
        }

        return redirect()->back()->with('success', 'Avatar removed.');
    }
}
