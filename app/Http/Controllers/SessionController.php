<?php
namespace App\Http\Controllers;

use App\Services\FakeData;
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

    public function setArea(Request $request)
    {
        $area = $request->input('area');
        $areas = array_map(static fn (array $item) => $item['code'], FakeData::getAreas());

        if ($area && in_array($area, $areas, true)) {
            $request->session()->put('demo_area', $area);
        } else {
            $request->session()->forget('demo_area');
        }

        return back();
    }
}
