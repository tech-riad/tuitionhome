<?php

namespace App\Services;

use App\Models\DeskNumber;
use App\Models\EmployeeAllowedIp;
use App\Models\EmployeeLoginSecuritySetting;

class EmployeeLoginSecurity
{
    public function allows($userAgent, $ip)
    {
        $settings = EmployeeLoginSecuritySetting::first();
        $userAgentEnabled = $settings ? $settings->user_agent_enabled : true;
        $ipEnabled = $settings ? $settings->ip_enabled : false;

        if ($userAgentEnabled && !DeskNumber::where('user_agent', $userAgent)->exists()) {
            return false;
        }

        if ($ipEnabled && !$this->isAllowedIp($ip)) {
            return false;
        }

        return true;
    }

    public function normalizeIp($ip)
    {
        if (!is_string($ip) || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return null;
        }

        $packedIp = inet_pton($ip);
        if ($packedIp === false) {
            return null;
        }

        if (strlen($packedIp) === 16 && substr($packedIp, 0, 12) === hex2bin('00000000000000000000ffff')) {
            $packedIp = substr($packedIp, 12);
        }

        return inet_ntop($packedIp);
    }

    private function isAllowedIp($ip)
    {
        $normalizedIp = $this->normalizeIp($ip);
        if ($normalizedIp === null) {
            return false;
        }

        foreach (EmployeeAllowedIp::pluck('ip_address') as $allowedIp) {
            if ($this->normalizeIp($allowedIp) === $normalizedIp) {
                return true;
            }
        }

        return false;
    }
}
