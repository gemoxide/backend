<?php

namespace App\Listeners;

use App\Events\UserLogin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UserEventListener
{
    const ENTITY = 'user';

    public function onUserLogin($event)
    {
        @activity()
            ->performedOn($event->user)
            ->causedBy($event->user)
            ->useLog('user_login')
            ->useEvent('login')
            ->log(self::ENTITY . ' logged in');

        // $event->user->logActivity(self::ENTITY, 'login');
    }

    public function subscribe($events)
    {
        $events->listen(
            UserLogin::class,
            self::class . '@onUserLogin'
        );
    }
}
