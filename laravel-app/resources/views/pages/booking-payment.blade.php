@extends('layouts.hotel')

@section('title', $paymentMethod . ' | Ihunde Farm Lodge')
@section('meta_description', 'Booking payment options for Ihunde Farm Lodge.')

@section('content')
    <main id="main" class="stay-page booking-page booking-payment-page">
        <section class="stay-hero">
            <div class="wrap">
                <p class="stay-eyebrow">Booking payment</p>
                <h1>{{ $paymentMethod }}</h1>
                <p class="stay-lead">Payment is not available in this front-end preview.</p>
            </div>
        </section>
        <section class="stay-section">
            <div class="wrap">
                <p>No payment is attempted or collected. Payment processing is not connected in this preview.</p>
                <a class="btn" href="{{ route('booking') }}">Return to booking</a>
            </div>
        </section>
    </main>
@endsection
