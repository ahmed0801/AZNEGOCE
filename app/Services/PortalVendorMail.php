<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/** Prévient le vendeur par mail (adresse de notification du portail), sans jamais bloquer la réponse au client. */
class PortalVendorMail
{
    public static function send($settings, $subject, $body)
    {
        $to = trim((string) ($settings->notification_email ?: $settings->email));
        if (!$settings->notify_new_order || $to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) return;
        try {
            dispatch(function () use ($to, $subject, $body) {
                try { \Illuminate\Support\Facades\Mail::raw($body, function ($m) use ($to, $subject) { $m->to($to)->subject($subject); }); }
                catch (\Throwable $e) { Log::channel('single')->warning('portal vendor mail failed: ' . $e->getMessage()); }
            })->afterResponse();
        } catch (\Throwable $e) { }
    }

    /** Prévient le client (adresse de l'utilisateur du portail). */
    public static function toUser($email, $subject, $body)
    {
        if (!filter_var((string) $email, FILTER_VALIDATE_EMAIL)) return;
        try {
            dispatch(function () use ($email, $subject, $body) {
                try { \Illuminate\Support\Facades\Mail::raw($body, function ($m) use ($email, $subject) { $m->to($email)->subject($subject); }); }
                catch (\Throwable $e) { Log::channel('single')->warning('portal user mail failed: ' . $e->getMessage()); }
            })->afterResponse();
        } catch (\Throwable $e) { }
    }
}
