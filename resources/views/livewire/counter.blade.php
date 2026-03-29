<div class="col-12 col-md-8">
    <h2 class="text-black text-center mt-5">VALORE: {{ $value }}</h2>
    <div class="d-flex justify-content-center gap-3 mt-3">
        <button class="btn btn-primary" wire:click="increment">AGGIUNGI 1</button>
        <button class="btn btn-danger" wire:click="decrement">SOTTRAI 1</button>
        <button class="btn btn-success" wire:click="incrementByNumber(5)">AGGIUNGI 5</button>
        <button class="btn btn-warning" wire:click="decrementByNumber(5)">SOTTRAI 5</button>
    </div>
</div>
