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
      $emailsPage = kirby()->site()->find($parent);
      $allEmails = new Pages();
      
      // Get order creation date to limit search scope
      $orderYearMonth = $this->timestamp()->toDate('Y-m');
      
      // Get emails from current and future months only (performance optimization)
      foreach ($emailsPage->childrenAndDrafts() as $yearMonthPage) {
          if ($yearMonthPage->intendedTemplate()->name() === 'emails-year') {
              $pageYearMonth = $yearMonthPage->slug();

              try {
                  $pageDate = new DateTime($pageYearMonth . '-01');
                  $orderDateComparison = new DateTime($orderYearMonth . '-01');
                  
                  if ($pageDate >= $orderDateComparison) {
                      $allEmails = $allEmails->merge($yearMonthPage->childrenAndDrafts());
                  }
              } catch (Exception $e) {
                  // Fallback: include this folder if date parsing fails
                  $allEmails = $allEmails->merge($yearMonthPage->childrenAndDrafts());
              }
          }
      }
      
      return $allEmails->filter(function ($child) {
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
