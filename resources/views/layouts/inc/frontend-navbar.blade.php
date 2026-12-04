<body>
    <div id="loader">
        <div id="element">
            <div class="circ-one"></div>
            <div class="circ-two"></div>
        </div>
    </div>
    <div id="loader1">
        <div id="element1">
            <div class="circ-one1"></div>
            <div class="circ-two1"></div>
        </div>
    </div>
    <header>
        @php
            $setting = App\Models\Settings::find(1);
        @endphp
        <div class="header-top">
            <div class="container clearfix">
                <div class="lang-wrapper">
                    <ul class="phoneiconsec">
                        @if (optional($setting)->mobile)
                            <li><a href="tel:+91{{ $setting->mobile }}"><i class="fa fa-mobile-phone phoneicon"></i>+91
                                    {{ $setting->mobile }}</a></li>
                        @endif

                        @if (optional($setting)->email)
                            <li><a href="mailto:{{ $setting->email }}"><i class="fa fa-envelope mailicon"
                                        aria-hidden="true"></i>{{ $setting->email }}</a></li>
                        @endif
                    </ul>
                </div>

                <div class="clearfix right-block">
                    <ul class="follow-us">
                        <li><a href="https://www.facebook.com/BriskBrainTechnologies" target="_blank" aria-label="Follow us on Facebook"><i
                                    class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li>
                            <a href="https://teams.microsoft.com/l/chat/0/0?users=manish.bhuvait@gmail.com" target="_blank" aria-label="Chat with us on Microsoft Teams">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-microsoft-teams" viewBox="0 0 16 16" style="margin-bottom: -3px;">
                                    <path
                                        d="M9.186 4.797a2.42 2.42 0 1 0-2.86-2.448h1.178c.929 0 1.682.753 1.682 1.682zm-4.295 7.738h2.613c.929 0 1.682-.753 1.682-1.682V5.58h2.783a.7.7 0 0 1 .682.716v4.294a4.197 4.197 0 0 1-4.093 4.293c-1.618-.04-3-.99-3.667-2.35Zm10.737-9.372a1.674 1.674 0 1 1-3.349 0 1.674 1.674 0 0 1 3.349 0m-2.238 9.488-.12-.002a5.2 5.2 0 0 0 .381-2.07V6.306a1.7 1.7 0 0 0-.15-.725h1.792c.39 0 .707.317.707.707v3.765a2.6 2.6 0 0 1-2.598 2.598z" />
                                    <path
                                        d="M.682 3.349h6.822c.377 0 .682.305.682.682v6.822a.68.68 0 0 1-.682.682H.682A.68.68 0 0 1 0 10.853V4.03c0-.377.305-.682.682-.682Zm5.206 2.596v-.72h-3.59v.72h1.357V9.66h.87V5.945z" />
                                </svg>
                            </a>
                        </li>
                        <li><a href="https://www.linkedin.com/company/briskbrain/" target="_blank" aria-label="Follow us on LinkedIn"><i
                                    class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                        <li><a href="https://twitter.com/BriskBrain2" target="_blank" aria-label="Follow us on Twitter"><i class="fa fa-twitter"
                                    aria-hidden="true"></i></a></li>
                        <li><a href="https://www.instagram.com/briskbrain_technologies" target="_blank" aria-label="Follow us on Instagram"><i class="fa fa-instagram"
                                    aria-hidden="true"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <nav class="navbar main-header navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    @if (optional($setting)->logo)
                        <img src="{{ optional($setting)->logo }}" class="img-logo" alt="BriskBrain Technologies Logo">
                    @endif
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false"
                    aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
                <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                    <ul class="mr-auto navbar-nav">
                        <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item {{ request()->is('about') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/about') }}">About</a>
                        </li>
                        <li class="nav-item dropdown {{ request()->is('services', '*-development') ? 'active' : '' }}">
                            <a href="{{ url('services') }}" class="nav-link dropdown-toggle">Services</a>
                            <div class="dropdown-menu" aria-labelledby="dropdown2">
                                <div class="inner">
                                    <a class="dropdown-item" href="{{ url('laravel-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>Laravel Development</a>
                                    <a class="dropdown-item" href="{{ url('yii-yii2-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>Yii/Yii2 Framework
                                        Development</a>
                                    <a class="dropdown-item" href="{{ url('codeigniter-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>CodeIgniter Development</a>
                                    <a class="dropdown-item" href="{{ url('python-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>Python Development</a>
                                    <a class="dropdown-item" href="{{ url('magento-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>Magento e-Commerce
                                        Development</a>
                                    <a class="dropdown-item" href="{{ url('wordpress-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>WordPress Development</a>
                                    <a class="dropdown-item" href="{{ url('custom-php-development') }}"><i
                                            class="fa fa-angle-right" aria-hidden="true"></i>Custom PHP Development</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item {{ request()->is('portfolio') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('portfolio') }}">Portfolio</a>
                        </li>
                        <li class="nav-item {{ request()->is('blog', 'blogsingle/*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('blog') }}">Blog</a>
                        </li>
                        <li class="nav-item {{ request()->is('contact') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('contact') }}">Contacts</a>
                        </li>
                    </ul>
                    <ul class="navbar-right d-flex">
                        <li><a href="#myModal" data-toggle="modal">Get a Free Quote</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        @if (session('message'))
            <div class="alert alert-danger">
                {{ session('message') }}
            </div>
        @endif
        @php($quoteOld = $errors->quote->any())
        <div id="myModal" class="modal fade bb-qform" tabindex="-1" role="dialog" aria-labelledby="bb-qform-title" data-lenis-prevent>
            <div class="modal-dialog bb-qform__dialog" role="document">
                <form action="{{ route('submit.form') }}" method="POST" class="modal-content bb-qform__content">
                    @csrf
                    <div class="bb-qform__head">
                        <span class="bb-qform__glow" aria-hidden="true"></span>
                        <button type="button" class="bb-qform__close" data-dismiss="modal" aria-label="Close">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                        <p class="bb-qform__eyebrow">Free quote</p>
                        <h4 class="bb-qform__title" id="bb-qform-title">Let's build something great</h4>
                        <p class="bb-qform__lead">Tell us about your project and we'll get back to you with a plan and an estimate.</p>
                    </div>

                    <div class="bb-qform__body">
                        <div class="bb-qform__grid">
                            <div class="bb-qform__field">
                                <label for="name">Your Name</label>
                                <input name="name" id="name" type="text" autocomplete="name" placeholder="John Smith"
                                    value="{{ $quoteOld ? old('name') : '' }}" required>
                            </div>
                            <div class="bb-qform__field">
                                <label for="email">Email Address</label>
                                <input name="email" id="email" type="email" autocomplete="email" placeholder="you@company.com"
                                    value="{{ $quoteOld ? old('email') : '' }}" required>
                            </div>
                            <div class="bb-qform__field">
                                <label for="number">Contact Number</label>
                                <input name="number" id="number" type="text" autocomplete="tel" placeholder="+1 555 000 0000"
                                    value="{{ $quoteOld ? old('number') : '' }}" required>
                            </div>
                            <div class="bb-qform__field">
                                <label for="country">Country</label>
                                <input name="country" id="country" type="text" autocomplete="country-name" placeholder="United States"
                                    value="{{ $quoteOld ? old('country') : '' }}" required>
                            </div>
                            <div class="bb-qform__field">
                                <label for="company">Company Name</label>
                                <input name="company" id="company" type="text" autocomplete="organization" placeholder="Acme Inc."
                                    value="{{ $quoteOld ? old('company') : '' }}" required>
                            </div>
                            <div class="bb-qform__field">
                                <label for="designation">Your Designation</label>
                                <input name="designation" id="designation" type="text" autocomplete="organization-title" placeholder="Founder, CTO, Manager…"
                                    value="{{ $quoteOld ? old('designation') : '' }}" required>
                            </div>
                            <div class="bb-qform__field bb-qform__field--full">
                                <label for="requirement">Requirement Type</label>
                                <input name="requirement" id="requirement" type="text" list="bb-qform-requirements"
                                    placeholder="Website, web app, mobile app, e-commerce…"
                                    value="{{ $quoteOld ? old('requirement') : '' }}" required>
                                <datalist id="bb-qform-requirements">
                                    <option value="Website Development">
                                    <option value="Web Application">
                                    <option value="Mobile App">
                                    <option value="E-commerce Store">
                                    <option value="Laravel Development">
                                    <option value="WordPress Development">
                                    <option value="Python Development">
                                    <option value="Maintenance &amp; Support">
                                </datalist>
                            </div>
                            <div class="bb-qform__field bb-qform__field--full">
                                <label for="description">Project Details</label>
                                <textarea name="description" id="description" rows="4"
                                    placeholder="What do you need, your timeline and budget" required>{{ $quoteOld ? old('description') : '' }}</textarea>
                            </div>
                        </div>

                        {{-- Spam traps, checked in HomeController::submitForm --}}
                        <div style="display: none;" aria-hidden="true">
                            <input type="text" name="honeypot" id="honeypot" value="" tabindex="-1" autocomplete="off">
                            <input type="checkbox" name="faxonly" id="faxonly" tabindex="-1">
                        </div>
                        <input type="hidden" id="foo" name="foo" value="1">
                        <input type="hidden" id="timestamp" name="timestamp" value="{{ time() }}">

                        @if (config('services.recaptcha.site_key'))
                            <div class="bb-qform__captcha">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                <p class="bb-qform__error" id="quote-captcha-error" role="alert" hidden>
                                    Please confirm that you are not a robot.
                                </p>
                            </div>
                        @endif
                        @if ($quoteOld)
                            <ul class="bb-qform__error" role="alert">
                                @foreach ($errors->quote->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="bb-qform__foot">
                        <p class="bb-qform__note"><i class="bi bi-shield-lock" aria-hidden="true"></i> Your details stay private with us.</p>
                        <button type="submit" id="submitBtn" class="bb-qform__submit">
                            Get my quote <i class="bi bi-send" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>



    </header>
    @if (config('services.recaptcha.site_key'))
        <script>
            // Shared Google reCAPTCHA v2 loader for every form on the page (quote popup, contact form).
            // The API script is fetched once, on demand, and each .g-recaptcha box gets its own widget.
            window.bbRecaptcha = (function() {
                let requested = false;

                function renderAll() {
                    document.querySelectorAll('.g-recaptcha').forEach(function(el) {
                        if (el.dataset.widgetId === undefined) {
                            el.dataset.widgetId = grecaptcha.render(el, { sitekey: el.dataset.sitekey });
                        }
                    });
                }
                window.bbRecaptchaOnload = renderAll;

                return {
                    load: function() {
                        if (requested) {
                            if (window.grecaptcha && grecaptcha.render) renderAll();
                            return;
                        }
                        requested = true;
                        const script = document.createElement('script');
                        script.src = 'https://www.google.com/recaptcha/api.js?onload=bbRecaptchaOnload&render=explicit';
                        script.async = true;
                        script.defer = true;
                        document.head.appendChild(script);
                    },
                    // null: the container has no captcha; '': box not ticked yet; otherwise the token.
                    response: function(container) {
                        const el = container.querySelector('.g-recaptcha');
                        if (!el) return null;
                        if (!window.grecaptcha || el.dataset.widgetId === undefined) return '';
                        return grecaptcha.getResponse(Number(el.dataset.widgetId));
                    }
                };
            })();
        </script>
    @endif
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("foo").value = "2";
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const quoteModal = document.getElementById("myModal");

            // Load Google reCAPTCHA only when the quote popup is about to be used.
            document.addEventListener("click", function(event) {
                if (event.target.closest('a[href="#myModal"], [data-target="#myModal"]') && window.bbRecaptcha) {
                    window.bbRecaptcha.load();
                }
            });
            quoteModal.addEventListener("focusin", function() {
                if (window.bbRecaptcha) window.bbRecaptcha.load();
            });

            @if ($errors->quote->any())
                // Server rejected the quote form: reopen the popup so the visitor sees why.
                if (window.bbRecaptcha) window.bbRecaptcha.load();
                if (window.jQuery) jQuery(quoteModal).modal("show");
            @endif

            document.getElementById("submitBtn").addEventListener("click", function(event) {
                if (!validateForm()) {
                    event.preventDefault();
                    return;
                }

                const captchaError = document.getElementById("quote-captcha-error");
                const captcha = window.bbRecaptcha ? window.bbRecaptcha.response(quoteModal) : null;
                if (captcha === '') {
                    event.preventDefault();
                    if (captchaError) captchaError.hidden = false;
                    return;
                }
                if (captchaError) captchaError.hidden = true;

                document.getElementById("loader1").style.display = "block";
            });

            function validateForm() {
                const inputs = document.querySelectorAll("#myModal input[required], #myModal textarea[required]");
                let isValid = true;

                for (let i = 0; i < inputs.length; i++) {
                    if (!inputs[i].value.trim()) {
                        inputs[i].reportValidity();
                        isValid = false;
                    }
                }

                const emailInput = document.getElementById('email');
                if (!emailInput.value.includes("@")) {
                    emailInput.setCustomValidity("Please enter a valid email address");
                    emailInput.reportValidity();
                    isValid = false;
                } else {
                    emailInput.setCustomValidity("");
                }

                return isValid;
            }
        });
    </script>
