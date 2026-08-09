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
