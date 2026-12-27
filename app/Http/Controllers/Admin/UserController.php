<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['users' => User::with('roles')->withCount(['events', 'tickets'])->orderBy('name')->paginate(30)]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $role = $request->validate(['role' => ['required', Rule::in(User::ROLES)]])['role'];
        abort_if($user->is($request->user()), 403);
        $user->syncRoles($role);

        return back()->with('status', __('Rôle modifié.'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);
        if ($user->hasSales()) {
            return back()->with('error', __('Ce compte a des billets vendus ou achetés : il ne peut pas être supprimé.'));
        }
        $user->delete();

        return back()->with('status', __('Compte supprimé.'));
    }
}
