<?php

namespace App\Filament\DeskWidgets;

use App\Models\FranchiseFoodManagerRecord;
use App\Models\FranchiseFoodManagerParty;
use App\Models\FranchiseFoodManagerCash;
use App\Models\FranchiseFoodManagerCrew;
use App\Models\FranchiseFoodManagerSupply;
use App\Models\FranchiseFoodManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Franchise Food Manager', (string) FranchiseFoodManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Franchise Food Manager', (string) FranchiseFoodManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindreddesk', (string) FranchiseFoodManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) FranchiseFoodManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Franchise Food Manager', (string) FranchiseFoodManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindreddesk', (string) FranchiseFoodManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
