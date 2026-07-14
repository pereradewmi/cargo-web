<?php

namespace App\Services;

class Mailer {



    public static function sendMail($from, $to, $cc, $subject, $body, $attachments = []) {

        $payload = [
            'from' => $from,
            'to' => $to,
            'cc' => $cc,
            'subject' => $subject,
            'body' => $body,
            'messageId' => 'MSG-' . uniqid(), // Assuming a unique messageId,
            'attachments' => $attachments,
        ];

        $headers = [
            'cargo-auth-webhook: ' . env('EXT_MAIL_API_KEY'),
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, env('EXT_MAIL_URL').'/cargo-push-mails');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            // Log error or handle failure
            return null;
        }

        return json_decode($response, true);
    }


}