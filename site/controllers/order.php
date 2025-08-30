<?php

return function ($page, $kirby) {
    $error = null;
    
    if ($kirby->request()->is('POST') && get('action') === 'cancel-order') {
        // Verify CSRF token
        if (!csrf(get('csrf'))) {
            $error = 'Sicherheitsfehler. Bitte versuchen Sie es erneut.';
        }
        // Check if user has permission to cancel this order
        elseif (!$page->belongsToUser() && !$kirby->user()->isAdmin()) {
            $error = 'Sie haben keine Berechtigung, diesen Auftrag zu stornieren.';
        }
        else {
            // Check if order can be cancelled (only pending orders)
            $currentStatus = $page->orderStatus()->value();
            if ($currentStatus !== 'pending') {
                $error = 'Der Auftrag kann nicht mehr storniert werden, da er bereits in Bearbeitung ist.';
            } else {
                try {
                    // Update order status to cancelled
                    $page->update([
                        'orderStatus' => 'cancelled',
                        'canceledReason' => 'Die Stornierung geschah auf eigenen Wunsch.'
                    ]);

                    // Redirect back to order page with success message
                    go($page->url() . '?cancelled=1');
                } catch (Exception $e) {
                    $error = 'Fehler bei der Stornierung. Bitte versuchen Sie es später erneut.';
                }
            }
        }
    }

    return compact('error');
};