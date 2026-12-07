<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Admin: "My account" (2026-12-07). Every signed-in admin (any role) can change their own name, e-mail and
 * password. The current password is required to save. Role and status are not editable here (Settings → Users).
 */
class AdminAccountController extends Controller
{
    public function show(Request $request)
    {
        $user = DB::table('users')->where('id', $request->session()->get('sessionadmin')['userid'] ?? 0)->first();
        abort_unless($user, 404);

        return view('Admin::account', compact('user'));
    }

    public function save(Request $request)
    {
        $id = (int) ($request->session()->get('sessionadmin')['userid'] ?? 0);
        $user = DB::table('users')->where('id', $id)->first();
        if (! $user) {
            return $this->fail('Your account was not found. Please log in again.');
        }

        $name = trim((string) $request->input('name'));
        $email = strtolower(trim((string) $request->input('email')));
        $current = trim((string) $request->input('current_password'));
        $new = trim((string) $request->input('password'));

        if ($name === '' || mb_strlen($name) > 100) {
            return $this->fail('Please enter your name (up to 100 characters).');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->fail('Please enter a valid e-mail address.');
        }
        if ($new !== '' && mb_strlen($new) < 8) {
            return $this->fail('The new password must be at least 8 characters.');
        }
        if (! self::passwordMatches($current, (string) $user->password)) {
            return $this->fail('Your current password is not correct.');
        }
        if (DB::table('users')->where('email', $email)->where('id', '<>', $id)->exists()) {
            return $this->fail('Another user already has this e-mail address.');
        }

        $values = ['name' => $name, 'email' => $email, 'updated_at' => now()];
        if ($new !== '') {
            $values['password'] = Hash::make($new);
        }
        DB::table('users')->where('id', $id)->update($values);

        $request->session()->put('sessionadmin', ['userid' => $id, 'name' => $name, 'email' => $email]);
        if ($new !== '') {
            $request->session()->regenerate();
        }

        return response()->json(['status' => '200', 'msg' => $new !== '' ? 'Saved. Your password has been changed.' : 'Saved.']);
    }

    /** bcrypt, or a legacy md5 hash not yet upgraded. */
    public static function passwordMatches(string $password, string $hash): bool
    {
        if ($password === '') {
            return false;
        }
        if (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2b$')) {
            return Hash::check($password, $hash);
        }

        return hash_equals($hash, md5($password));
    }

    private function fail(string $msg)
    {
        return response()->json(['status' => '401', 'msg' => $msg]);
    }
}
