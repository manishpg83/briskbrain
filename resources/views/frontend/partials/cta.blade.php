<section class="bb-cta">
    <div class="container">
        <div class="bb-cta__panel" data-reveal>
            <div>
                <h2>{{ $heading ?? 'Have a challenging product, application or service to build?' }}</h2>
                <p>{{ $text ?? 'We can help you realize your vision.' }}</p>
            </div>
            <div class="bb-cta__actions">
                <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--light">
                    Request an Enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ url('contact') }}" class="bb-btn bb-btn--outline-light">Contact Us</a>
            </div>
        </div>
    </div>
</section>
