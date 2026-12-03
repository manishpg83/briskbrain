@extends('layouts.app')
@section('title', $title)
@section('meta-title', $metaTitle)
@section('meta-description', $metaDescription)
@section('meta-keywords', $metaKeywords)

@section('og-locale', $ogLocale ?? 'en_US')
@section('og-type', $ogType ?? 'website')
@section('og-site-name', $ogSiteName ?? 'BriskBrain')
@section('og-url', $ogUrl ?? url()->current())
@section('og-title', $ogTitle ?? $metaTitle)
@section('og-description', $ogDescription ?? $metaDescription)

@section('content')
@include('frontend.partials.assets')

<div class="bb-home">

    @include('frontend.partials.page-hero', [
        'crumbs' => ['Home' => url('/'), 'Contact Us' => null],
        'title' => 'Contact',
        'highlight' => 'Us',
        'lead' => 'Do you want to discuss your project with us? Well, give us a call, send us an email or fill out below form.',
        'chips' => [
            ['bi-telephone', '+91 942 888 9935'],
            ['bi-envelope', 'hello@briskbraintech.com'],
            ['bi-geo-alt', 'Ahmedabad, India'],
            ['bi-microsoft-teams', 'Chat on Teams'],
        ],
        'secondary' => ['label' => 'Send a Message', 'url' => '#bb-form', 'class' => 'scroll-link'],
    ])

    {{-- ================= FORM + INFO ================= --}}
    <section class="bb-section bb-services bb-contact" id="bb-form">
        <div class="container bb-contact__inner">
            <div class="bb-contact__form" data-reveal="left">
                <p class="bb-eyebrow">Get in touch</p>
                <h2>Send us a message</h2>
                <p class="bb-contact__intro">Tell us a little about your project and we'll get back to you.</p>

                <form name="contact-form" id="ContactForm" action="{{ route('contact.submit') }}"
                    enctype="multipart/form-data" method="post" class="bb-form">
                    @csrf
                    @include('partials.spam-guard')
                    <div class="bb-form__grid">
                        <div class="bb-field">
                            <label for="cf-name">Your Name</label>
                            <input name="name" id="cf-name" type="text" autocomplete="name" placeholder="John Smith" required>
                        </div>
                        <div class="bb-field">
                            <label for="cf-email">Email Address</label>
                            <input name="email" id="cf-email" type="email" autocomplete="email" placeholder="you@company.com" required>
                        </div>
                        <div class="bb-field">
                            <label for="cf-contact">Contact No</label>
                            <input name="contact" id="cf-contact" type="text" autocomplete="tel" placeholder="+1 555 000 0000" required>
                        </div>
                        <div class="bb-field">
                            <label for="cf-subject">Subject</label>
                            <input name="subject" id="cf-subject" type="text" placeholder="What is it about?" required>
                        </div>
                        <div class="bb-field bb-field--full">
                            <label for="cf-message">Message</label>
                            <textarea name="message" id="cf-message" rows="5" placeholder="Your project, timeline and budget"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="bb-btn bb-btn--primary submit">
                        Submit <i class="bi bi-send" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            <aside class="bb-contact__info" data-reveal="right">
                <span class="bb-history__glow bb-history__glow--a" aria-hidden="true"></span>
                <span class="bb-history__glow bb-history__glow--b" aria-hidden="true"></span>

                <p class="bb-eyebrow bb-eyebrow--light">Contact info</p>
                <h3>We'd love to hear from you</h3>

                <ul class="bb-contact__list">
                    <li>
                        <span class="bb-contact__icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                        <div>
                            <strong>Office</strong>
                            <p>E-1205, Ganesh Glory 11, Jagatpur Road,<br>Off S. G. Highway, Ahmedabad,<br>Gujarat - 382470</p>
                        </div>
                    </li>
                    <li>
                        <span class="bb-contact__icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                        <div>
                            <strong>Phone</strong>
                            <a href="tel:+919428889935">+91 942 888 9935</a>
                        </div>
                    </li>
                    <li>
                        <span class="bb-contact__icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:hello@briskbraintech.com">hello@briskbraintech.com</a>
                        </div>
                    </li>
                </ul>

                <div class="bb-contact__chat">
                    <a href="https://web.whatsapp.com/send?phone=919428889935&amp;text=Hello%20BriskBrain" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>WhatsApp
                    </a>
                    <a href="https://teams.microsoft.com/l/chat/0/0?users=manish.bhuvait@gmail.com" target="_blank" rel="noopener">
                        <i class="bi bi-microsoft-teams" aria-hidden="true"></i>Teams
                    </a>
                </div>

                <div class="bb-contact__social">
                    <span>Connect with</span>
                    <a href="https://www.facebook.com/BriskBrainTechnologies/" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                    <a href="https://twitter.com/BriskBrain2" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                    <a href="https://www.linkedin.com/company/briskbrain/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/briskbrain_technologies" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                </div>
            </aside>
        </div>
    </section>

    {{-- ================= MAP ================= --}}
    <section class="bb-map">
        <div class="container">
            <div class="bb-map__frame" data-reveal>
                <iframe title="BriskBrain Technologies on Google Maps"
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14678.165092320489!2d72.5412793!3d23.1138826!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xde25685d973da59f!2sBriskBrain%20Technologies!5e0!3m2!1sen!2sin!4v1641182474649!5m2!1sen!2sin"
                    allowfullscreen="" loading="lazy" data-lenis-prevent></iframe>
                <div class="bb-map__card">
                    <span class="bb-contact__icon"><i class="bi bi-pin-map" aria-hidden="true"></i></span>
                    <div>
                        <strong>Visit our office</strong>
                        <span>Jagatpur Road, Ahmedabad</span>
                    </div>
                    <a href="https://www.google.com/maps/place/BriskBrain+Technologies/@23.113883,72.541279,15z/data=!4m5!3m4!1s0x0:0xde25685d973da59f!8m2!3d23.1138826!4d72.5412793?hl=en"
                        target="_blank" rel="noopener" class="bb-link">Directions <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("ContactForm");
        const loader = document.getElementById("loader1");
        const submitBtn = form.querySelector('.submit');

        function checkForm() {
            const inputs = form.querySelectorAll('input');
            let isFilled = true;

            inputs.forEach(input => {
                if (input.type !== 'submit' && input.value.trim() === '') {
                    isFilled = false;
                }
            });

            submitBtn.disabled = !isFilled;
        }

        // Check form on input change
        form.addEventListener('input', checkForm);

        // Check form on page load
        checkForm();

        form.addEventListener("submit", function(event) {
            loader.style.display = "block";
        });
    });
</script>
@endsection
