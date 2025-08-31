<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $locales = [
            'fr' => 'Français',
            'en' => 'English',
            'nl' => 'Nederlands',
        ];

        $timezones = [
            'Europe/Brussels', 'Europe/Paris', 'UTC',
        ];

        // 🔁 On pointe vers la nouvelle vue
        return view('port_profile.index', compact('user','locales','timezones'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email,'.$user->id],
            'locale'   => ['required','string','max:5'],
            'timezone' => ['required','string','max:64'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profil mis à jour.');
    }

    public function updateAvatar(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'avatar' => ['required','image','max:2048'],
        ]);

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_path' => $path]);

        return back()->with('success', 'Avatar mis à jour.');
    }

    public function deleteAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        $user->update(['avatar_path' => null]);

        return back()->with('success', 'Avatar supprimé.');
    }

    public function updateNotifications(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'notify_mail'  => ['nullable','boolean'],
            'notify_inapp' => ['nullable','boolean'],
        ]);

        $user->update([
            'notify_mail'  => (int) $request->boolean('notify_mail'),
            'notify_inapp' => (int) $request->boolean('notify_inapp'),
        ]);

        return back()->with('success', 'Préférences de notifications mises à jour.');
    }

    public function updatePin(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'pin'           => ['required','digits:6'],
            'pin_confirm'   => ['required','same:pin'],
            'current_pass'  => ['required'],
        ]);

        if (! Hash::check($data['current_pass'], $user->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect.')->withInput();
        }

        $user->update([
            'pin_hash' => Hash::make($data['pin']),
        ]);

        return back()->with('success', 'PIN mis à jour.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect.')->withInput();
        }

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'remember_token' => Str::random(60),
        ])->save();

        return back()->with('success', 'Mot de passe changé.');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'confirm' => ['required','in:DELETE'],
        ]);

        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        auth()->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success','Compte supprimé.');
    }
}
