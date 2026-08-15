<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    /**
     * @var array<string, string>
     */
    public const CATALOG = [
        'enrollments.create' => 'Crear inscripción',
        'enrollments.late_authorize' => 'Autorizar inscripción extemporánea',
        'enrollments.view' => 'Ver inscripciones',
        'groups.manage' => 'Administrar grupos',
        'groups.assign' => 'Asignar estudiantes y catequistas',
        'attendance.scan' => 'Escanear QR y registrar asistencia',
        'evaluations.grade' => 'Calificar evaluaciones',
        'payments.record' => 'Registrar pago en caja',
        'payments.online.manage' => 'Gestionar pagos en línea',
        'school_years.manage' => 'Administrar años lectivos',
        'curriculum.manage' => 'Administrar retícula y cronograma',
    ];

    /**
     * @var array<string, list<string>>
     */
    public const ROLE_MATRIX = [
        'admin' => [
            'enrollments.create',
            'enrollments.late_authorize',
            'enrollments.view',
            'groups.manage',
            'groups.assign',
            'attendance.scan',
            'evaluations.grade',
            'payments.record',
            'payments.online.manage',
            'school_years.manage',
            'curriculum.manage',
        ],
        'secretario' => [
            'enrollments.create',
            'enrollments.late_authorize',
            'enrollments.view',
            'groups.manage',
            'groups.assign',
            'attendance.scan',
            'evaluations.grade',
            'school_years.manage',
            'curriculum.manage',
        ],
        'catequista' => [
            'groups.assign',
            'attendance.scan',
            'evaluations.grade',
        ],
        'tesorera' => [
            'payments.record',
            'payments.online.manage',
        ],
        'padre' => [],
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'label',
    ];

    /**
     * Users that received this permission as an individual override.
     *
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_permissions')->withTimestamps();
    }
}
