<?php

namespace App\Livewire;

use Livewire\Component;

class Greeter extends Component
{

    public $name = 'Haider';

    public function changeName($newName): void
    {
        $this->name = $newName;
    }

    public function render()
    {
        return view('livewire.greeter');
    }
}
