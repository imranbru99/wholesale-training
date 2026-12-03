<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleTrainingRecord;
use App\Models\WholesaleTrainingParty;
use App\Models\WholesaleTrainingCash;
use App\Models\WholesaleTrainingCrew;
use App\Models\WholesaleTrainingSupply;
use App\Models\WholesaleTrainingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Training', (string) WholesaleTrainingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Training', (string) WholesaleTrainingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverdock', (string) WholesaleTrainingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) WholesaleTrainingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Training', (string) WholesaleTrainingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverdock', (string) WholesaleTrainingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
