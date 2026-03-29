<x-layout>
    <div class="container mb-5">

        {{-- Titolo --}}
        <div class="row my-5 justify-content-center">
            <div class="col-12 col-md-8 text-center">
                <h1 class="display-5 fw-bold">{{ $article->title }}</h1>
                <p class="text-muted">
                    Postato da <strong>{{ $article->user->name }}</strong>
                </p>
                <hr>
            </div>
        </div>

        {{-- Corpo + Immagine --}}
        <div class="row justify-content-center align-items-start g-4">
            <div class="col-12 col-md-6">
                <p class="fs-5 lh-lg">{{ $article->body }}</p>
            </div>
            <div class="col-12 col-md-6 text-center">
                <img
                    src="{{ $article->img ? Storage::url($article->img) : 'https://picsum.photos/600/400' }}"
                    alt="Immagine dell'articolo {{ $article->title }}"
                    class="img-fluid rounded-4 shadow w-100"
                >
            </div>
        </div>

        @auth
            @if(Auth::id() == $article->user->id)
                <div class="row justify-content-center mt-5 g-3">
                    <div class="col-auto">
                        <a href="{{ route('article.edit', $article->id) }}" class="btn btn-outline-warning">Modifica l'Articolo
                        </a>
                    </div>
                    <div class="col-auto">
                        <livewire:article-delete :article="$article"/>
                    </div>
                </div>
            @endif
        @endauth

    </div>
</x-layout>