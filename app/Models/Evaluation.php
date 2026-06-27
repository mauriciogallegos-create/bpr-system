<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evaluation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'employee_id',
        'evaluator_id',
        'evaluation_date',
        'period',
        'overall_score',
        'rating',
        'strengths',
        'areas_for_improvement',
        'goals',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'evaluation_date' => 'date',
            'overall_score' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(EvaluationDetail::class);
    }
}
