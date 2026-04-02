<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminLoginLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'browser',
        'device',
        'platform',
        'location',
        'login_at',
        'logout_at',
        'session_duration',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedDurationAttribute()
    {
        if (!$this->session_duration) {
            return 'Active';
        }

        if ($this->session_duration < 60) {
            return "{$this->session_duration} min";
        }

        $hours = floor($this->session_duration / 60);
        $minutes = $this->session_duration % 60;

        return "{$hours}h {$minutes}m";
    }

    public static function parseUserAgent($userAgent)
    {
        $info = [
            'browser' => 'Unknown',
            'device' => 'Desktop',
            'platform' => 'Unknown',
        ];

        // Detect device
        if (preg_match('/(mobile|android|iphone|ipad|tablet)/i', $userAgent)) {
            $info['device'] = 'Mobile';
        } elseif (preg_match('/tablet|ipad/i', $userAgent)) {
            $info['device'] = 'Tablet';
        }

        // Detect browser
        if (preg_match('/Chrome\/([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Chrome ' . $matches[1];
        } elseif (preg_match('/Firefox\/([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Firefox ' . $matches[1];
        } elseif (preg_match('/Safari\/([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Safari ' . $matches[1];
        } elseif (preg_match('/MSIE ([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Internet Explorer ' . $matches[1];
        } elseif (preg_match('/Trident\/([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Internet Explorer 11';
        } elseif (preg_match('/Edge\/([0-9.]+)/i', $userAgent, $matches)) {
            $info['browser'] = 'Edge ' . $matches[1];
        }

        // Detect platform
        if (preg_match('/Windows NT ([0-9.]+)/i', $userAgent, $matches)) {
            $version = $matches[1];
            $platforms = [
                '10.0' => 'Windows 10/11',
                '6.3' => 'Windows 8.1',
                '6.2' => 'Windows 8',
                '6.1' => 'Windows 7',
            ];
            $info['platform'] = $platforms[$version] ?? 'Windows';
        } elseif (preg_match('/Mac OS X ([0-9_]+)/i', $userAgent, $matches)) {
            $info['platform'] = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $info['platform'] = 'Linux';
        } elseif (preg_match('/Android ([0-9.]+)/i', $userAgent, $matches)) {
            $info['platform'] = 'Android ' . $matches[1];
        } elseif (preg_match('/iPhone OS ([0-9_]+)/i', $userAgent, $matches)) {
            $info['platform'] = 'iOS';
        }

        return $info;
    }

    public static function getLocationFromIP($ip)
    {
        // Local database or simple geolocation
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return 'Localhost';
        }

        // You can integrate with ipapi.co or similar services
        try {
            $response = @file_get_contents("http://ip-api.com/json/{$ip}");
            if ($response) {
                $data = json_decode($response, true);
                if ($data && isset($data['city'])) {
                    return $data['city'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            // Fallback to IP only
        }

        return $ip;
    }
}
