<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionAnalyticsRecord;
use App\Models\ConstructionAnalyticsParty;
use App\Models\ConstructionAnalyticsCash;
use App\Models\ConstructionAnalyticsCrew;
use App\Models\ConstructionAnalyticsSupply;
use App\Models\ConstructionAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Analytics', (string) ConstructionAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Analytics', (string) ConstructionAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Sableforge', (string) ConstructionAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) ConstructionAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Analytics', (string) ConstructionAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sableforge', (string) ConstructionAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
