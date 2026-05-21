<?php

use Livewire\Component;

new class extends Component {
    public $value = 0;

    public function increment()
    {
        $this->value++;
    }

    public function decrement()
    {
        $this->value--;
    }

    public function incrementBy($number)
    {
        $this->value += $number;
    }

    public function decrementBy($number)
    {
        $this->value -= $number;
    }

};
?>


<div class="d-flex justify-content-center">
    <h2>Counter: {{ $value }}</h2>
    <div class="row justify-content-center">
        <div class="col-5 d-flex justify-content-center">
            <button class="btn btn-primary" wire:click="increment">Somma 1</button>
        </div>
        <div class="col-5 d-flex justify-content-center">
            <button class="btn btn-danger" wire:click="decrement">Sottrai 1</button>
        </div>
    </div>
    <div class="row">
        <div class="col-5">
            <button class="btn btn-success" wire:click="incrementBy(5)">Somma 5</button>
        </div>
        <div class="col-5">
            <button class="btn btn-warning" wire:click="decrementBy(5)">Sottrai 5</button>
        </div>
    </div>
</div>