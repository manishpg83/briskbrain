{{-- Blog sidebar. $recent — latest posts, $archives — [month => posts] --}}
<aside class="bb-blog__side">
    <div class="bb-sidebox" data-reveal>
        <h3>Recent Posts</h3>
        <ul class="bb-recent">
            @foreach ($recent as $item)
                <li>
                    <a href="{{ url('blogsingle/' . $item->slug) }}">
                        <img src="{{ $item->image }}" alt="" width="72" height="56" loading="lazy">
                        <span>
                            <strong>{{ $item->name }}</strong>
                            <time datetime="{{ $item->created_at->toDateString() }}">{{ $item->created_at->format('F d, Y') }}</time>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="bb-sidebox" data-reveal>
        <h3>Archives</h3>
        <div class="bb-archive">
            @foreach ($archives as $month => $monthPosts)
                <details>
                    <summary>{{ $month }} <span>{{ $monthPosts->count() }}</span></summary>
                    <ul>
                        @foreach ($monthPosts as $item)
                            <li><a href="{{ route('blogsingle', ['slug' => $item->slug]) }}">{{ $item->name }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </div>
    </div>

    <div class="bb-sidebox bb-sidebox--cta" data-reveal>
        <h3>Have a project in mind?</h3>
        <p>We can help you realize your vision.</p>
        <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--light">
            Request an Enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</aside>
