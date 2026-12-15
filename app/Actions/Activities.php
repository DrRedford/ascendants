<?php

namespace App\Actions;

use Illuminate\Support\Collection;

class Activities
{
    /**
     * @throws \Exception
     */
    public static function find(string $activity): object
    {
        $fetchedActivity = config('activities.' . $activity);

        if (!$fetchedActivity) {
            throw new \Exception('Could not find activity: ' . $activity);
        }

        return (object)$fetchedActivity;
    }

    public static function all(): Collection
    {
        return collect(config('activities'))->map(fn ($activity) => (object)$activity);
    }
}
