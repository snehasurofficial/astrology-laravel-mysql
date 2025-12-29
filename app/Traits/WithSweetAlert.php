<?php

namespace App\Traits;

trait WithSweetAlert
{
    /**
     * Show a reusable SweetAlert toast
     */
    public function toast($title, $message = '', $icon = 'success')
    {
        $this->js("
            Swal.fire({
                icon: '{$icon}',
                title: '{$title}',
                text: '{$message}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        ");
    }
}
