<?php

namespace App\Services;

use App\Models\CompanySetting;

class SettingService
{
    public function getAllGrouped(): \Illuminate\Database\Eloquent\Collection
    {
        return CompanySetting::all()->groupBy('group');
    }

    public function update(array $data): void
    {
        foreach ($data as $key => $value) {
            CompanySetting::where('key', $key)->update(['value' => $value]);
        }
    }
}
