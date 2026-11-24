<?php

namespace App\Models;

use App\GradingMode;
use Database\Factories\AssessmentTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property GradingMode $grading_mode
 * @property int $sort_order
 */
class AssessmentType extends Model
{
    /** @use HasFactory<AssessmentTypeFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['name', 'slug', 'grading_mode', 'sort_order'];

    /**
     * Get the attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'grading_mode' => GradingMode::class,
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the assessments using this type.
     *
     * @return HasMany<Assessment, $this>
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }
}
