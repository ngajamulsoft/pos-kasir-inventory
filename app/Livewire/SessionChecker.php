<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SessionChecker extends Component
{
    public function checkSession()
    {
        logger('checkSession dipanggil');
        if (! Auth::check()) {
            $this->redirectRoute('login');
        }
    }
    public function render()
    {
        return view('livewire.session-checker');
    }
}
