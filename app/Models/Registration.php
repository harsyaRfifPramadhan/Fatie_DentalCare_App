<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'patient_id', 'admin_id', 'source', 'booking_code', 'phone_normalized', 'ip_address',
        'verified_at', 'verified_by', 'visit_date', 'visit_time', 'complaint', 'complaint_clean',
        'predicted_diagnosis', 'confidence', 'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'confidence' => 'float',
        'verified_at' => 'datetime',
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

    public function isOnline(): bool
    {
        return $this->source === 'online';
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    /** Tautan WhatsApp ke pasien untuk konfirmasi jadwal */
    public function getPatientWhatsappUrlAttribute(): string
    {
        $d = preg_replace('/\D+/', '', (string) ($this->phone_normalized ?: $this->patient?->phone));
        $d = str_starts_with($d, '0') ? '62' . substr($d, 1) : $d;
        $msg = "Halo {$this->patient?->name}, kami dari " . config('clinic.name') . '. Mohon konfirmasi kunjungan Anda pada '
            . $this->visit_date?->translatedFormat('l, d F Y') . " pukul {$this->time_label}"
            . ($this->booking_code ? " (kode {$this->booking_code})" : '') . '. Balas YA untuk konfirmasi. Terima kasih.';

        return 'https://wa.me/' . $d . '?text=' . rawurlencode($msg);
    }
}
