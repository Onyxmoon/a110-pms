<?php

use Kirby\Cms\Page;
use Kirby\Cms\User;

class IncidentPage extends Page
{
  public function formattedTimestamp(): string
  {
    // Verwende Kirbys integrierte created-Methode und konvertiere zu Timestamp
    $createdTime = $this->created()->toTimestamp();

    // Wenn der Timestamp ungültig ist, verwende aktuellen Zeitpunkt
    if (!$createdTime || $createdTime <= 0) {
      $createdTime = time();
    }

    return date('d.m.Y, H:i', $createdTime) . ' Uhr';
  }

  public function formattedStatus(): string
  {
    $field = $this->blueprint()->field('incidentStatus');
    $value = $this->incidentStatus()->value();

    return $field['options'][$value]['text']['de'] ?? $value;
  }

  public function formattedPriority(): string
  {
    $field = $this->blueprint()->field('priority');
    $value = $this->priority()->value();

    return $field['options'][$value]['text']['de'] ?? $value;
  }

  public function isVisibleInFrontend(): bool
  {
    return $this->frontendVisibility()->toBool() && 
           $this->incidentStatus()->value() !== 'closed';
  }

  public function isCritical(): bool
  {
    return $this->priority()->value() === 'critical';
  }

  public function belongsToUser(User|null $user = null): bool
  {
    $user = $user ?? $this->kirby()->user();

    if ($user && $this->assignedTo()->isNotEmpty()) {
      return $this->assignedTo()->toUser()->is($user);
    }

    return false;
  }
}