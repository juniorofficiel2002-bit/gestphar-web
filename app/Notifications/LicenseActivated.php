<?php

namespace App\Notifications;

use App\Models\UserAccess;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LicenseActivated extends Notification
{
    use Queueable;

    protected ?UserAccess $access;
    protected string $machineId;

    public function __construct(?UserAccess $access, string $machineId)
    {
        $this->access = $access;
        $this->machineId = $machineId;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ Activation confirmée — GESTPHAR')
            ->greeting('Bonjour ' . ($notifiable->name ?? ''))
            ->line('Votre licence GESTPHAR vient d\'être activée avec succès.')
            ->line('---')
            ->line('**Code de licence :** ' . ($this->access?->license_key ?? 'N/A'))
            ->line('**Date d\'activation :** ' . now()->format('d/m/Y H:i'))
            ->line('**Machine :** ' . substr($this->machineId, 0, 16) . '...')
            ->line('---')
            ->line('⚠️ **Si vous n\'êtes pas à l\'origine de cette activation, contactez-nous immédiatement.**')
            ->action('Accéder à mon espace', url('/dashboard'))
            ->line('Cordialement,')
            ->line('L\'équipe GESTPHAR — Kinshasa, RDC');
    }
}