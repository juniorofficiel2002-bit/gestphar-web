<?php

namespace App\Notifications;

use App\Models\UserAccess;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LicenseReset extends Notification
{
    use Queueable;

    protected UserAccess $access;

    public function __construct(UserAccess $access)
    {
        $this->access = $access;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $restantes = $this->access->max_resets - $this->access->reset_count;

        return (new MailMessage)
            ->subject('🔄 Réinitialisation de licence — GESTPHAR')
            ->greeting('Bonjour ' . ($notifiable->name ?? ''))
            ->line('Votre licence GESTPHAR a été réinitialisée avec succès.')
            ->line('---')
            ->line('**Code de licence :** ' . $this->access->license_key)
            ->line('**Date de réinitialisation :** ' . now()->format('d/m/Y H:i'))
            ->line('**Réinitialisations utilisées :** ' . $this->access->reset_count . ' / ' . $this->access->max_resets)
            ->line('**Réinitialisations restantes :** ' . $restantes)
            ->line('---')
            ->line('Vous pouvez maintenant activer votre licence sur votre nouvel ordinateur.')
            ->line('⚠️ **Si vous n\'êtes pas à l\'origine de cette réinitialisation, contactez-nous immédiatement.**')
            ->line('Cordialement,')
            ->line('L\'équipe GESTPHAR — Kinshasa, RDC');
    }
}