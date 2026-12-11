<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'month', 'paid_on', 'marked_by'])]
class Payment extends Model
{
    protected function casts(): array
    {
        return [
            'paid_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public static function monthOf(CarbonInterface $date): string
    {
        return $date->format('Y-m');
    }

    public static function currentMonth(): string
    {
        return static::monthOf(now());
    }
}
