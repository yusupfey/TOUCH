<?php

namespace App\Support;

use App\Models\PaymentProof;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class PaymentProofFile
{
    /**
     * Sajikan bukti transfer dari private storage hanya lewat endpoint
     * yang sudah memeriksa kepemilikan/role. Tidak ada URL publik permanen.
     */
    public static function response(PaymentProof $proof): StreamedResponse
    {
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($proof->original_name)) ?: 'bukti-transfer';

        return Storage::disk($proof->disk)->response(
            $proof->path,
            $name,
            [
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline',
        );
    }
}
