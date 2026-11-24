<?php

namespace App\Models;

use Database\Factories\StudyPlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $semester_id
 * @property string $name
 */
class StudyPlan extends Model
{
    /** @use HasFactory<StudyPlanFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['user_id', 'semester_id', 'name'];

    /**
     * Get the owning student.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the semester of this study plan.
     *
     * @return BelongsTo<Semester, $this>
     */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Get the pivot rows of this study plan.
     *
     * @return HasMany<StudyPlanCourse, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(StudyPlanCourse::class);
    }

    /**
     * Get the courses included in this study plan.
     *
     * @return BelongsToMany<Course, $this>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'study_plan_courses')
            ->withPivot(['planned_credits', 'status'])
            ->withTimestamps();
    }
}
