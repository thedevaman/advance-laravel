<?php

use Livewire\Component;

new class extends Component
{
         public $count = 0;

         public function increment(){
            $this->count++;
         }
};
?>

<div>   
   <h1>Hello form counter Page {{ $count }}</h1>
   <button type="button" wire:click="increment">Increment</button>
</div>