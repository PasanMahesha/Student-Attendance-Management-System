<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['batch_id', 'name', 'email', 'contact_no', 'address'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            $student->qr_token ??= (string) Str::uuid();
        });
    }

    /**
     * @return HasMany<Attendance, $this>
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return BelongsTo<Batch, $this>
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Adds an `is_paid` attribute: whether the student has paid for the current month.
     *
     * @param  Builder<Student>  $query
     */
    public function scopeWithPaidStatus(Builder $query): void
    {
        $query->withExists(['payments as is_paid' => fn (Builder $q) => $q->where('month', Payment::currentMonth())]);
    }

    /**
     * Name + email must be unique (case-insensitive); the same email may be
     * shared by students with different names.
     */
    public static function duplicateExists(string $name, string $email, ?int $ignoreId = null): bool
    {
        return static::query()
            ->whereRaw('lower(name) = ?', [mb_strtolower(trim($name))])
            ->whereRaw('lower(email) = ?', [mb_strtolower(trim($email))])
            ->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))
            ->exists();
    }

    public function hasPaidFor(string $month): bool
    {
        return $this->payments()->where('month', $month)->exists();
    }

    public function isPaid(): bool
    {
        return (bool) ($this->is_paid ?? $this->hasPaidFor(Payment::currentMonth()));
    }
}
