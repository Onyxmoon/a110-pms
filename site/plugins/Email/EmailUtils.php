<?php

namespace A110\Email;

use Exception;
use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Email\Email;
use Kirby\Toolkit\Date;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;
use Kirby\Uuid\Uuid;

class EmailUtils
{
    public static function createMailHistoryPage(Email $email, User $recipient, Page $reference = null, Page $parent = null): Page|null
    {
        $kirby = \kirby();

        try {
            kirby()->impersonate('kirby', function() use ($kirby, $email, $recipient, $reference, $parent): Page {
                if ($parent === null) {
                    $parent = $kirby->page("emails");
                }

                do {
                    $emailId = Str::upper(Uuid::generate(6));
                } while ($parent->findPageOrDraft($emailId) != null);

                $emailPage = $parent->createChild([
                    'slug' => $emailId,
                    'template' => 'email',
                    'isDraft' => false,
                    'content' => [
                        'title' => $emailId,
                        'recipient' => array($recipient->uuid()),
                        'sentDate' => Date::now(),
                        'reference' => array($reference->uuid()),
                        'subject' => $email->subject(),
                        'body' =>  $email->body()->html() ?? $email->body()->text(),
                    ]
                ]);

                $emailPage->changeStatus('listed');

                return $emailPage;
            });
        } catch (Exception|\Throwable $e) {

        }

        return null;
    }
}