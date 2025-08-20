<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Project $project) {}

    public function via($notifiable): array
    {
        return ['database']; // agrega 'mail' si configuras correo
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'project_created',
            'project_id' => $this->project->id,
            'message' => "Proyecto '{$this->project->name}' creado",
        ];
    }
}