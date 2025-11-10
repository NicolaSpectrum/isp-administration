<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    // No queremos que aparezca en navegación:
    protected static ?string $navigationIcon  = null;
    protected static ?string $navigationLabel = null;
    protected static ?string $navigationGroup = null;
    // Vista blade que se creó por el artisan (resources/views/filament/pages/dashboard.blade.php)
    protected static string $view = 'filament.pages.dashboard';

}
