<?php

namespace App\Filament\DeskWidgets;

use App\Models\TrainingTrackerEducationRecord;
use App\Models\TrainingTrackerEducationParty;
use App\Models\TrainingTrackerEducationCash;
use App\Models\TrainingTrackerEducationCrew;
use App\Models\TrainingTrackerEducationSupply;
use App\Models\TrainingTrackerEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Training Tracker Education', (string) TrainingTrackerEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Training Tracker Education', (string) TrainingTrackerEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverroom', (string) TrainingTrackerEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) TrainingTrackerEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Training Tracker Education', (string) TrainingTrackerEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverroom', (string) TrainingTrackerEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
