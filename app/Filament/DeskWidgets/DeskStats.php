<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProductionSchedulerRecord;
use App\Models\ProductionSchedulerParty;
use App\Models\ProductionSchedulerCash;
use App\Models\ProductionSchedulerCrew;
use App\Models\ProductionSchedulerSupply;
use App\Models\ProductionSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Production Scheduler', (string) ProductionSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Production Scheduler', (string) ProductionSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Summithouse', (string) ProductionSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) ProductionSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Production Scheduler', (string) ProductionSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summithouse', (string) ProductionSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
