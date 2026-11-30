<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    /**
     * Dashboard pengguna.
     */
    public function index()
    {
        return view('dashboard/index', [
            'userName'  => session()->get('user_name'),
            'userEmail' => session()->get('user_email'),
            'userRole'  => session()->get('user_role'),
        ]);
    }

    /**
     * Dashboard administrator.
     */
    public function admin()
    {
        return view('dashboard/admin', [
            'userName'  => session()->get('user_name'),
            'userEmail' => session()->get('user_email'),
            'userRole'  => session()->get('user_role'),
        ]);
    }
}
