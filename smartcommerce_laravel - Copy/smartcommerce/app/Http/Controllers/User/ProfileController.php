<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function adminProfile(Request $request)
    {
        return $request->expectsJson()
            ? response()->json($request->user()->only('id', 'name', 'email', 'phone', 'location'))
            : view('shared.profile', ['role' => 'admin']);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($request->user()->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:180'],
        ]);

        if ($data['email'] !== $request->user()->email) {
            $request->user()->email_verified_at = null;
        }
        $request->user()->fill($data)->save();

        return $request->expectsJson()
            ? response()->json(['message' => 'Profile updated.'])
            : back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is not correct.',
            ]);
        }

        $request->user()->update(['password' => $data['password']]);
        $request->user()->setRememberToken(Str::random(60));
        $request->user()->save();
        $request->session()->regenerate();

        return $request->expectsJson()
            ? response()->json(['message' => 'Password changed successfully.'])
            : back()->with('success', 'Password changed successfully.');
    }
}
