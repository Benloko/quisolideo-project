<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    private const ROLE_ADMIN_ENTREPRENARIAT = 'admin_entreprenariat';

    public function showLogin()
    {
        return redirect()->route('admin.entreprenariat.login');
    }

    public function showEntreprenariatLogin()
    {
        return view('admin.login', [
            'spaceTitle' => 'Admin — Entreprenariat',
            'postRouteName' => 'admin.entreprenariat.login.post',
        ]);
    }

    public function doEntreprenariatLogin(Request $request)
    {
        return $this->doRoleLogin($request, self::ROLE_ADMIN_ENTREPRENARIAT);
    }

    private function doRoleLogin(Request $request, string $expectedRole)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        $user = DB::table('users')
            ->select(['id', 'email', 'password', 'role', 'name'])
            ->where('email', $request->email)
            ->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Identifiants invalides']);
        }

        if ($user->role !== $expectedRole) {
            return back()->withErrors(['email' => "Ce compte n'a pas accès à cet espace admin."]);
        }

        session([
            'admin_id' => $user->id,
            'admin_role' => $user->role,
            'admin_name' => $user->name,
        ]);

        return redirect()->route('admin.entreprenariat.dashboard');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_role', 'admin_name']);

        return redirect()->route('admin.entreprenariat.login');
    }
}
