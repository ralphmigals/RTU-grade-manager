export type Semester = {
    id: number;
    name: string;
    starts_on: string;
    ends_on: string;
    is_active: boolean;
};

export type Course = {
    id: number;
    code: string;
    name: string;
    credits: number;
    color: string;
    description?: string | null;
    semester?: Semester | null;
    semester_id?: number | null;
    assessments_count?: number;
    tasks_count?: number;
    pivot?: {
        planned_credits: number;
        status: string;
    };
};

export type GradingMode = 'points' | 'pass_fail';

export type AssessmentType = {
    id: number;
    name: string;
    slug: string;
    grading_mode: GradingMode;
    sort_order?: number;
    assessments_count?: number;
};

export type Assessment = {
    id: number;
    title: string;
    due_at: string | null;
    score: number | null;
    max_score: number | null;
    percentage: number | null;
    passed: boolean | null;
    include_in_average: boolean;
    notes?: string | null;
    completed_at?: string | null;
    course: Course;
    assessment_type: AssessmentType;
};

export type TaskStatus = 'todo' | 'in_progress' | 'done';
export type TaskPriority = 'low' | 'medium' | 'high';

export type Task = {
    id: number;
    title: string;
    description?: string | null;
    due_at: string | null;
    status: TaskStatus;
    priority: TaskPriority;
    course: Course;
    assessment?: Assessment | null;
};

export type StudyPlan = {
    id: number;
    name: string;
    semester?: Semester | null;
    semester_id?: number | null;
    courses: Course[];
};

export type CalendarSourceType = 'ics' | 'apple' | 'google';

export type CalendarSource = {
    id: number;
    name: string;
    source_type: CalendarSourceType;
    imported_at: string | null;
};

export type CalendarEvent = {
    id: number;
    title: string;
    description?: string | null;
    location?: string | null;
    starts_at: string;
    ends_at: string;
    all_day: boolean;
    calendar_source?: CalendarSource | null;
    course?: Course | null;
};

export type StatisticsGroup = {
    label: string;
    count: number;
    average: number;
};

export type StatisticsSummary = {
    total: number;
    graded: number;
    average: number | null;
    weighted_average: number | null;
    passed: number;
    failed: number;
    pending: number;
    excluded: number;
    by_type: StatisticsGroup[];
    by_course: StatisticsGroup[];
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
    links: Array<{ url: string | null; label: string; active: boolean }>;
};
