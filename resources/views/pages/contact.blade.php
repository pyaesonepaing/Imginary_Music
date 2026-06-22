@extends('layouts.store', ['title' => 'Contact Us'])

@section('content')
<div class="rv-container page-wrap">
    <section class="contact-split">
        <div class="contact-split__left">
            <span class="page-badge">Contact Us</span>
            <h1>Let’s talk about your music journey</h1>
            <p class="contact-split__lead">
                Whether you need help with an order, have a rental question, or want guidance on choosing the right instrument,
                our team is here to help.
            </p>

            <div class="contact-info-list">
                <div class="contact-info-item">
                    <div class="contact-info-item__icon">✉️</div>
                    <div>
                        <h3>Email Support</h3>
                        <p>Send us your questions anytime and we’ll respond as soon as possible.</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">🎵</div>
                    <div>
                        <h3>Product & Rental Help</h3>
                        <p>Get support for buying instruments, rentals, returns, and payment issues.</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">⚡</div>
                    <div>
                        <h3>Fast Response</h3>
                        <p>We aim to make your experience smooth, friendly, and reliable.</p>
                    </div>
                </div>
            </div>

            <div class="contact-note-box">
                <strong>Need quick help?</strong>
                <p>
                    You can also visit our Help Center or check the FAQ page for common answers before sending a message.
                </p>
            </div>
        </div>

        <div class="contact-split__right">
            <div class="page-card contact-form-card">
                <div class="contact-form-card__head">
                    <h2>Send a Message</h2>
                    <p>Fill in the form and we’ll get back to you soon.</p>
                </div>

                @if(session('success'))
                    <div class="rv-alert rv-alert--success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="rv-alert rv-alert--error">
                        <ul style="margin-left:18px;">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="contact-form">
                    @csrf

                    <div class="page-grid2">
                        <div>
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->first_name ?? '') }}" required>
                        </div>
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                        </div>
                    </div>

                    <div style="margin-top:14px;">
                        <label>Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="What can we help you with?">
                    </div>

                    <div style="margin-top:14px;">
                        <label>Message</label>
                        <textarea name="message" rows="7" required placeholder="Write your message here...">{{ old('message') }}</textarea>
                    </div>

                    <div style="margin-top:18px;">
                        <button class="btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection