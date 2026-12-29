<?php

namespace App\Support;

class Totp
{
    public static function generateSecret(int $length = 32): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $secret;
    }

    public static function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    public static function generateCode(string $secret, ?int $time = null): string
    {
        if ($time === null) {
            $time = (int) floor(time() / 30);
        }
        $secret = self::base32_decode($secret);
        $timeBytes = self::intToBytes($time);
        $hash = hash_hmac('sha1', $timeBytes, $secret, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $binary = substr($hash, $offset, 4);
        $binary = unpack('N', $binary)[1] & 0x7FFFFFFF;
        return str_pad((string) ($binary % 1000000), 6, '0', STR_PAD_LEFT);
    }

    public static function verifyCode(string $secret, string $code, int $window = 1): bool
    {
        $time = (int) floor(time() / 30);
        $code = trim($code);
        for ($i = -$window; $i <= $window; $i++) {
            if (hash_equals(self::generateCode($secret, $time + $i), $code)) {
                return true;
            }
        }
        return false;
    }

    public static function provisioningUri(string $secret, string $email, string $issuer = 'GyanOrbit'): string
    {
        $encoded = urlencode($issuer.':'.$email);
        return 'otpauth://totp/'.rawurlencode($issuer.':'.$email).'?secret='.urlencode($secret).'&issuer='.urlencode($issuer);
    }

    private static function base32_decode(string $secret): string
    {
        $secret = str_replace('=', '', strtoupper($secret));
        $map = [];
        for ($i = 0; $i < 26; $i++) { $map[chr(65 + $i)] = $i; }
        for ($i = 2; $i <= 7; $i++) { $map[(string) $i] = $i + 24; }
        $bits = '';
        foreach (str_split($secret) as $char) {
            $bits .= str_pad(decbin($map[$char]), 5, '0', STR_PAD_LEFT);
        }
        $bytes = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $chunk = substr($bits, $i, 8);
            if (strlen($chunk) < 8) break;
            $bytes[] = bindec($chunk);
        }
        return pack('C*', ...$bytes);
    }

    private static function intToBytes(int $int): string
    {
        $hex = dechex($int);
        $hex = str_pad($hex, 16, '0', STR_PAD_LEFT);
        return pack('H*', $hex);
    }
}
