<section class="bb-cta">
    <div class="container">
        <div class="bb-cta__panel" data-reveal>
            <div>
                <h2>{{ $heading ?? "Have a project in mind? Let's build it together." }}</h2>
                <p>{{ $text ?? 'Tell us about your idea and get a free consultation and quote.' }}</p>
            </div>
            <div class="bb-cta__actions">
                <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--light">
                    Get a Free Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ url('contact') }}" class="bb-btn bb-btn--outline-light">Contact Us</a>
            </div>
        </div>
    </div>
</section>
