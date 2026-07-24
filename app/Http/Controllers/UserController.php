<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        // KPIs (sur l'ensemble filtré, avant pagination)
        $nombreUsers = (clone $query)->count();
        $nombreActifs = (clone $query)->where('is_active', true)->count();
        $nombreBloques = (clone $query)->where('is_active', false)->count();
        $nombreAdmins = (clone $query)->where('role', 'admin')->count();

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('users.index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role']),
            'roles' => User::ROLES,
            'nombreUsers' => $nombreUsers,
            'nombreActifs' => $nombreActifs,
            'nombreBloques' => $nombreBloques,
            'nombreAdmins' => $nombreAdmins,
        ]);
    }

    public function create(): View
    {
        $stations = Station::orderBy('nom')->get();

        return view('users.create', [
            'roles' => User::ROLES,
            'stations' => $stations,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|string|in:' . implode(',', User::ROLES),
            'station_id' => 'nullable|exists:stations,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'station_id' => $request->station_id,
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user): View
    {
        $stations = Station::orderBy('nom')->get();

        return view('users.edit', [
            'user' => $user,
            'roles' => User::ROLES,
            'stations' => $stations,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|in:' . implode(',', User::ROLES),
            'station_id' => 'nullable|exists:stations,id',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'station_id' => $request->station_id,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('users.index')->with('success', 'Utilisateur modifié avec succès.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activé' : 'bloqué';

        return redirect()->route('users.index')->with('success', "Utilisateur {$status} avec succès.");
    }
}
