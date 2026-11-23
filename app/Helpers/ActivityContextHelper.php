<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class ActivityContextHelper
{
    /**
     * Alamat IP dan perangkat pelaku, dipakai trait LogsActivity dan listener login/logout.
     *
     * @return array{ip_address: ?string, user_agent: ?string}
     */
    public static function fromRequest(): array
    {
        $request = request();
        $agent = $request->userAgent();

        return [
            'ip_address' => $request->ip(),
            'user_agent' => $agent ? Str::limit($agent, 500, '') : null,
        ];
    }
}
