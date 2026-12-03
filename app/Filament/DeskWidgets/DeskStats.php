<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailChainExtraRecord;
use App\Models\RetailChainExtraParty;
use App\Models\RetailChainExtraCash;
use App\Models\RetailChainExtraCrew;
use App\Models\RetailChainExtraSupply;
use App\Models\RetailChainExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Chain Extra', (string) RetailChainExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Chain Extra', (string) RetailChainExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Harborpoint', (string) RetailChainExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) RetailChainExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Chain Extra', (string) RetailChainExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harborpoint', (string) RetailChainExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
