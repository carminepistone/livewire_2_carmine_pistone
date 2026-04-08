<div class="row min-vh-100 justify-content-center align-items-center">
    @foreach ($articles as $article)
        <div class="col-12 col-md-4 mb-4">

            <div class="card mx-auto" style="width: 18rem;">
                <img src="{{ !$article->img ? 'https://picsum.photos/200/300' : asset('storage/' . $article->img) }}" 
     class="card-img-top cardImg" 
     alt="Immagine dell'articolo {{ $article->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $article->title }}</h5>
                    <a href="{{ route('article.show', compact('article')) }}" class="btn btn-primary">Leggi di più</a>
                    @auth
                        @if(Auth::id() == $article->user->id)
                        <a href="{{ route('article.edit', compact('article')) }}" class="btn btn-outline-warning mt-3">Modifica l'articolo</a>
                        @endif
                    @endauth    
                </div>
            </div>
                                     
        </div>
    @endforeach
</div>