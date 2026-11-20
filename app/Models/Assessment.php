<?php

namespace App\Models;

use Database\Factories\AssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $course_id
 * @property int $assessment_type_id
 * @property string $title
 * @property Carbon|null $due_at
 * @property float|null $score
 * @property float|null $max_score
 * @property bool|null $passed
 * @property bool $include_in_average
 * @property string|null $notes
 * @property Carbon|null $completed_at
 * @property float|null $percentage
 */
class Assessment extends Model
{
    /** @use HasFactory<AssessmentFactory> */
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'user_id',
        'course_id',
        'assessment_type_id',
        'title',
        'due_at',
        'score',
        'max_score',
        'passed',
        'include_in_average',
        'notes',
        'completed_at',
    ];

    /** @var array<int, string> */
    protected $appends = ['percentage'];

    /**
     * Get the attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'score' => 'float',
            'max_score' => 'float',
            'passed' => 'boolean',
            'include_in_average' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the percentage of the maximum score achieved.
     */
    public function getPercentageAttribute(): ?float
    {
        if ($this->score === null || ! $this->max_score) {
            return null;
        }

        return round(($this->score / $this->max_score) * 100, 2);
    }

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
     * Get the course this assessment belongs to.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the type of this assessment.
     *
     * @return BelongsTo<AssessmentType, $this>
     */
    public function assessmentType(): BelongsTo
    {
        return $this->belongsTo(AssessmentType::class);
    }

    /**
     * Get the homework tasks linked to this assessment.
     *
     * @return HasMany<Task>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
