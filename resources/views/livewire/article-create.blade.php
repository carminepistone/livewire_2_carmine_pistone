<form class="mt-5"  enctype="multipart/form-data" wire:submit.prevent="articleStore">
    @csrf
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mb-3">
        <label for="title" class="form-label">Nome:</label>
        <input type="text" id="title" wire:model="title" class="form-control">
    </div>
    <div class="mb-3">
        <label for="body" class="form-label">Descrizione:</label>
        <textarea id="body" class="form-control" wire:model="body"></textarea>
    </div>
    <div class="mb-3">
        <label for="img" class="form-label">Inserisci una immagine:</label>
        <input type="file" wire:model="img" class="form-control">
    </div>
    <div class="mb-5 d-flex justify-content-end">
        <button type="submit"  class="btn btn-primary">Crea</button>
    </div>
</form>