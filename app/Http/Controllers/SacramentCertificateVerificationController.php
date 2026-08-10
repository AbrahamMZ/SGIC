<?php

namespace App\Http\Controllers;

use App\Models\SacramentCertificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SacramentCertificateVerificationController extends Controller
{
    /**
     * Public certificate verification by folio and/or verification code.
     */
    public function __invoke(Request $request): Response|JsonResponse
    {
        $folio = $request->string('folio')->toString() ?: null;
        $code = $request->string('code')->toString() ?: null;

        $certificate = null;
        $message = null;

        if ($folio || $code) {
            $query = SacramentCertificate::query()
                ->with([
                    'student:id,first_name,last_name,second_last_name',
                    'parish:id,name',
                    'sacrament:id,sacrament_type,sacrament_date',
                ]);

            if ($folio && $code) {
                $query->where('certificate_folio', $folio)
                    ->where('verification_code', $code);
            } elseif ($folio) {
                $query->where('certificate_folio', $folio);
            } else {
                $query->where('verification_code', $code);
            }

            $certificate = $query->first();

            if (! $certificate) {
                $message = 'No se encontró un certificado con esos datos.';
            } elseif ($certificate->is_cancelled || ! $certificate->is_active) {
                $message = 'El certificado existe pero está cancelado o inactivo.';
            }
        }

        $payload = [
            'folio' => $folio,
            'code' => $code,
            'is_valid' => $certificate?->is_valid ?? false,
            'message' => $message,
            'certificate' => $certificate ? [
                'certificate_folio' => $certificate->certificate_folio,
                'certificate_type' => $certificate->certificate_type,
                'certificate_type_label' => $certificate->certificate_type_label,
                'issue_date' => $certificate->issue_date?->toDateString(),
                'is_cancelled' => $certificate->is_cancelled,
                'student_name' => $this->maskName($certificate->student?->full_name ?? ''),
                'parish_name' => $certificate->parish?->name,
                'sacrament_date' => $certificate->sacrament?->sacrament_date?->toDateString(),
            ] : null,
        ];

        if ($request->wantsJson()) {
            return response()->json($payload);
        }

        return Inertia::render('Sacraments/Verify', $payload);
    }

    private function maskName(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];
        if ($parts === []) {
            return '—';
        }

        return collect($parts)
            ->map(function (string $part): string {
                $first = mb_substr($part, 0, 1);

                return $first.str_repeat('*', max(mb_strlen($part) - 1, 0));
            })
            ->implode(' ');
    }
}
