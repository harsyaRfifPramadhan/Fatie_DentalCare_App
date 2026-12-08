<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'patient_id', 'admin_id', 'visit_date', 'visit_time', 'complaint', 'complaint_clean',
        'predicted_diagnosis', 'confidence', 'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'confidence' => 'float',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function getTimeLabelAttribute(): string
    {
        return substr((string) $this->visit_time, 0, 5);
    }

    public function isDone(): bool
    {
        return $this->status === 'selesai';
    }
}
