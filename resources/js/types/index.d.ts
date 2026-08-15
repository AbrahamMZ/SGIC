export type UserRole =
    | 'admin'
    | 'secretario'
    | 'catequista'
    | 'tesorera'
    | 'padre';

export interface AuthUser {
    id: number;
    name: string;
    last_name: string;
    email: string;
    role: UserRole;
    parish_id: number | null;
    full_name?: string;
}

export interface Parish {
    id: number;
    name: string;
    code: string;
    address?: string | null;
    phone?: string | null;
    email?: string | null;
    logo_path?: string | null;
    configuration_json?: Record<string, unknown> | null;
    is_active: boolean;
    users_count?: number;
    students_count?: number;
    created_at?: string;
    updated_at?: string;
}

export interface ParishSummary {
    id: number;
    name: string;
    address?: string | null;
    code?: string;
    is_active?: boolean;
}

export interface SchoolYear {
    id: number;
    parish_id: number;
    name: string;
    starts_on: string;
    ends_on: string;
    enrollment_opens_at?: string | null;
    enrollment_closes_at?: string | null;
    is_current: boolean;
    is_active: boolean;
    is_enrollment_open?: boolean;
    parish?: ParishSummary | null;
    created_at?: string;
    updated_at?: string;
}

export interface PermissionOption {
    id: number;
    name: string;
    label: string;
}

export interface User {
    id: number;
    parish_id: number | null;
    name: string;
    last_name: string;
    email: string;
    role: UserRole;
    is_active: boolean;
    full_name?: string;
    parish?: ParishSummary | null;
    created_at?: string;
    updated_at?: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    path: string;
    first_page_url: string;
    last_page_url: string;
    next_page_url: string | null;
    prev_page_url: string | null;
    links: PaginationLink[];
}

export interface UpcomingEvent {
    id: number;
    event_name: string;
    event_type: string;
    event_date: string;
    parish_id: number | null;
}

export interface DashboardStats {
    total_students: number;
    total_enrollments: number;
    total_parishes: number | null;
    upcoming_events: UpcomingEvent[];
    current_school_year: string;
    user_role: UserRole;
    user_parish: ParishSummary | null;
}

export type EvaluationPeriod = 'parcial_1' | 'parcial_2' | 'final';
export type EvaluationStatus = 'draft' | 'closed';
export type SacramentType = 'primera_comunion' | 'confirmacion';
export type ThresholdStatus =
    | 'no_aprobado'
    | 'recuperacion'
    | 'revision_especial'
    | 'aprobado_automatico';

export interface EvaluationCategory {
    id: number;
    parish_id: number | null;
    name: string;
    weight: number | string;
    description?: string | null;
    is_active: boolean;
    display_name?: string;
    parish?: ParishSummary | null;
    created_at?: string;
    updated_at?: string;
}

export interface EvaluationScore {
    id?: number;
    evaluation_id?: number;
    evaluation_category_id: number;
    score: number | string;
    qualitative_label?: string | null;
    observation?: string | null;
    category?: EvaluationCategory | null;
}

export interface Evaluation {
    id: number;
    parish_id: number;
    student_id: number;
    academic_level_id: number;
    school_year: string;
    period: EvaluationPeriod | string;
    period_label?: string;
    status: EvaluationStatus | string;
    status_label?: string;
    notes?: string | null;
    is_active: boolean;
    weighted_average?: number | null;
    student?: {
        id: number;
        first_name: string;
        last_name: string;
        second_last_name?: string | null;
        full_name?: string;
        parish_id?: number;
    } | null;
    academic_level?: {
        id: number;
        level_name: string;
        level_code: string;
    } | null;
    parish?: ParishSummary | null;
    scores?: EvaluationScore[];
    created_at?: string;
    updated_at?: string;
}

export interface SacramentEligibilityRecord {
    id: number;
    student_id: number;
    parish_id: number;
    sacrament_type: SacramentType | string;
    sacrament_type_label?: string;
    attendance_pct: number | string | null;
    evaluation_pct: number | string;
    overall_pct: number | string;
    threshold_status: ThresholdStatus | string;
    threshold_status_label?: string;
    threshold_color?: string;
    computed_at?: string | null;
    reviewed_by?: number | null;
    review_notes?: string | null;
    is_active: boolean;
    student?: {
        id: number;
        first_name: string;
        last_name: string;
        second_last_name?: string | null;
        full_name?: string;
    } | null;
    parish?: ParishSummary | null;
    reviewer?: {
        id: number;
        name: string;
        last_name: string;
        full_name?: string;
    } | null;
}

export interface FamilyContact {
    id?: number;
    student_id?: number;
    relationship_type: string;
    first_name: string;
    last_name: string;
    phone: string;
    email?: string | null;
    address?: string | null;
    occupation?: string | null;
    is_emergency_contact?: boolean;
    is_primary_contact?: boolean;
    is_active?: boolean;
}

export interface StudentDocument {
    id?: number;
    student_id?: number;
    document_type: string;
    document_number?: string | null;
    issue_date?: string | null;
    expiry_date?: string | null;
    issuing_entity?: string | null;
    file_path?: string | null;
    observation?: string | null;
    is_valid?: boolean;
    is_active?: boolean;
}

export interface Student {
    id: number;
    parish_id: number;
    first_name: string;
    last_name: string;
    second_last_name?: string | null;
    date_of_birth: string;
    gender: 'M' | 'F' | string;
    address?: string | null;
    phone?: string | null;
    email?: string | null;
    baptism_certificate_number?: string | null;
    baptism_date?: string | null;
    baptism_parish?: string | null;
    first_communion_date?: string | null;
    confirmation_date?: string | null;
    photo_path?: string | null;
    qr_code?: string | null;
    is_baptized: boolean;
    is_active: boolean;
    full_name?: string;
    age?: number;
    parish?: ParishSummary | null;
    family_contacts?: FamilyContact[];
    documents?: StudentDocument[];
    enrollments?: Enrollment[];
    created_at?: string;
    updated_at?: string;
}

export interface AcademicLevelSummary {
    id: number;
    level_name: string;
    level_code: string;
}

export type EnrollmentStatus =
    | 'draft'
    | 'pending_payment'
    | 'late_pending'
    | 'active'
    | 'rejected'
    | 'cancelled'
    | 'completed';

export interface Enrollment {
    id: number;
    student_id: number;
    academic_level_id: number;
    parish_id: number;
    school_year_id?: number | null;
    enrollment_date: string;
    school_year: string;
    status: EnrollmentStatus | string;
    status_label?: string;
    observation?: string | null;
    is_active: boolean;
    payment_transaction_id?: number | null;
    late_authorized_by?: number | null;
    late_authorized_at?: string | null;
    student?: Student | null;
    academic_level?: AcademicLevelSummary | null;
    parish?: ParishSummary | null;
    payment_transaction?: {
        id: number;
        receipt_number?: string | null;
        amount?: number | string;
        status?: string;
    } | null;
    late_authorizer?: {
        id: number;
        name: string;
        last_name: string;
        full_name?: string;
    } | null;
    created_at?: string;
    updated_at?: string;
}

export interface LiturgicalEvent {
    id: number;
    parish_id: number;
    event_name: string;
    event_type: string;
    event_date: string;
    start_time?: string | null;
    end_time?: string | null;
    location?: string | null;
    gps_lat?: number | string | null;
    gps_lng?: number | string | null;
    gps_radius_meters?: number | null;
    is_mandatory?: boolean;
    max_attendance_points?: number | string | null;
    description?: string | null;
    responsible_user_id?: number | null;
    groups?: Array<{ id: number; name: string }>;
    catechists?: Array<{ id: number; name: string; last_name: string }>;
    is_recurring: boolean;
    recurrence_pattern?: string | null;
    is_active: boolean;
    parish?: ParishSummary | null;
    responsible_user?: {
        id: number;
        name: string;
        last_name: string;
        full_name?: string;
        role?: UserRole;
    } | null;
    created_at?: string;
    updated_at?: string;
}

export type AttendanceStatus =
    | 'present'
    | 'late'
    | 'absent'
    | 'excused'
    | 'justified';

export interface AttendanceRecord {
    id: number;
    event_id: number;
    student_id: number;
    enrollment_id?: number | null;
    parish_id: number;
    attendance_status: AttendanceStatus | string;
    check_in_time?: string | null;
    check_out_time?: string | null;
    points_earned?: number | string;
    max_points?: number | string;
    recorded_by: number;
    recorded_at?: string | null;
    gps_lat?: number | string | null;
    gps_lng?: number | string | null;
    device_id?: string | null;
    is_verified: boolean;
    justification_reason?: string | null;
    justification_document_path?: string | null;
    justified_by?: number | null;
    justified_at?: string | null;
    is_synced?: boolean;
    is_active: boolean;
    student?: {
        id: number;
        first_name: string;
        last_name: string;
        second_last_name?: string | null;
        full_name?: string;
        parish_id?: number;
        qr_code?: string | null;
    } | null;
    event?: {
        id: number;
        event_name: string;
        event_type?: string;
        event_date: string;
        parish_id?: number;
    } | null;
    recorder?: {
        id: number;
        name: string;
        last_name: string;
        full_name?: string;
    } | null;
    parish?: ParishSummary | null;
    created_at?: string;
    updated_at?: string;
}

export type SacramentCanonicalType = 'bautismo' | 'primera_comunion' | 'confirmacion';

export interface SacramentRecord {
    id: number;
    student_id: number;
    parish_id: number;
    sacrament_type: SacramentCanonicalType | string;
    sacrament_type_label?: string;
    sacrament_date: string;
    church_name?: string | null;
    minister_name?: string | null;
    minister_title?: string | null;
    certificate_number?: string | null;
    is_verified: boolean;
    is_active: boolean;
    student?: Student | null;
    parish?: ParishSummary | null;
    active_certificate?: {
        id: number;
        certificate_folio: string;
        verification_code: string;
        is_cancelled: boolean;
    } | null;
}

export interface FlashMessages {
    success?: string | null;
    error?: string | null;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: AuthUser | null;
    };
    flash: FlashMessages;
    ziggy: Record<string, unknown>;
};
