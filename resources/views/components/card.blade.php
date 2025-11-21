<div class="card card-article card-index">
    <img src="{{ $articleImg }}" class="card-img-top" alt="{{ $articleTitle }}">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $articleTitle }}</h5>
        <p class="card-text">{{ $articlePreview }}</p>
        <a href="{{ route('articles.show', ['id' => $articleId]) }}" class="btn btn-index mt-auto">
            Leggi di più 🎅
        </a>
    </div>
</div>
