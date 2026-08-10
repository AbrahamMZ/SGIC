<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Certificado {{ $certificate->certificate_folio }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; margin: 40px; }
        h1 { color: #1e40af; font-size: 22px; margin-bottom: 4px; }
        h2 { font-size: 16px; margin-top: 0; color: #475569; }
        .box { border: 2px solid #1e40af; padding: 24px; border-radius: 8px; }
        .meta { margin-top: 18px; font-size: 13px; line-height: 1.6; }
        .footer { margin-top: 36px; font-size: 11px; color: #64748b; }
        .label { color: #64748b; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Certificado sacramental</h1>
        <h2>{{ $certificate->certificate_type_label }}</h2>

        <p>
            Se certifica que
            <strong>{{ $certificate->student?->full_name }}</strong>
            recibió el sacramento de
            <strong>{{ $certificate->certificate_type_label }}</strong>
            el día
            <strong>{{ optional($certificate->sacrament?->sacrament_date)->format('d/m/Y') }}</strong>
            en la parroquia
            <strong>{{ $certificate->parish?->name }}</strong>.
        </p>

        <div class="meta">
            <div><span class="label">Folio:</span> {{ $certificate->certificate_folio }}</div>
            <div><span class="label">Código de verificación:</span> {{ $certificate->verification_code }}</div>
            <div><span class="label">Fecha de emisión:</span> {{ optional($certificate->issue_date)->format('d/m/Y H:i') }}</div>
            <div><span class="label">Emitido por:</span> {{ $certificate->issuer?->name }} {{ $certificate->issuer?->last_name }}</div>
            @if($certificate->sacrament?->minister_name)
                <div><span class="label">Ministro:</span> {{ $certificate->sacrament->minister_title }} {{ $certificate->sacrament->minister_name }}</div>
            @endif
        </div>

        <div class="footer">
            Verifique este certificado en: {{ $verificationUrl }}
        </div>
    </div>
</body>
</html>
