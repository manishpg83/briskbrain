{{-- Share links for one post. $url, $name --}}
@php
    $u = urlencode($url);
    $text = urlencode('Check out this awesome blog post: ' . $name);
@endphp
<div class="bb-share">
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
    <a href="https://www.linkedin.com/shareArticle?url={{ $u }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
    <a href="https://twitter.com/intent/tweet?url={{ $u }}&amp;text={{ $text }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
    <a href="https://api.whatsapp.com/send?text={{ $text }}%20-%20{{ $u }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
</div>
