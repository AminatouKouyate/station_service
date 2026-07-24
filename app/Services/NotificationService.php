<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\GerantActionNotification;

/** Service de notifications — envoie des notifications aux administrateurs et comptables. */
class NotificationService
{
    /** Envoie une notification à tous les admins et comptables (ex: quand un gérant crée une dépense ou un approvisionnement). */
    public static function notifyAdmins(string $message, string $actionType, ?string $actionUrl = null): void
    {
        $users = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMPTABLE])->get();

        foreach ($users as $user) {
            $user->notify(new GerantActionNotification($message, $actionType, $actionUrl));
        }
    }
}
