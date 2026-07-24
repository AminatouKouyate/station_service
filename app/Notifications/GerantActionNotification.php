<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Notification d'action du gérant — notification en base de données envoyée aux admins/comptables lorsqu'un gérant effectue une action (vente, dépense, approvisionnement). */
class GerantActionNotification extends Notification
{
    use Queueable;

    public function __construct(
        private string $message,
        private string $actionType,
        private ?string $actionUrl = null
    ) {}

    /** Canal de notification — stockage en base de données uniquement. */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** Données de la notification stockées en base de données. */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'action_type' => $this->actionType,
            'action_url' => $this->actionUrl,
        ];
    }
}
