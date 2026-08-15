<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Parish;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): Response|JsonResponse
    {
        $query = User::query()
            ->with('parish:id,name')
            ->orderBy('last_name')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('parish_id')) {
            $query->where('parish_id', $request->integer('parish_id'));
        }

        if ($request->has('is_active') && $request->input('is_active') !== '' && $request->input('is_active') !== null) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->paginate(15)->withQueryString();
        $users->getCollection()->each->append('full_name');

        if ($request->wantsJson()) {
            return response()->json($users);
        }

        return Inertia::render('Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $request->input('search', ''),
                'role' => $request->input('role', ''),
                'parish_id' => $request->input('parish_id', ''),
                'is_active' => $request->input('is_active', ''),
            ],
            'parishes' => Parish::query()->orderBy('name')->get(['id', 'name', 'is_active']),
            'roles' => User::ALLOWED_ROLES,
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): Response
    {
        return Inertia::render('Users/Create', [
            'parishes' => Parish::query()->active()->orderBy('name')->get(['id', 'name']),
            'roles' => User::ALLOWED_ROLES,
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse|JsonResponse
    {
        $user = User::query()->create($request->validated());
        $user->append('full_name');

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Usuario creado exitosamente.',
                'user' => $user,
            ], 201);
        }

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified user.
     */
    public function show(Request $request, User $user): Response|JsonResponse
    {
        $user->load('parish:id,name,code');
        $user->append('full_name');

        if ($request->wantsJson()) {
            return response()->json($user);
        }

        return Inertia::render('Users/Show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): Response
    {
        $user->load('extraPermissions:id,name,label');

        return Inertia::render('Users/Edit', [
            'user' => $user->append('full_name'),
            'parishes' => Parish::query()->active()->orderBy('name')->get(['id', 'name']),
            'roles' => User::ALLOWED_ROLES,
            'permissions' => Permission::query()->orderBy('label')->get(['id', 'name', 'label']),
            'userPermissionIds' => $user->extraPermissions->pluck('id')->all(),
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse|JsonResponse
    {
        if ($this->isSelf($request, $user) && $request->has('is_active') && ! $request->boolean('is_active')) {
            abort(403, 'No puedes desactivar tu propio usuario.');
        }

        $data = $request->validated();
        $permissionIds = $data['permission_ids'] ?? null;
        unset($data['permission_ids']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        if (is_array($permissionIds)) {
            $user->extraPermissions()->sync($permissionIds);
        }

        $user->append('full_name');

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Usuario actualizado exitosamente.',
                'user' => $user->fresh()->append('full_name'),
            ]);
        }

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Deactivate the specified user.
     */
    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($this->isSelf($request, $user)) {
            abort(403, 'No puedes desactivar tu propio usuario.');
        }

        $user->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Usuario {$user->full_name} desactivado exitosamente.",
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', "Usuario {$user->full_name} desactivado exitosamente.");
    }

    /**
     * Permanently delete the specified user (admin only).
     */
    public function forceDelete(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Solo los administradores pueden eliminar permanentemente.');
        }

        if ($this->isSelf($request, $user)) {
            abort(403, 'No puedes eliminar permanentemente tu propio usuario.');
        }

        $name = $user->full_name;
        $user->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => "Usuario {$name} eliminado permanentemente.",
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', "Usuario {$name} eliminado permanentemente.");
    }

    private function isSelf(Request $request, User $user): bool
    {
        return $request->user()?->id === $user->id;
    }
}
