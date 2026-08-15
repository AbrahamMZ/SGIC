<?php

namespace App\Http\Controllers;

use App\Actions\AssignGroupCatechistAction;
use App\Actions\AssignStudentToGroupAction;
use App\Actions\CreateGroupAction;
use App\Http\Requests\Group\AssignCatechistRequest;
use App\Http\Requests\Group\AssignStudentRequest;
use App\Http\Requests\Group\StoreGroupRequest;
use App\Http\Requests\Group\UpdateGroupRequest;
use App\Models\AcademicLevel;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Parish;
use App\Models\SchoolYear;
use App\Models\User;
use App\Support\CurrentSchoolYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class GroupController extends Controller
{
    public function __construct(
        private CreateGroupAction $createGroup,
        private AssignGroupCatechistAction $assignCatechist,
        private AssignStudentToGroupAction $assignStudent,
    ) {}

    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Group::query()
            ->with(['parish:id,name', 'schoolYear:id,name', 'academicLevel:id,level_name,level_code'])
            ->withCount(['enrollments as enrollments_count' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('school_year_id')) {
            $query->where('school_year_id', $request->integer('school_year_id'));
        }

        $groups = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($groups);
        }

        return Inertia::render('Groups/Index', [
            'groups' => $groups,
            'canManage' => $user->hasPermission('groups.manage'),
            'filters' => [
                'school_year_id' => $request->input('school_year_id', ''),
            ],
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Groups/Create', $this->formOptions($request));
    }

    public function store(StoreGroupRequest $request): RedirectResponse|JsonResponse
    {
        $group = $this->createGroup->handle($request->user(), $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Grupo creado exitosamente.',
                'group' => $group,
            ], 201);
        }

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Grupo creado exitosamente.');
    }

    public function show(Request $request, Group $group): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $group);

        $group->load([
            'parish:id,name',
            'schoolYear:id,name',
            'academicLevel:id,level_name,level_code',
            'catechists.user:id,name,last_name,role',
            'enrollments' => fn ($q) => $q->where('is_active', true)->with('student:id,first_name,last_name,second_last_name'),
        ]);

        $unassigned = Enrollment::query()
            ->with('student:id,first_name,last_name,second_last_name')
            ->where('parish_id', $group->parish_id)
            ->where('school_year_id', $group->school_year_id)
            ->where('academic_level_id', $group->academic_level_id)
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->where('is_active', true)
            ->whereNull('group_id')
            ->get();

        if ($request->wantsJson()) {
            return response()->json($group);
        }

        $user = $request->user();

        return Inertia::render('Groups/Show', [
            'group' => $group,
            'unassignedEnrollments' => $unassigned,
            'catechists' => $this->catechistsForParish($group->parish_id),
            'canAssign' => $user->hasPermission('groups.assign'),
            'canManage' => $user->hasPermission('groups.manage'),
        ]);
    }

    public function edit(Request $request, Group $group): Response
    {
        $this->ensureParishAccess($request, $group);

        return Inertia::render('Groups/Edit', [
            ...$this->formOptions($request, $group->parish_id),
            'group' => $group->load('catechists'),
        ]);
    }

    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $group);

        $data = $request->validated();
        unset($data['titular_user_id']);
        $group->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Grupo actualizado exitosamente.',
                'group' => $group->fresh(),
            ]);
        }

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Grupo actualizado exitosamente.');
    }

    public function destroy(Request $request, Group $group): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $group);

        $group->update(['is_active' => false]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Grupo desactivado exitosamente.']);
        }

        return redirect()
            ->route('groups.index')
            ->with('success', 'Grupo desactivado exitosamente.');
    }

    public function assignCatechist(AssignCatechistRequest $request, Group $group): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $group);

        $this->assignCatechist->handle($request->user(), $group, $request->validated());

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Catequista asignado.']);
        }

        return back()->with('success', 'Catequista asignado.');
    }

    public function assignStudent(AssignStudentRequest $request, Group $group): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $group);

        $enrollment = Enrollment::query()->findOrFail($request->integer('enrollment_id'));
        $this->assignStudent->handle($request->user(), $group, $enrollment);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Estudiante asignado al grupo.']);
        }

        return back()->with('success', 'Estudiante asignado al grupo.');
    }

    private function ensureParishAccess(Request $request, Group $group): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $group->parish_id) {
            abort(403, 'No autorizado para acceder a este grupo.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(Request $request, ?int $parishId = null): array
    {
        $user = $request->user();
        $effectiveParishId = $parishId ?? ($user->role === 'admin' ? $request->integer('parish_id') ?: null : $user->parish_id);

        $years = SchoolYear::query()
            ->active()
            ->when($effectiveParishId, fn ($q) => $q->where('parish_id', $effectiveParishId))
            ->orderByDesc('is_current')
            ->get(['id', 'name', 'parish_id', 'is_current']);

        $levels = AcademicLevel::query()
            ->where('is_active', true)
            ->when($effectiveParishId, fn ($q) => $q->where('parish_id', $effectiveParishId))
            ->orderBy('level_code')
            ->get(['id', 'level_name', 'level_code', 'parish_id']);

        return [
            'parishes' => $user->role === 'admin'
                ? Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])
                : Parish::query()->where('id', $user->parish_id)->get(['id', 'name']),
            'schoolYears' => $years,
            'academicLevels' => $levels,
            'catechists' => $this->catechistsForParish($effectiveParishId),
            'defaultParishId' => $effectiveParishId,
            'currentSchoolYearId' => $effectiveParishId ? CurrentSchoolYear::recordForParish($effectiveParishId)?->id : null,
        ];
    }

    /**
     * @return Collection<int, User>
     */
    private function catechistsForParish(?int $parishId)
    {
        return User::query()
            ->where('is_active', true)
            ->whereIn('role', ['catequista', 'secretario', 'admin'])
            ->when($parishId, fn ($q) => $q->where(function ($inner) use ($parishId): void {
                $inner->where('parish_id', $parishId)->orWhere('role', 'admin');
            }))
            ->orderBy('last_name')
            ->get(['id', 'name', 'last_name', 'role', 'parish_id']);
    }
}
