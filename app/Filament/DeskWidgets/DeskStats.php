<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleOrderManagerRecord;
use App\Models\WholesaleOrderManagerParty;
use App\Models\WholesaleOrderManagerCash;
use App\Models\WholesaleOrderManagerCrew;
use App\Models\WholesaleOrderManagerSupply;
use App\Models\WholesaleOrderManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Order Manager', (string) WholesaleOrderManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Order Manager', (string) WholesaleOrderManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmbarn', (string) WholesaleOrderManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) WholesaleOrderManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Order Manager', (string) WholesaleOrderManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmbarn', (string) WholesaleOrderManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
