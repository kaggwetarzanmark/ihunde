@extends('layouts.hotel')

@section('title', 'Booking Preview | Ihunde Farm Lodge')
@section('meta_description', 'Review a local booking preview for Ihunde Farm Lodge. No reservation is submitted.')

@section('content')
    <main id="main" class="stay-page booking-page booking-confirmation-page">
        <section class="stay-hero">
            <div class="wrap">
                <p class="stay-eyebrow">Ihunde Farm Lodge · {{ config('ihunde.contact.location') }}</p>
                <h1>Booking preview</h1>
                <p class="stay-lead">This sample is stored only in this browser session. It is not sent to the lodge and does not reserve a room.</p>
            </div>
        </section>

        <section class="stay-section">
            <div class="wrap booking-confirmation-wrap">
                <article class="booking-confirmation-card">
                    <div class="booking-confirmation-heading">
                        <div>
                            <p class="stay-eyebrow">Preview ID</p>
                            <p class="booking-reference" id="confirmation-reference">No preview generated</p>
                        </div>
                        <span class="booking-status">Preview only - not submitted</span>
                    </div>

                    <div id="confirmation-summary" class="booking-confirmation-summary" aria-live="polite">
                        <p>Your stay summary will appear here.</p>
                    </div>
                    <p class="booking-confirmation-note">
                        No booking request was sent, no room was reserved, and no confirmation email will be sent. Contact the lodge directly to make a real booking.
                    </p>
                    <div class="booking-confirmation-actions">
                        <a class="btn o" href="{{ route('booking.payment.later') }}">Preview pay-later option</a>
                        <a class="btn" href="{{ route('booking.payment.pesapal') }}">Preview PesaPal option</a>
                    </div>
                    <p class="booking-demo-note">Payments are not connected in this preview.</p>
                </article>
            </div>
        </section>
    </main>
@endsection
