<?php

namespace App\Repositories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Collection;

class TrainingRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return Training::class;
    }

    public function getByStatus(string $status): Collection
    {
        return $this->model
            ->withCount('employees')
            ->where('status', $status)
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function getUpcomingTrainings(): Collection
    {
        return $this->model
            ->withCount('employees')
            ->where('start_date', '>=', today())
            ->where('status', 'planned')
            ->orderBy('start_date')
            ->get();
    }

    public function getCompletedTrainings(): Collection
    {
        return $this->model
            ->withCount('employees')
            ->where('status', 'completed')
            ->orderBy('end_date', 'desc')
            ->get();
    }
}
