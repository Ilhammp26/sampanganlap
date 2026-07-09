<?php

namespace App\Livewire;

use Livewire\Component;

class Landing extends Component
{
    public function render()
    {
        $title['title'] = 'Selamat Datang di MITRA';
        return view('livewire.landing')->layoutData($title);
    }
}
