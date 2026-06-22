@extends('layouts.store', ['title' => 'FAQ'])

@section('content')
<div class="rv-container page-wrap">
    <section class="page-hero small">
        <div class="page-hero__content">
            <span class="page-badge">FAQ</span>
            <h1>Frequently Asked Questions</h1>
            <p>Quick answers to common customer and vendor questions.</p>
        </div>
    </section>

    <section class="page-section faq-list">

        <div class="faq-item">
            <button class="faq-question">How do I rent an instrument?</button>
            <div class="faq-answer">
                <p>Open the instrument details page, choose rental dates, and submit your rental request.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">How do I buy an instrument?</button>
            <div class="faq-answer">
                <p>Add the instrument to your cart, go to checkout, and confirm your order.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">How do loyalty points work?</button>
            <div class="faq-answer">
                <p>You earn loyalty points when you complete eligible orders or rentals on the platform.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Can I request a refund?</button>
            <div class="faq-answer">
                <p>Yes, you can submit a refund request from your customer account, depending on the order or rental conditions.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Can vendors sell instruments on the website?</button>
            <div class="faq-answer">
                <p>Yes, approved vendors can manage their instruments and orders from the vendor dashboard.</p>
            </div>
        </div>

    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', function () {
            this.parentElement.classList.toggle('open');
        });
    });
});
</script>
@endsection