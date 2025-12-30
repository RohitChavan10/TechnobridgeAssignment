<h2>Dashboard</h2>

{{-- CREATE / EDIT FORM --}}
<form method="POST"
      action="{{ $editArticle ? '/articles/'.$editArticle->id : '/articles' }}">

    @csrf
    @if($editArticle)
        @method('PUT')
    @endif

    <input name="title" placeholder="Title"
           value="{{ $editArticle->title ?? '' }}">

    <textarea name="content">{{ $editArticle->content ?? '' }}</textarea>

    <button>{{ $editArticle ? 'Update' : 'Create' }}</button>
</form>

<hr>

{{-- ARTICLE LIST --}}
@foreach($articles as $article)
    <div>
        <strong>{{ $article->title }}</strong>

        <a href="/dashboard?edit={{ $article->id }}">Edit</a>

        <form method="POST" action="/articles/{{ $article->id }}">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </div>
@endforeach
