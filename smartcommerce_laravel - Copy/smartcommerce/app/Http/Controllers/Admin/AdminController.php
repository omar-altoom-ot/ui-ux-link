<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    protected function page(string $view, array $data = [])
    {
        $page = view($view, $data);
        if (!request()->routeIs('api.admin.*')) {
            return $page;
        }

        return response()->json([
            ...$data,
            'html' => $page->render(),
        ]);
    }

    protected function savedData(string $message, ?string $route = null): array
    {
        return ['message' => $message];
    }
}
