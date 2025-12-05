<?php

use Kirby\Cms\Page;

class ProductFormatPage extends Page {
  public function fullName(): string {
      return implode(' ← ', array_merge([$this->title()], $this->parents()->slice(0, -1)->pluck('title')));
  }
}
