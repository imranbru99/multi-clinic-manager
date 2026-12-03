<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiClinicManagerRecord;
use App\Models\MultiClinicManagerParty;
use App\Models\MultiClinicManagerCash;
use App\Models\MultiClinicManagerCrew;
use App\Models\MultiClinicManagerSupply;
use App\Models\MultiClinicManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Clinic Manager', (string) MultiClinicManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Clinic Manager', (string) MultiClinicManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowyard', (string) MultiClinicManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) MultiClinicManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Clinic Manager', (string) MultiClinicManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowyard', (string) MultiClinicManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
