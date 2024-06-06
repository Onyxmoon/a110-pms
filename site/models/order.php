<?php

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Cms\User;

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

  public function getRelatedEmails(String $parent = 'emails'): Pages {
      return kirby()->site()->find($parent)->childrenAndDrafts()->filter(function ($child) {
          return $child->reference()->toPages()->has($this);
      });
  }

  public function belongsToUser(User|null $user = null): bool
  {
    $user = $user ?? $this->kirby()->user();

    if ($user) {
      return $this->client()->toUser()->is($user);
    }

    return false;
  }
}
