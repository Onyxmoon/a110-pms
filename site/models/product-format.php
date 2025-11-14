<?php

use Kirby\Cms\Page;

class ProductFormatPage extends Page {
  public function fullName(): string {
      $parents = $this->parents()->slice(0, -1)->pluck('title');
      return $this->title() . ' ← ' . implode(' ← ', $parents);
  }
}
