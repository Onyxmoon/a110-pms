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
      $field = $this->blueprint()->field('orderStatus');
      $value = $this->orderStatus()->value();

      return $field['options'][$value]['text']['de'] ?? $value;
  }
}
