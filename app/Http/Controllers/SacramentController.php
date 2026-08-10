<?php

namespace App\Http\Controllers;

use App\Http\Requests\Sacrament\StoreSacramentRequest;
use App\Http\Requests\Sacrament\UpdateSacramentRequest;
use App\Models\Parish;
use App\Models\Sacrament;
use App\Models\Student;
use App\Services\GenerateSacramentCertificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SacramentController extends Controller
{
    public function __construct(private GenerateSacramentCertificate $generateCertificate) {}

    public function index(Request $request): Response|JsonResponse
    {
        $user = $request->user();

        $query = Sacrament::query()
            ->with([
                'student:id,first_name,last_name,second_last_name,parish_id,date_of_birth',
                'parish:id,name',
                'activeCertificate:id,sacrament_id,certificate_folio,verification_code,is_cancelled',
            ])
            ->latest('sacrament_date');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        if ($request->filled('sacrament_type')) {
            $query->where('sacrament_type', $request->sacrament_type);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $sacraments = $query->paginate(15)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json($sacraments);
        }

        return Inertia::render('Sacraments/Index', [
            'sacraments' => $sacraments,
            'filters' => [
                'search' => $request->input('search'),
                'sacrament_type' => $request->input('sacrament_type'),
            ],
            'sacramentTypes' => Sacrament::TYPES,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Sacraments/Create', [
            'students' => $this->studentsForUser($user),
            'parishes' => $this->parishesForUser($user),
            'sacramentTypes' => Sacrament::TYPES,
            'defaultParishId' => $user->role === 'admin' ? null : $user->parish_id,
            'minAges' => [
                'primera_comunion' => Sacrament::MIN_AGE_PRIMERA_COMUNION,
                'confirmacion' => Sacrament::MIN_AGE_CONFIRMACION,
            ],
        ]);
    }

    public function store(StoreSacramentRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $student = Student::query()->findOrFail($data['student_id']);

        if ($user->role !== 'admin' && $user->parish_id !== $student->parish_id) {
            abort(403, 'No autorizado para registrar sacramentos de este estudiante.');
        }

        if ($user->role !== 'admin') {
            $data['parish_id'] = $user->parish_id;
        }

        $validationError = $this->validateCanonicalRules($student, $data['sacrament_type'], $data['sacrament_date']);
        if ($validationError !== null) {
            return $this->errorResponse($request, $validationError, 422);
        }

        $exists = Sacrament::query()
            ->where('student_id', $student->id)
            ->where('sacrament_type', $data['sacrament_type'])
            ->where('is_active', true)
            ->exists();

        if ($exists) {
            return $this->errorResponse($request, 'Ya existe un sacramento activo de este tipo para el estudiante.', 422);
        }

        $sacrament = Sacrament::query()->create([
            ...$data,
            'registered_by' => $user->id,
            'is_verified' => (bool) ($data['is_verified'] ?? false),
            'verified_by' => ($data['is_verified'] ?? false) ? $user->id : null,
            'verified_at' => ($data['is_verified'] ?? false) ? now() : null,
            'is_active' => true,
        ]);

        $this->syncStudentSacramentDates($student, $sacrament);

        if ($request->boolean('generate_certificate')) {
            $this->generateCertificate->handle($sacrament, $user);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Sacramento registrado correctamente.',
                'sacrament' => $sacrament->load(['student', 'parish', 'activeCertificate']),
            ], 201);
        }

        return redirect()
            ->route('sacraments.show', $sacrament)
            ->with('success', 'Sacramento registrado correctamente.');
    }

    public function show(Request $request, Sacrament $sacrament): Response|JsonResponse
    {
        $this->ensureParishAccess($request, $sacrament);

        $sacrament->load([
            'student',
            'parish:id,name',
            'verifier:id,name,last_name',
            'registrar:id,name,last_name',
            'certificates' => fn ($q) => $q->latest(),
            'activeCertificate',
        ]);

        if ($request->wantsJson()) {
            return response()->json($sacrament);
        }

        return Inertia::render('Sacraments/Show', [
            'sacrament' => $sacrament,
        ]);
    }

    public function update(UpdateSacramentRequest $request, Sacrament $sacrament): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $sacrament);
        $user = $request->user();
        $data = $request->validated();

        if (array_key_exists('is_verified', $data) && $data['is_verified'] && ! $sacrament->is_verified) {
            $data['verified_by'] = $user->id;
            $data['verified_at'] = now();
        }

        $sacrament->update($data);
        $this->syncStudentSacramentDates($sacrament->student, $sacrament);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Sacramento actualizado (corrección).',
                'sacrament' => $sacrament->fresh(['student', 'parish']),
            ]);
        }

        return redirect()
            ->route('sacraments.show', $sacrament)
            ->with('success', 'Sacramento actualizado (corrección).');
    }

    public function destroy(Request $request, Sacrament $sacrament): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Los sacramentos no se eliminan; solo se corrigen por Derecho Canónico.',
            ], 403);
        }

        return redirect()
            ->back()
            ->with('error', 'Los sacramentos no se eliminan; solo se corrigen por Derecho Canónico.');
    }

    public function downloadCertificate(Request $request, Sacrament $sacrament): StreamedResponse|RedirectResponse
    {
        $this->ensureParishAccess($request, $sacrament);

        $certificate = $sacrament->activeCertificate;
        if (! $certificate) {
            $certificate = $this->generateCertificate->handle($sacrament->load(['student', 'parish']), $request->user());
        }

        if (! $certificate->pdf_path || ! Storage::disk('local')->exists($certificate->pdf_path)) {
            $certificate = $this->generateCertificate->handle($sacrament->load(['student', 'parish']), $request->user());
        }

        return Storage::disk('local')->download(
            $certificate->pdf_path,
            "{$certificate->certificate_folio}.pdf"
        );
    }

    public function generatePdf(Request $request, Sacrament $sacrament): RedirectResponse|JsonResponse
    {
        $this->ensureParishAccess($request, $sacrament);

        $certificate = $this->generateCertificate->handle($sacrament->load(['student', 'parish']), $request->user());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Certificado generado.',
                'certificate' => $certificate,
            ]);
        }

        return redirect()
            ->route('sacraments.show', $sacrament)
            ->with('success', 'Certificado generado.');
    }

    private function validateCanonicalRules(Student $student, string $sacramentType, string $sacramentDate): ?string
    {
        $age = Carbon::parse($student->date_of_birth)->diffInYears(Carbon::parse($sacramentDate));
        $minAge = Sacrament::minAgeFor($sacramentType);

        if ($minAge !== null && $age < $minAge) {
            return "Edad mínima no cumplida: se requieren {$minAge} años para este sacramento.";
        }

        if ($sacramentType === 'primera_comunion') {
            $hasBaptism = Sacrament::query()
                ->where('student_id', $student->id)
                ->where('sacrament_type', 'bautismo')
                ->where('is_active', true)
                ->exists()
                || $student->is_baptized;

            if (! $hasBaptism) {
                return 'No se puede registrar Primera Comunión sin Bautismo previo.';
            }
        }

        if ($sacramentType === 'confirmacion') {
            $hasCommunion = Sacrament::query()
                ->where('student_id', $student->id)
                ->where('sacrament_type', 'primera_comunion')
                ->where('is_active', true)
                ->exists()
                || filled($student->first_communion_date);

            if (! $hasCommunion) {
                return 'No se puede registrar Confirmación sin Primera Comunión previa.';
            }
        }

        return null;
    }

    private function syncStudentSacramentDates(Student $student, Sacrament $sacrament): void
    {
        $payload = match ($sacrament->sacrament_type) {
            'bautismo' => [
                'is_baptized' => true,
                'baptism_date' => $sacrament->sacrament_date,
                'baptism_parish' => $sacrament->baptism_parish ?? $sacrament->church_name,
                'baptism_certificate_number' => $sacrament->certificate_number ?? $sacrament->baptism_certificate_number,
            ],
            'primera_comunion' => [
                'first_communion_date' => $sacrament->sacrament_date,
            ],
            'confirmacion' => [
                'confirmation_date' => $sacrament->sacrament_date,
            ],
            default => [],
        };

        if ($payload !== []) {
            $student->update($payload);
        }
    }

    private function ensureParishAccess(Request $request, Sacrament $sacrament): void
    {
        $user = $request->user();

        if ($user->role !== 'admin' && $user->parish_id !== $sacrament->parish_id) {
            abort(403, 'No autorizado para este sacramento.');
        }
    }

    private function errorResponse(Request $request, string $message, int $status): RedirectResponse|JsonResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }

    /**
     * @return \Illuminate\Support\Collection<int, Student>
     */
    private function studentsForUser(mixed $user)
    {
        $query = Student::query()->active()->orderBy('last_name')->orderBy('first_name');

        if ($user->role !== 'admin' && $user->parish_id) {
            $query->where('parish_id', $user->parish_id);
        }

        return $query->limit(200)->get([
            'id',
            'first_name',
            'last_name',
            'second_last_name',
            'parish_id',
            'date_of_birth',
            'is_baptized',
            'first_communion_date',
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, Parish>
     */
    private function parishesForUser(mixed $user)
    {
        if ($user->role === 'admin') {
            return Parish::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        }

        return Parish::query()->where('id', $user->parish_id)->get(['id', 'name']);
    }
}
