<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecord extends Model
{
    protected $fillable = ['registration_id', 'doctor_id', 'final_action', 'doctor_notes'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /** Apakah diagnosa awal Naive Bayes sama dengan tindakan final dokter */
    public function getIsMatchAttribute(): bool
    {
        return $this->registration && $this->registration->predicted_diagnosis === $this->final_action;
    }
}
