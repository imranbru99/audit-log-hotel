<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogHotelRecord;
use App\Models\AuditLogHotelParty;
use App\Models\AuditLogHotelCash;
use App\Models\AuditLogHotelCrew;
use App\Models\AuditLogHotelSupply;
use App\Models\AuditLogHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Hotel', (string) AuditLogHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Hotel', (string) AuditLogHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Junipermill', (string) AuditLogHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) AuditLogHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Hotel', (string) AuditLogHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Junipermill', (string) AuditLogHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
