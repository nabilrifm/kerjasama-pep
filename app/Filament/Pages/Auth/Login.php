<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getHeading(): string | Htmlable
    {
        return 'Kerja Sama PEP Bandung';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return __('filament-panels::pages/auth/login.heading');
    }
}
