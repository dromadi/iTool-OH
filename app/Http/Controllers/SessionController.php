<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function setRole(Request $request)
    {
        $role = $request->input('role', 'admin');
        $allowed = ['user', 'sp_tool', 'pic_tool', 'mgr_tool', 'admin', 'superadmin'];

        if (!in_array($role, $allowed, true)) {
            $role = 'admin';
        }

        $request->session()->put('role', $role);

        return back();
    }
}
