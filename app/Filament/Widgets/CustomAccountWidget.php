<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget;

class CustomAccountWidget extends AccountWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = -1; // To ensure it's at the very top
}
