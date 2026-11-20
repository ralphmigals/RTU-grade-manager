<?php

namespace App\Models;

use Database\Factories\StudyPlanCourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $study_plan_id
 * @property int $course_id
 * @property int $planned_credits
 * @property string $status
 */
class StudyPlanCourse extends Model
{
    /** @use HasFactory<StudyPlanCourseFactory> */
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['study_plan_id', 'course_id', 'planned_credits', 'status'];

    /**
     * Get the attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['planned_credits' => 'integer'];
    }

    /**
     * Get the study plan.
     *
     * @return BelongsTo<StudyPlan, $this>
     */
    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class);
    }

    /**
     * Get the course.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
