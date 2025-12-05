<?php

use Kirby\Cms\Page;

class MaterialPage extends Page {
  public function fullName(): string {
    return $this->title() . ' – ' . $this->designation() . ' ' . $this->format() . ' (' . $this->grammageValue() . ' ' . $this->grammageUnit() . ')';
  }
}
