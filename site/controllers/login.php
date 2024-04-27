<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\User;
use Kirby\Http\Remote;
use Kirby\Toolkit\V;
use Kirby\Uuid\Uuid;

const STUDIP_URL = 'https://elearning.hs-flensburg.de/api.php/user';

return function (Kirby $kirby) {
    if ($kirby->user()) {
        go($kirby->session()->data()->get('loginRedirectDestination', '/'));
    }

    $error = false;

    if ($kirby->request()->is('POST') && get('login')) {
        if (csrf(get('csrf')) === true) {
            try {
                $username = get('username');
                $password = get('password');

                // when mail address use integrated auth
                if (V::email($username)) {
                    // try to log the user in with the provided credentials
                    $kirby->auth()->login($username, $password);
                } else {
                    $response = Remote::get(STUDIP_URL, ['basicAuth' => "$username:$password"]);

                    if ($response->code() === 200) {
                        $kirby->impersonate('kirby');

                        $hsflData = $response->json();

                        // Check if user exists by mail or username
                        $existingUser = $kirby->users()->filter(function (User $user) use ($hsflData, $username) {
                            return $user->email() === $hsflData['email']
                                || $user->hsfl()->value() === $username;
                        })->first();

                        // user exists: update user and login
                        if ($existingUser) {
                            // Update user
                            if (!empty($hsflData['email'])) {
                                $existingUser->changeEmail($hsflData['email']);
                            }
                            $existingUser->changeName($hsflData['name']['formatted']);
                            $existingUser->update([
                                'hsfl' => $username
                            ]);

                            // login user passwordless
                            $existingUser->loginPasswordless();
                        } else {
                            // user does not exist: create the user and login
                            $user = $kirby->users()->create([
                                'email' => $hsflData['email'],
                                'role' => 'client',
                                'language' => 'de',
                                'name' => $hsflData['name']['formatted'],
                                'password' => Uuid::generate(),
                                'content'   => [
                                    'hsfl' => $username
                                ]
                            ]);
                            $user->loginPasswordless();
                        }
                    } else {
                        $error = true;
                    }
                }
                // redirect to the original destination if the login was successful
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