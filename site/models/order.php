<?php

use Kirby\Cms\Page;

class OrderPage extends Page
{
  public function formattedTimestamp(): string
  {
    return $this->timestamp()->toDate('d.m.Y, H.i') . ' Uhr';
  }

  public function formattedStatus(): string
  {
    switch ($this->orderStatus()->value()) {
      case 'pending':
        return 'Offen';
      case 'completed':
        return 'Abgeschlossen';
      case 'cancelled':
        return 'Storniert';
      default:
        return '';
    }
  }
}
