<?php
namespace A110\utils\email;

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Email\Email;
use Kirby\Exception\Exception;

function createMailPage(Kirby $kirby, Email $email, Page $parent = null): Page
{
    if ($parent === null) {
        $parent = $kirby->page("emails");
    }

    $parent->createChild([
        'slug'     => 'a-new-article',
        'template' => 'article',
        'content' => [
            'title'  => 'A new article',
            'author' => 'Homer Simpson'
        ]
    ])
}