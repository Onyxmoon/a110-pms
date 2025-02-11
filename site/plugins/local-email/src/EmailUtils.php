<?php

namespace A110\LocalEmail;

use Exception;
use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Email\Email;
use Kirby\Text\SmartyPants;
use Kirby\Toolkit\Date;
use Kirby\Toolkit\Html;
use Kirby\Toolkit\Str;
use Kirby\Uuid\Uuid;
use Throwable;

class EmailUtils
{

    /**
     * Sends an email and create history page
     * @param User $from
     * @param User $to
     * @param string $subjectTemplate as text with placeholder
     * @param string $bodyTemplate as html text with placeholder
     * @param string|null $signatureTemplate as html text with placeholder
     * @param array $params for replacing in templates
     * @param Page|null $reference
     * @param Page|null $parent
     * @return bool
     * @throws Throwable
     */
    public static function send(User $from, User $to, string $subjectTemplate, string $bodyTemplate, string $signatureTemplate = null, array $params = [], Page $reference = null, Page $parent = null): bool {
        $kirby = kirby();
        $subject = Str::template($subjectTemplate, $params);
        $body = Str::template($bodyTemplate, $params);

        if ($signatureTemplate !== null) {
            $body .= '<br>' . Str::template($signatureTemplate, $params);
        }

        $email = $kirby->email([
            'template' => 'default-email',
            'from' => $from,
            'to' => $to,
            'subject' => '[' . site()->title() . '] ' . $subject,
            'data' => [
                'body' => $body
            ],
        ]);

        EmailUtils::createMailHistoryPage($email, $to, $reference, $parent);

        return true;
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public static function createMailHistoryPage(Email $email, User $recipient, Page $reference = null, Page $parent = null): Page|null
    {
        $kirby = \kirby();

        $kirby->impersonate('kirby', function() use ($kirby, $email, $recipient, $reference, $parent): Page {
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
        return null;
    }
}