<?php

class JwtHelper {
    private static $secret_key = 'YOUR_SECRET_KEY_CHANGE_IN_PROD'; // In real app, load from env
    private static $algorithm = 'HS256';

    public static function encode($payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => self::$algorithm]);
        $payload['exp'] = time() + (60 * 60 * 24); // 24 hours expiration
        $payload = json_encode($payload);

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);

        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, self::getSecret(), true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    public static function decode($token) {
        $tokenParts = explode('.', $token);
        if (count($tokenParts) != 3) {
            return null;
        }

        // Verify Signature first using original parts
        $signature = hash_hmac('sha256', $tokenParts[0] . "." . $tokenParts[1], self::getSecret(), true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        if ($base64UrlSignature === $tokenParts[2]) {
            $payloadJson = self::base64UrlDecode($tokenParts[1]);
            $data = json_decode($payloadJson, true);
            
            if (isset($data['exp']) && $data['exp'] < time()) {
                return null; // Expired
            }
            return $data;
        }
        return null;
    }

    private static function base64UrlEncode($text) {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($text)
        );
    }

    private static function base64UrlDecode($text) {
        $remainder = strlen($text) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $text .= str_repeat('=', $padlen);
        }
        return base64_decode(str_replace(['-', '_'], ['+', '/'], $text));
    }

    private static function getSecret() {
        // Try to get from env, else default
        $envSecret = getenv('JWT_SECRET');
        return $envSecret ?: self::$secret_key;
    }
}
?>
