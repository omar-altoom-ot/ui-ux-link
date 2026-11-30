<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportChatController extends Controller
{
    public function customer(Request $request)
    {
        abort_unless($request->user()->role === 'customer', 403);

        return $this->conversation($request, $request->user());
    }

    public function admin(Request $request, ?User $customer = null)
    {
        if ($customer) {
            abort_unless($customer->role === 'customer', 404);
        }

        if ($request->expectsJson()) {
            if ($customer) {
                return $this->conversation($request, $customer);
            }

            return response()->json($this->inbox())->header('Cache-Control', 'no-store');
        }

        return view('admin.support-chat', ['customer' => $customer]);
    }

    private function inbox()
    {
        return DB::table('support_messages')
            ->join('users', 'users.id', '=', 'support_messages.customer_id')
            ->where('users.role', 'customer')
            ->groupBy('users.id', 'users.name')
            ->orderByRaw('MAX(support_messages.id) DESC')
            ->get(['users.id', 'users.name']);
    }

    private function conversation(Request $request, User $customer)
    {
        if ($request->isMethod('post')) {
            $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);
            DB::table('support_messages')->insert([
                'customer_id' => $customer->id,
                'from_admin' => $request->user()->isAdmin(),
                'body' => $data['body'],
                'created_at' => now(),
            ]);

            return response()->noContent();
        }

        if (!$request->expectsJson()) {
            return view('user.support-chat');
        }

        $after = max(0, (int) $request->query('after', 0));
        $messages = DB::table('support_messages')->where('customer_id', $customer->id)
            ->where('id', '>', $after)->orderBy('id')->limit(200)
            ->get(['id', 'from_admin', 'body', 'created_at']);

        return response()->json($messages)->header('Cache-Control', 'no-store');
    }
}
