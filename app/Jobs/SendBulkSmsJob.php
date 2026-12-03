<?php

namespace App\Jobs;

use App\Models\SmsSetting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendBulkSmsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $schoolUserId,
        public array $phones,
        public string $message
    ) {}

    public function handle(): void
    {
        $setting = SmsSetting::where('user_id', $this->schoolUserId)->first();
        if (! $setting || ! $setting->is_active || empty($setting->api_token) || empty($this->phones)) {
            return;
        }

        $baseUrl = rtrim($setting->base_url ?: 'https://mobilesms.store', '/');
        $phones = array_values(array_unique(array_filter($this->phones)));

        if (empty($phones)) {
            return;
        }

        try {
            $response = Http::post($baseUrl.'/api/v3/send-sms/bulk', [
                'api_token' => $setting->api_token,
                'sid' => $setting->sid,
                'msisdn' => $phones,
                'sms' => $this->message,
                'batch_csms_id' => uniqid('batch_'),
            ]);

            if (! $response->successful()) {
                Log::warning('Bulk SMS failed', [
                    'school_user_id' => $this->schoolUserId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Bulk SMS exception', [
                'school_user_id' => $this->schoolUserId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
