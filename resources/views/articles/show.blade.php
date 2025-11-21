<x-layout>

    <header class="header-show text-center">
        <div class="container">
            <h1 class="display-3 mb-3 title-show">{{ $article['title'] }}</h1>
        </div>
    </header>

    <section class="section-content container  bg-show">
        <div class="row">
            <div class="col-md-6 mb-3 d-flex justify-content-center align-items-center">
                <img src="{{ $article['img'] }}" class="img-fluid rounded shadow img-show" alt="{{ $article['title'] }}">
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div class="w-100 text-center bg-text-show">
                    <p class="text-show">{{ $article['text'] }}</p>

                    <a href="{{ route('articles.index') }}" class="btn btn-show mt-4 mb-2">
                        ⬅ Torna agli articoli
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layout>
