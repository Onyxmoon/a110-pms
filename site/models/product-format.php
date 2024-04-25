<?php

use Kirby\Cms\Page;

class ProductFormatPage extends Page {
  public function fullName(): string {
    return $this->title() . ' ← ' . $this->parents()->slice(0, -1)->join(' ← ');
  }
}
