<?php
namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Throwable;

class FallbackMailer
{
    public static function send($to, $mailable)
    {
        try {
            
            Mail::mailer('smtp')->to($to)->send($mailable);
        
        } catch (Throwable $e) {
           
            \Log::error('Primary mailer failed: ' . $e->getMessage());
            try {
                Mail::mailer('fallback_smtp')->to($to)->send($mailable);
            } catch (Throwable $fallbackException) {
                \Log::error('Fallback mailer failed: ' . $fallbackException->getMessage());
            }
        }
    }
}
