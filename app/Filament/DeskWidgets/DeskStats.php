<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalTransportRecord;
use App\Models\ClientPortalTransportParty;
use App\Models\ClientPortalTransportCash;
use App\Models\ClientPortalTransportCrew;
use App\Models\ClientPortalTransportSupply;
use App\Models\ClientPortalTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Transport', (string) ClientPortalTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Transport', (string) ClientPortalTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenline', (string) ClientPortalTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) ClientPortalTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Transport', (string) ClientPortalTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenline', (string) ClientPortalTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
