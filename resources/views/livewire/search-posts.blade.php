<div class="row my-5">
    <input wire:model.live="search" type="text" placeholder="Cerca tra i post..." class="form-control mb-5">
    @if (session()->has('alert'))
        <div class="alert alert-warning">
            {{ session('alert') }}
        </div>
    
    
    @endif
    @foreach ($posts as $post)
        <div class="col-12 col-md-4 mb-5">
            <div class="card mx-auto" style="width: 18rem;">
                <div class="card-body"> 
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->content }}</p>
                </div> 
            </div>                                      
        </div>
    @endforeach
</div>