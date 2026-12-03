{{--
    Comment thread (recursive). $comments, $post_id, $depth (0 = top level).
    Top-level comments beyond the first five stay hidden until "View more" is clicked.
--}}
@php $depth = $depth ?? 0; @endphp
<ol class="bb-comments {{ $depth ? 'bb-comments--replies' : '' }}">
    @foreach ($comments as $comment)
        @php $author = $comment->user->name ?? 'Anonymous'; @endphp
        <li class="bb-comment" data-comment-id="{{ $comment->id }}" @if (!$depth && $loop->index >= 5) hidden data-more @endif>
            <img class="bb-comment__avatar" src="{{ $comment->avatar }}" alt="" width="44" height="44" loading="lazy">
            <div class="bb-comment__main">
                <div class="bb-comment__head">
                    <strong>{{ $author }}</strong>
                    <time datetime="{{ $comment->created_at?->toDateString() }}">{{ $comment->created_at?->format('F d, Y') }}</time>
                </div>
                <p>{{ $comment->body }}</p>
                <button type="button" class="bb-comment__reply" data-reply-toggle aria-expanded="false">
                    <i class="bi bi-reply" aria-hidden="true"></i>Reply
                </button>
                <form method="post" action="{{ route('comments.store') }}" class="bb-form bb-replyform" hidden>
                    @csrf
                    @include('partials.spam-guard')
                    @if (!auth()->check())
                        <div class="bb-form__grid">
                            <div class="bb-field">
                                <label for="rn-{{ $comment->id }}">Your name</label>
                                <input type="text" name="name" id="rn-{{ $comment->id }}" autocomplete="name">
                            </div>
                            <div class="bb-field">
                                <label for="re-{{ $comment->id }}">Your email</label>
                                <input type="email" name="email" id="re-{{ $comment->id }}" autocomplete="email">
                            </div>
                        </div>
                    @endif
                    <div class="bb-field">
                        <label for="rb-{{ $comment->id }}">Your reply</label>
                        <textarea name="body" id="rb-{{ $comment->id }}" rows="3" required></textarea>
                    </div>
                    <input type="hidden" name="post_id" value="{{ $post_id }}">
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <button type="submit" class="bb-btn bb-btn--primary">Post Reply</button>
                </form>

                @if ($comment->replies->count())
                    @include('commentsDisplay', ['comments' => $comment->replies, 'post_id' => $post_id, 'depth' => $depth + 1])
                @endif
            </div>
        </li>
    @endforeach
</ol>
@if (!$depth && $comments->count() > 5)
    <button type="button" class="bb-btn bb-btn--ghost bb-comments__more" data-more-comments>View more comments</button>
@endif
