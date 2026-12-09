<?php

namespace App\Services;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

final class LoginAttemptLimiter
{
    private const PAIR_MAX = 5;
    private const PAIR_SECONDS = 60;

    private const ACCOUNT_MAX = 10;
    private const ACCOUNT_SECONDS = 300;

    private const PERSISTENT_MAX = 15;
    private const PERSISTENT_SECONDS = 900;

    private const IP_MAX = 20;
    private const IP_SECONDS = 60;

    public function isBlocked(
        string $email,
        string $ip
    ): bool {

        foreach ($this->limits($email, $ip) as $limit) {

            if (RateLimiter::tooManyAttempts(
                $limit['key'],
                $limit['max']
            )) {
                return true;
            }
        }

        return false;
    }

    public function recordFailure(
        string $email,
        string $ip
    ): void {

        foreach ($this->limits($email, $ip) as $limit) {

            RateLimiter::hit(
                $limit['key'],
                $limit['seconds']
            );
        }
    }

    public function retryAfter(
        string $email,
        string $ip
    ): int {

        $seconds = 0;

        foreach ($this->limits($email, $ip) as $limit) {

            if (RateLimiter::tooManyAttempts(
                $limit['key'],
                $limit['max']
            )) {

                $seconds = max(
                    $seconds,
                    RateLimiter::availableIn(
                        $limit['key']
                    )
                );
            }
        }

        return $seconds;
    }

    public function clearSuccessfulLogin(
        string $email,
        string $ip
    ): void {

        $keys = $this->keys($email, $ip);

        RateLimiter::clear($keys['pair']);
        RateLimiter::clear($keys['account']);
        RateLimiter::clear($keys['persistent']);

        // Preserve the shared IP failure counter.
    }

    private function limits(
        string $email,
        string $ip
    ): array {

        $keys = $this->keys($email, $ip);

        return [
            [
                'key' => $keys['pair'],
                'max' => self::PAIR_MAX,
                'seconds' => self::PAIR_SECONDS,
            ],
            [
                'key' => $keys['account'],
                'max' => self::ACCOUNT_MAX,
                'seconds' => self::ACCOUNT_SECONDS,
            ],
            [
                'key' => $keys['persistent'],
                'max' => self::PERSISTENT_MAX,
                'seconds' => self::PERSISTENT_SECONDS,
            ],
            [
                'key' => $keys['ip'],
                'max' => self::IP_MAX,
                'seconds' => self::IP_SECONDS,
            ],
        ];
    }

    private function keys(
        string $email,
        string $ip
    ): array {

        $email = Str::lower(trim($email));

        $ip = trim($ip);

        $secret = (string) config('app.key');

        return [
            'pair' => 'auth:login:pair:' .
                hash_hmac(
                    'sha256',
                    $email . '|' . $ip,
                    $secret
                ),

            'account' => 'auth:login:account:' .
                hash_hmac(
                    'sha256',
                    $email,
                    $secret
                ),

            'persistent' => 'auth:login:persistent:' .
                hash_hmac(
                    'sha256',
                    $email,
                    $secret
                ),

            'ip' => 'auth:login:ip:' .
                hash_hmac(
                    'sha256',
                    $ip,
                    $secret
                ),
        ];
    }
}