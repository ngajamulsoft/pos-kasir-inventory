<?php

namespace App\Helpers;

use Livewire\Component;

class Toast
{
    public static function success(Component $component, string $message, string $title = 'Berhasil'): void
    {
        $component->dispatch(
            'toast',
            type: 'success',
            title: $title,
            message: $message
        );
    }

    public static function error(Component $component, string $message, string $title = 'Gagal'): void
    {
        $component->dispatch(
            'toast',
            type: 'error',
            title: $title,
            message: $message
        );
    }

    public static function warning(Component $component, string $message, string $title = 'Peringatan'): void
    {
        $component->dispatch(
            'toast',
            type: 'warning',
            title: $title,
            message: $message
        );
    }

    public static function info(Component $component, string $message, string $title = 'Informasi'): void
    {
        $component->dispatch(
            'toast',
            type: 'info',
            title: $title,
            message: $message
        );
    }
}