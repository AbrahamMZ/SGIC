<?php

namespace App\Services;

use App\Models\Sacrament;
use App\Models\SacramentCertificate;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class GenerateSacramentCertificate
{
    /**
     * Generate (or regenerate) a PDF certificate for a sacrament.
     */
    public function handle(Sacrament $sacrament, User $issuer): SacramentCertificate
    {
        $sacrament->loadMissing(['student', 'parish']);

        $year = (int) $sacrament->sacrament_date->format('Y');
        $folio = SacramentCertificate::nextFolio($sacrament->sacrament_type, $year);
        $verificationCode = SacramentCertificate::generateVerificationCode();

        $certificate = SacramentCertificate::query()->create([
            'sacrament_id' => $sacrament->id,
            'student_id' => $sacrament->student_id,
            'parish_id' => $sacrament->parish_id,
            'certificate_folio' => $folio,
            'certificate_type' => $sacrament->sacrament_type,
            'issue_date' => now(),
            'verification_code' => $verificationCode,
            'issued_by' => $issuer->id,
            'is_cancelled' => false,
            'is_active' => true,
        ]);

        $pdf = Pdf::loadView('pdf.sacrament-certificate', [
            'certificate' => $certificate->load(['sacrament', 'student', 'parish', 'issuer']),
            'verificationUrl' => route('certificates.verify', [
                'folio' => $certificate->certificate_folio,
                'code' => $certificate->verification_code,
            ]),
        ]);

        $relativePath = "certificates/{$certificate->certificate_folio}.pdf";
        Storage::disk('local')->put($relativePath, $pdf->output());

        $certificate->update(['pdf_path' => $relativePath]);

        if (blank($sacrament->certificate_number)) {
            $sacrament->update(['certificate_number' => $folio]);
        }

        return $certificate->fresh(['sacrament', 'student', 'parish', 'issuer']);
    }
}
