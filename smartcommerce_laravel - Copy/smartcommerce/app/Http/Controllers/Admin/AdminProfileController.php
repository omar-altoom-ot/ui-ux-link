<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class AdminProfileController extends AdminController
{
    public function index(Request $request)
    {
        return $this->page('shared.profile', [
            'role' => 'admin',
            'user' => $request->user()->only('id', 'name', 'email', 'phone', 'location'),
        ]);
    }
}
