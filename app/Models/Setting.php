<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    /**
     * Get setting value by key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }

            $setting = self::where('key', $key)->first();
            if (!$setting) {
                return $default;
            }

            return self::castValue($setting->value, $setting->type);
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Set setting value by key.
     */
    public static function set(string $key, mixed $value, ?string $type = null): self
    {
        if ($type === null) {
            if (is_bool($value)) {
                $type = 'boolean';
            } elseif (is_int($value) || is_float($value)) {
                $type = 'numeric';
            } elseif (is_array($value) || is_object($value)) {
                $type = 'json';
            } else {
                $type = 'string';
            }
        }

        $serializedValue = ($type === 'json' || is_array($value) || is_object($value))
            ? json_encode($value, JSON_UNESCAPED_UNICODE)
            : (string) $value;

        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $serializedValue, 'type' => $type]
        );
    }

    /**
     * Cast raw database string to target PHP type.
     */
    protected static function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'numeric', 'integer' => is_numeric($value) ? (int) $value : (float) $value,
            'json', 'array' => json_decode($value, true) ?: [],
            default => $value,
        };
    }

    /**
     * Get standard default operational hours schedule.
     */
    public static function getDefaultOperationalHours(): array
    {
        return [
            ['day' => 'Senin', 'day_index' => 1, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Selasa', 'day_index' => 2, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Rabu', 'day_index' => 3, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Kamis', 'day_index' => 4, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Jumat', 'day_index' => 5, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Sabtu', 'day_index' => 6, 'open_time' => '09:00', 'close_time' => '19:00', 'is_open' => true, 'hours_display' => '09.00–19.00'],
            ['day' => 'Minggu', 'day_index' => 0, 'open_time' => '00:00', 'close_time' => '00:00', 'is_open' => false, 'hours_display' => 'Tutup'],
        ];
    }

    /**
     * Get standard default services list.
     */
    public static function getDefaultServices(): array
    {
        return [
            [
                'id' => 'shop',
                'name' => 'Belanja di Toko',
                'description' => 'Pelanggan dapat datang langsung ke Agency Herbal dan memilih produk herbal yang Anda butuhkan secara leluasa.',
                'icon' => '🛍️',
                'is_active' => true,
            ],
            [
                'id' => 'pickup',
                'name' => 'Pesan & Ambil di Toko',
                'description' => 'Pelanggan dapat melakukan pemesanan melalui website kemudian mengambil pesanannya langsung di toko tanpa perlu antre.',
                'icon' => '📦',
                'is_active' => true,
            ],
            [
                'id' => 'delivery',
                'name' => 'Pesan Antar',
                'description' => 'Pelanggan dapat melakukan pemesanan produk secara online dan nikmati layanan pengantaran pesanan sampai ke alamat Anda.',
                'icon' => '🚚',
                'is_active' => true,
            ],
        ];
    }

    /**
     * Format phone number to clean display e.g. 0878-6118-3548.
     */
    public static function formatPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        if (strlen($digits) >= 11) {
            return substr($digits, 0, 4) . '-' . substr($digits, 4, 4) . '-' . substr($digits, 8);
        } elseif (strlen($digits) >= 10) {
            return substr($digits, 0, 4) . '-' . substr($digits, 4, 3) . '-' . substr($digits, 7);
        }

        return $phone;
    }

    /**
     * Format phone number to international wa.me target (62...).
     */
    public static function formatWhatsAppUrl(string $phone, string $message = 'Halo Agency Herbal, saya ingin bertanya mengenai produk yang tersedia.'): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
    }

    /**
     * Get complete consolidated store information.
     */
    public static function getStoreInformation(): array
    {
        $name = self::get('store_name', 'Agency Herbal');
        $tagline = self::get('store_tagline', 'Herbal Alami & Terpercaya');
        $phone = self::get('whatsapp_number', '087861183548');
        $address = self::get('store_address', 'Jl. Herbal Alami No. 1, Jakarta, Indonesia');
        $mapsUrl = self::get('google_maps_url', 'https://maps.app.goo.gl/53hH7WJtpQim59wA7');
        $statusMode = self::get('store_status_override', Cache::get('store_status_override', 'auto'));

        $scheduleData = self::get('operational_hours', self::getDefaultOperationalHours());
        $servicesData = self::get('services', self::getDefaultServices());

        // Calculate dynamic open/closed status in Asia/Jakarta timezone
        $now = Carbon::now('Asia/Jakarta');
        $dayOfWeek = $now->dayOfWeek; // 0 = Minggu, 1 = Senin, ..., 6 = Sabtu
        $currentTime = $now->format('H:i');

        // Find today's schedule
        $todaySchedule = null;
        $scheduleList = [];

        foreach ($scheduleData as $item) {
            $itemDayIndex = $item['day_index'] ?? match (strtolower($item['day'] ?? '')) {
                'senin', 'monday' => 1,
                'selasa', 'tuesday' => 2,
                'rabu', 'wednesday' => 3,
                'kamis', 'thursday' => 4,
                'jumat', 'friday' => 5,
                'sabtu', 'saturday' => 6,
                'minggu', 'sunday' => 0,
                default => -1,
            };

            $isToday = ($itemDayIndex === $dayOfWeek);
            $isOpenDay = (bool) ($item['is_open'] ?? true);
            $openTime = $item['open_time'] ?? '09:00';
            $closeTime = $item['close_time'] ?? '19:00';
            
            $hoursDisplay = $item['hours_display'] ?? ($isOpenDay ? str_replace(':', '.', $openTime) . '–' . str_replace(':', '.', $closeTime) : 'Tutup');

            $entry = [
                'day' => $item['day'] ?? 'Hari',
                'day_index' => $itemDayIndex,
                'open_time' => $openTime,
                'close_time' => $closeTime,
                'hours' => $hoursDisplay,
                'hours_display' => $hoursDisplay,
                'is_open' => $isOpenDay,
                'is_open_day' => $isOpenDay,
                'is_today' => $isToday,
            ];

            if ($isToday) {
                $todaySchedule = $entry;
            }

            $scheduleList[] = $entry;
        }

        $isScheduledOpen = false;
        if ($todaySchedule && $todaySchedule['is_open_day']) {
            $isScheduledOpen = ($currentTime >= $todaySchedule['open_time'] && $currentTime < $todaySchedule['close_time']);
        }

        if ($statusMode === 'open') {
            $isOpen = true;
            $modeLabel = 'manual_open';
            $statusLabel = 'Buka (Manual Admin)';
        } elseif ($statusMode === 'closed') {
            $isOpen = false;
            $modeLabel = 'manual_closed';
            $statusLabel = 'Tutup (Manual Admin)';
        } else {
            $isOpen = $isScheduledOpen;
            $modeLabel = 'auto';
            $statusLabel = $isOpen ? 'Buka (Sesuai Jadwal)' : 'Tutup (Di Luar Jam Operasional)';
        }

        $whatsappFormatted = self::formatPhoneNumber($phone);
        $whatsappUrl = self::formatWhatsAppUrl($phone);

        return [
            'name' => $name,
            'store_name' => $name,
            'tagline' => $tagline,
            'phone' => $phone,
            'whatsapp' => $phone,
            'whatsapp_number' => $phone,
            'whatsapp_formatted' => $whatsappFormatted,
            'whatsapp_url' => $whatsappUrl,
            'address' => $address,
            'store_address' => $address,
            'maps_url' => $mapsUrl,
            'google_maps_url' => $mapsUrl,
            'status_mode' => $statusMode,
            'mode' => $modeLabel,
            'override' => $statusMode,
            'is_open' => $isOpen,
            'status_label' => $statusLabel,
            'is_scheduled_open' => $isScheduledOpen,
            'timezone' => 'Asia/Jakarta',
            'current_time' => $now->format('Y-m-d H:i:s'),
            'schedule' => $scheduleList,
            'operational_hours' => $scheduleList,
            'services' => $servicesData,
        ];
    }

    /**
     * Update store information from API request payload.
     */
    public static function updateStoreInformation(array $data): array
    {
        // 1. Store Name
        if (isset($data['name']) || isset($data['store_name'])) {
            self::set('store_name', $data['name'] ?? $data['store_name'], 'string');
        }

        // 2. Tagline
        if (isset($data['tagline']) || isset($data['store_tagline'])) {
            self::set('store_tagline', $data['tagline'] ?? $data['store_tagline'], 'string');
        }

        // 3. WhatsApp / Phone
        if (isset($data['phone']) || isset($data['whatsapp']) || isset($data['whatsapp_number'])) {
            $phone = $data['phone'] ?? $data['whatsapp'] ?? $data['whatsapp_number'];
            self::set('whatsapp_number', $phone, 'string');
        }

        // 4. Address
        if (isset($data['address']) || isset($data['store_address'])) {
            self::set('store_address', $data['address'] ?? $data['store_address'], 'string');
        }

        // 5. Google Maps URL
        if (isset($data['maps_url']) || isset($data['google_maps_url'])) {
            self::set('google_maps_url', $data['maps_url'] ?? $data['google_maps_url'], 'string');
        }

        // 6. Store Status Mode (auto, open, closed)
        if (isset($data['status_mode']) || isset($data['mode']) || isset($data['status']) || isset($data['override'])) {
            $mode = $data['status_mode'] ?? $data['mode'] ?? $data['status'] ?? $data['override'];
            if (in_array($mode, ['auto', 'open', 'closed'])) {
                self::set('store_status_override', $mode, 'string');
                if ($mode === 'auto') {
                    Cache::forget('store_status_override');
                } else {
                    Cache::forever('store_status_override', $mode);
                }
            }
        }

        // 7. Operational Hours / Schedule
        if (isset($data['operational_hours']) || isset($data['schedule'])) {
            $schedule = $data['operational_hours'] ?? $data['schedule'];
            if (is_array($schedule)) {
                self::set('operational_hours', $schedule, 'json');
            }
        }

        // 8. Services
        if (isset($data['services']) && is_array($data['services'])) {
            self::set('services', $data['services'], 'json');
        }

        return self::getStoreInformation();
    }
}
