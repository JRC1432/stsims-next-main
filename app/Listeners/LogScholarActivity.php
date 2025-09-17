<?php

namespace App\Listeners;

use App\Events\ScholarUpdated;
use App\Models\actvity_logs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;

class LogScholarActivity
{

    public function handle(ScholarUpdated $event): void
    {
        $user = Auth::user();


        actvity_logs::create([
            'scholar_id' => $event->profile->scholar_id,
            'changes'    => $event->changes,
            'previous'   => $event->previous,
            'user_id'    => $user->id,
        ]);
    }
}
