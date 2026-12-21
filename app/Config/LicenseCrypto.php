<?php


if (!class_exists('LicenseCrypto')) {
    class LicenseCrypto
    {
        const LICENSE_PREFIX = 'NW1.';
        const FILE_PREFIX_LICENSE = 'NWG1:';
        const FILE_PREFIX_ATREST = 'NWMA:';
        const SALT_LICENSE = 'noblewars_core_encryption_v1';
        const SALT_ATREST = 'noblewars_core_at_rest_v1';

        public static function parseLicense(string $token, string $publicKeyPem = '', string $legacySecret = ''): ?array
        {
            $token = trim($token);
            if ($token === '') {
                return null;
            }

            // --- Licença v2 (assimétrica) ---
            if (strpos($token, self::LICENSE_PREFIX) === 0) {
                if ($publicKeyPem === '' || !function_exists('openssl_verify')) {
                    return null;
                }
                $parts = explode('.', $token);
                if (count($parts) !== 3) {
                    return null;
                }
                $payloadJson = self::b64urlDecode($parts[1]);
                $signature   = self::b64urlDecode($parts[2]);
                if ($payloadJson === null || $signature === null) {
                    return null;
                }
                if (openssl_verify($payloadJson, $signature, $publicKeyPem, OPENSSL_ALGO_SHA256) !== 1) {
                    return null;
                }
                $payload = json_decode($payloadJson, true);
                if (!is_array($payload) || empty($payload['d'])) {
                    return null;
                }
                if (!empty($payload['e']) && (int) $payload['e'] < time()) {
                    return null; // expirada
                }
                return $payload;
            }

            // --- Licença v1 (HMAC legacy) ---
            if ($legacySecret === '') {
                return null;
            }
            $decoded = base64_decode($token, true);
            if ($decoded === false || strpos($decoded, ':') === false) {
                return null;
            }
            list($domain, $hash) = explode(':', $decoded, 2);
            $expected = hash_hmac('sha256', $domain, $legacySecret);
            if (!hash_equals($expected, (string) $hash)) {
                return null;
            }
            return ['d' => $domain, 't' => 'legacy', 'legacy' => true];
        }

        /**
         * Assina um payload de licença. USAR APENAS NO SERVIDOR CENTRAL.
         */
        public static function signLicense(array $payload, string $privateKeyPem): ?string
        {
            $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
            if ($json === false) {
                return null;
            }
            $signature = '';
            if (!openssl_sign($json, $signature, $privateKeyPem, OPENSSL_ALGO_SHA256)) {
                return null;
            }
            return self::LICENSE_PREFIX . self::b64urlEncode($json) . '.' . self::b64urlEncode($signature);
        }

        public static function signResponse(string $json, string $privateKeyPem): ?string
        {
            $signature = '';
            if (!openssl_sign($json, $signature, $privateKeyPem, OPENSSL_ALGO_SHA256)) {
                return null;
            }
            return base64_encode($signature);
        }

        public static function verifyResponse(string $json, string $signature, string $publicKeyPem = '', string $legacySecret = ''): bool
        {
            $sig = base64_decode($signature, true);
            if ($sig !== false && $publicKeyPem !== '' && function_exists('openssl_verify')) {
                if (openssl_verify($json, $sig, $publicKeyPem, OPENSSL_ALGO_SHA256) === 1) {
                    return true;
                }
            }
            if ($legacySecret !== '') {
                return hash_equals(hash_hmac('sha256', $json, $legacySecret), $signature);
            }
            return false;
        }

        public static function deriveKey(string $material, string $salt): string
        {
            return hash_hmac('sha256', $material, $salt, true);
        }

        public static function encryptForLicense(string $content, string $licenseMaterial, bool $gcm): string
        {
            $key = self::deriveKey($licenseMaterial, self::SALT_LICENSE);
            if ($gcm) {
                $out = self::gcmEncrypt($content, $key);
                if ($out !== null) {
                    return self::FILE_PREFIX_LICENSE . base64_encode($out);
                }
            }
            $iv = random_bytes(16);
            $ct = @openssl_encrypt($content, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
            if ($ct === false) {
                return '';
            }
            return base64_encode($iv . $ct);
        }

        public static function encryptAtRest(string $content, string $masterKey): string
        {
            $key = self::deriveKey($masterKey, self::SALT_ATREST);
            $out = self::gcmEncrypt($content, $key);
            if ($out === null) {
                return '';
            }
            return self::FILE_PREFIX_ATREST . base64_encode($out);
        }

        public static function decryptFile(string $encrypted, string $licenseMaterial): ?string
        {
            if (strpos($encrypted, self::FILE_PREFIX_ATREST) === 0) {
                $raw = base64_decode(substr($encrypted, strlen(self::FILE_PREFIX_ATREST)), true);
                if ($raw === false) {
                    return null;
                }
                return self::gcmDecrypt($raw, self::deriveKey($licenseMaterial, self::SALT_ATREST));
            }

            if (strpos($encrypted, self::FILE_PREFIX_LICENSE) === 0) {
                $raw = base64_decode(substr($encrypted, strlen(self::FILE_PREFIX_LICENSE)), true);
                if ($raw === false) {
                    return null;
                }
                return self::gcmDecrypt($raw, self::deriveKey($licenseMaterial, self::SALT_LICENSE));
            }

            // Legacy CBC: base64(iv16 . ciphertext)
            $key = self::deriveKey($licenseMaterial, self::SALT_LICENSE);
            $raw = base64_decode($encrypted, true);
            if ($raw === false || strlen($raw) < 17) {
                return null;
            }
            $iv = substr($raw, 0, 16);
            $ct = substr($raw, 16);
            $pt = @openssl_decrypt($ct, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
            return $pt === false ? null : $pt;
        }

        private static function gcmEncrypt(string $content, string $key): ?string
        {
            if (!function_exists('openssl_encrypt')) {
                return null;
            }
            $iv = random_bytes(12);
            $tag = '';
            $ct = @openssl_encrypt($content, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
            if ($ct === false || strlen($tag) !== 16) {
                return null;
            }
            return $iv . $tag . $ct;
        }

        private static function gcmDecrypt(string $raw, string $key): ?string
        {
            if (strlen($raw) < 28) {
                return null;
            }
            $iv  = substr($raw, 0, 12);
            $tag = substr($raw, 12, 16);
            $ct  = substr($raw, 28);
            $pt = @openssl_decrypt($ct, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            return $pt === false ? null : $pt;
        }

        public static function b64urlEncode(string $binary): string
        {
            return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
        }

        public static function b64urlDecode(string $encoded): ?string
        {
            $encoded = strtr($encoded, '-_', '+/');
            $pad = strlen($encoded) % 4;
            if ($pad > 0) {
                $encoded .= str_repeat('=', 4 - $pad);
            }
            $decoded = base64_decode($encoded, true);
            return $decoded === false ? null : $decoded;
        }

        public static function loadKey(string $envName, string $filePath): string
        {
            $env = getenv($envName);
            if ($env !== false && $env !== '') {
                if (strpos($env, '-----BEGIN') !== false) {
                    return $env; // PEM inline
                }
                if (is_file($env)) {
                    return (string) file_get_contents($env);
                }
            }
            if (is_file($filePath)) {
                return (string) file_get_contents($filePath);
            }
            return '';
        }
    }
}
