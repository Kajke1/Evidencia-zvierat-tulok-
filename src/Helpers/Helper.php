<?php

declare(strict_types=1);

namespace App\Helpers;


final class Helper
{

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    
    public static function verifyCsrf(string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    
    public static function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    public static function formatAge(int $years, int $months): string
    {
        if ($years === 0 && $months === 0) {
            return 'Neznámy vek';
        }
        $parts = [];
        if ($years > 0) {
            $parts[] = $years . ' ' . self::pluralSk($years, 'rok', 'roky', 'rokov');
        }
        if ($months > 0) {
            $parts[] = $months . ' ' . self::pluralSk($months, 'mesiac', 'mesiace', 'mesiacov');
        }
        return implode(', ', $parts);
    }

    private static function pluralSk(int $n, string $one, string $few, string $many): string
    {
        if ($n === 1) return $one;
        if ($n >= 2 && $n <= 4) return $few;
        return $many;
    }

     public static function genderLabel(string $gender): string
    {
        return match($gender) {
            'male'   => 'Samec',
            'female' => 'Samica',
            default  => 'Neznáme',
        };
    }

    
    public static function sizeLabel(string $size): string
    {
        return match($size) {
            'small'  => 'Malý',
            'medium' => 'Stredný',
            'large'  => 'Veľký',
            'xlarge' => 'Veľmi veľký',
            default  => $size,
        };
    }

 
    public static function statusLabel(string $status): string
    {
        return match($status) {
            'available'  => 'Dostupný',
            'adopted'    => 'Adoptovaný',
            'reserved'   => 'Rezervovaný',
            'quarantine' => 'Karanténa',
            default      => $status,
        };
    }

    public static function statusClass(string $status): string
    {
        return match($status) {
            'available'  => 'badge-available',
            'adopted'    => 'badge-adopted',
            'reserved'   => 'badge-reserved',
            'quarantine' => 'badge-quarantine',
            default      => 'badge-default',
        };
    }

    public static function healthLabel(string $status): string
    {
        return match($status) {
            'healthy'       => 'Zdravý',
            'sick'          => 'Chorý',
            'recovering'    => 'Zotavuje sa',
            'special_needs' => 'Špeciálne potreby',
            default         => $status,
        };
    }

    public static function adoptionStatusLabel(string $status): string
    {
        return match($status) {
            'pending'   => 'Čaká na vybavenie',
            'approved'  => 'Schválená',
            'rejected'  => 'Zamietnutá',
            'completed' => 'Dokončená',
            default     => $status,
        };
    }

 
    public static function formatDate(string $date): string
    {
        $ts = strtotime($date);
        return $ts ? date('d.m.Y', $ts) : $date;
    }

 
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function baseUrl(string $path = ''): string
    {
        $base = rtrim($_ENV['APP_URL'] ?? '/utulok/public', '/');
        return $base . '/' . ltrim($path, '/');
    }
}
