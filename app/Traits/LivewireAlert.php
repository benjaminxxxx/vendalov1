<?php

namespace App\Traits;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert as LivewireAlertFacade;

trait LivewireAlert
{
    public static function toast(string $type = 'success',string $message = '')
    {
        LivewireAlertFacade::title('')
            ->text($message)
            ->toast()
            ->position('top-end')
            ->{$type}() // success, error, info, warning
            ->show();

        // Equivalentes:
        // ->success()
        // ->error()
        // ->info()
        // ->warning()
    }
}
