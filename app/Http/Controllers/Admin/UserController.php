<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/** FR-12: admin hanya dapat melihat data pengguna. */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::pengguna()
            ->when($search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'total' => User::pengguna()->count(),
            'search' => $search,
        ]);
    }
}
