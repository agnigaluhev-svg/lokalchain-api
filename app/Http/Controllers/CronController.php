<?php

namespace App\Http\Controllers;

use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CronController extends Controller
{
    /**
     * Dipanggil oleh scheduler eksternal (GitHub Actions / Vercel Cron)
     * untuk menjalankan pengecekan kurs tiap 6 jam di lingkungan serverless.
     */
    public function rates(Request $request, ExchangeRateService $exchangeRateService)
    {
        $secret = (string) config('services.cron.secret', '');
        $provided = (string) $request->bearerToken();

        if ($secret === '' || $provided === '' || !hash_equals($secret, $provided)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        try {
            $log = $exchangeRateService->checkAndLogRate();
        } catch (\Throwable $e) {
            Log::error('Cron rates:check gagal', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data kurs.',
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kurs berhasil diperbarui.',
            'data' => [
                'rate' => $log->rate,
                'status' => $log->status,
                'change_percent' => $log->change_percent,
                'checked_at' => $log->checked_at,
            ],
        ]);
    }
}
