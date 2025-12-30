<h2>All Articles</h2>

@foreach($articles as $article)
    <a href="/articles/{{ $article->id }}">
        <h3>{{ $article->title }}</h3>
    </a>
@endforeach
