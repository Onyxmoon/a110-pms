<?php

use Kirby\Cms\Page;

class OrderPage extends Page {
  public function formattedDate(): string {
    return $this->date()->toDate('d.m.Y, H.i') . ' Uhr';
  }
}
