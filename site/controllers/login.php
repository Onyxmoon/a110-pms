<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Cms\Site;

return function (Kirby $kirby, Site $site, Page $page) {
    if ($kirby->user()) {
        go($kirby->session()->data()->get('loginRedirectDestination', '/'));
    }

    $error = false;

    // handle the form submission
    if ($kirby->request()->is('POST') && get('login')) {
        $site->logger()->debug(get('login'));
        if(csrf(get('csrf')) === true) {
            // try to log the user in with the provided credentials
            try {
                $kirby->auth()->login(get('username'), get('password'));

                // redirect to the homepage if the login was successful
                go($kirby->session()->data()->get('loginRedirectDestination', '/'));
            } catch (Exception $e) {
                $error = true;
            }
        } else {
            $error = true;
        }
    }

    return [
        'error' => $error
    ];
};