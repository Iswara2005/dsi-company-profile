<?php

namespace App\Listeners;

use App\Enums\ActivityAction;
use App\Helpers\ActivityContextHelper;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Auth\Authenticatable;

// Login/logout bukan event model, jadi tidak bisa ditangkap trait LogsActivity.
// Nama method sengaja tidak diawali "handle" agar tidak terdaftar dobel oleh auto-discovery Laravel
// (listener ini didaftarkan manual di AppServiceProvider).
class LogAuthActivity
{
    public function onLogin(Login $event): void
    {
        $this->record($event->user, ActivityAction::Login);
    }

    public function onLogout(Logout $event): void
    {
        $this->record($event->user, ActivityAction::Logout);
    }

    private function record(?Authenticatable $user, ActivityAction $action): void
    {
        if (! $user instanceof User) {
            return;
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'subject_type' => User::class,
            'subject_id' => $user->id,
            ...ActivityContextHelper::fromRequest(),
        ]);
    }
}
