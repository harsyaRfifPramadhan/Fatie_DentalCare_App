<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Carbon;

/**
 * Aturan jadwal & anti-spam pendaftaran online.
 * Dipisah dari controller agar mudah diuji dan dijelaskan di skripsi.
 */
class OnlineRegistrationGuard
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('clinic.online');
    }

    /** 0812-3456 7890 / +62812... / 62812... → 0812xxxxxxx */
    public static function normalizePhone(string $phone): string
    {
        $d = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($d, '62')) {
            $d = '0' . substr($d, 2);
        }

        return $d;
    }

    /** Nomor HP Indonesia: 08 + 8–11 digit (total 10–13 digit) */
    public static function isValidMobile(string $normalized): bool
    {
        return (bool) preg_match('/^08[1-9]\d{7,10}$/', $normalized);
    }

    public function isOpenDay(Carbon $date): bool
    {
        return ! in_array($date->dayOfWeek, $this->cfg['closed_days'], true);
    }

    /** Semua slot jam pada satu tanggal beserta sisa kuota */
    public function slots(Carbon $date): array
    {
        if (! $this->isOpenDay($date)) {
            return [];
        }
        $booked = Registration::whereDate('visit_date', $date->toDateString())
            ->selectRaw("DATE_FORMAT(visit_time, '%H:%i') as t, COUNT(*) as n")
            ->groupBy('t')->pluck('n', 't');

        $slots = [];
        $t = $date->copy()->setTimeFromTimeString($this->cfg['open']);
        $end = $date->copy()->setTimeFromTimeString($this->cfg['close'])->subMinutes($this->cfg['slot_minutes']);
        $earliest = now()->addMinutes($this->cfg['min_lead_minutes']);

        while ($t <= $end) {
            $key = $t->format('H:i');
            $left = max(0, $this->cfg['slot_capacity'] - (int) ($booked[$key] ?? 0));
            $past = ! $t->gt($earliest);
            $slots[] = ['time' => $key, 'left' => $left, 'past' => $past, 'available' => $left > 0 && ! $past];
            $t->addMinutes($this->cfg['slot_minutes']);
        }

        return $slots;
    }

    public function isSlotAvailable(Carbon $date, string $time): bool
    {
        foreach ($this->slots($date) as $s) {
            if ($s['time'] === $time) {
                return $s['available'];
            }
        }

        return false;
    }

    /** Pesan penolakan bila terindikasi spam/duplikat, null bila aman */
    public function spamReason(string $phoneNormalized, Carbon $date, ?string $ip): ?string
    {
        // 1) satu nomor hanya boleh satu antrean di tanggal yang sama
        $sameDay = Registration::where('phone_normalized', $phoneNormalized)
            ->whereDate('visit_date', $date->toDateString())
            ->where('status', 'menunggu')->exists();
        if ($sameDay) {
            return 'Nomor ini sudah memiliki antrean pada tanggal tersebut. Hubungi klinik bila ingin mengubah jadwal.';
        }

        // 2) batas antrean aktif (belum diperiksa) per nomor
        $pending = Registration::where('phone_normalized', $phoneNormalized)
            ->whereDate('visit_date', '>=', now()->toDateString())
            ->where('status', 'menunggu')->count();
        if ($pending >= $this->cfg['max_pending_per_phone']) {
            return 'Nomor ini sudah memiliki ' . $pending . ' antrean aktif. Selesaikan kunjungan sebelumnya terlebih dahulu.';
        }

        // 3) batas pendaftaran per alamat IP per hari
        if ($ip && Registration::where('ip_address', $ip)->where('source', 'online')
            ->where('created_at', '>=', now()->startOfDay())->count() >= $this->cfg['max_per_ip_per_day']) {
            return 'Terlalu banyak pendaftaran dari perangkat/jaringan ini hari ini. Silakan hubungi klinik via WhatsApp.';
        }

        return null;
    }

    public static function makeBookingCode(Carbon $date): string
    {
        do {
            $code = 'FDC-' . $date->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        } while (Registration::where('booking_code', $code)->exists());

        return $code;
    }
}
