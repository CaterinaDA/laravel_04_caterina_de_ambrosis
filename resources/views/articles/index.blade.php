<x-layout>

    {{-- header --}}
    <header class="header-natale text-center">
        <div class="container">
            <h1 class="display-3 mb-3 h1-articles">Articoli Natalizi</h1>
            <p class="subtitle-articles fs-2">Una raccolta di idee per entrare nello spirito del Natale.</p>
        </div>
    </header>
    {{-- header end --}}

    {{-- section --}}
    <section class="section-content container container-index">
        <div class="row g-5">
            @foreach ($articles as $article)
                <div class="col-md-4">
                    <x-card articleId="{{ $article['id'] }}" articleTitle="{{ $article['title'] }}"
                        articlePreview="{{ $article['preview'] }}" articleText="{{ $article['text'] }}"
                        articleImg="{{ $article['img'] }}"></x-card>
                </div>
            @endforeach
        </div>
    </section>
    {{-- section end --}}

</x-layout>
