<?php

use Kirby\Cms\Page;

class OrderPage extends Page {
  public function formattedTimestamp(): string {
    return $this->timestamp()->toDate('d.m.Y, H.i') . ' Uhr';
  }
}
