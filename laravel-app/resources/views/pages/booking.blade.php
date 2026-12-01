@extends('layouts.hotel')

@section('title', 'Booking Preview | Ihunde Farm Lodge')
@section('meta_description', 'Preview sample stay details and estimated prices for Ihunde Farm Lodge. This page does not submit a booking or reserve a room.')

@section('content')
    <main id="main" class="stay-page booking-page">
        <section class="stay-hero">
            <div class="wrap">
                <p class="stay-eyebrow">Ihunde Farm Lodge · {{ config('ihunde.contact.location') }}</p>
                <h1>Booking preview</h1>
                <p class="stay-lead">Review a sample estimate using mock room inventory and prices. This preview does not contact the lodge or reserve a room.</p>
            </div>
        </section>

        <section class="stay-section">
            <div class="wrap">
                <x-hotel.booking-form :detailed="true" />
            </div>
        </section>

        <section class="stay-section stay-tint booking-contact">
            <div class="wrap">
                <h2>Make a real booking</h2>
                <p>This preview does not submit a booking, check live availability, reserve a room, or send an email. Contact the lodge directly to make a real booking.</p>
                <p>Need help? Call <a href="{{ config('ihunde.contact.phone_href') }}">{{ config('ihunde.contact.phone') }}</a> or email <a href="mailto:{{ config('ihunde.contact.email') }}">{{ config('ihunde.contact.email') }}</a>.</p>
            </div>
        </section>
    </main>
@endsection
