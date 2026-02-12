<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Pages\Auth\Login as BaseLogin;

class CustomLogin extends BaseLogin
{
    public function getTitle(): string
    {
        return 'Jade HydroCMMS Live';
    }
}
