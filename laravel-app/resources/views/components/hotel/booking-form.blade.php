@props(['detailed' => false])

@if ($detailed)
    <div
        id="booking-request-form"
        class="booking-request"
        data-confirmation-url="{{ route('booking.confirmation') }}"
    >
        <div class="booking-request-fields">
            <div class="booking-request-field">
                <label for="request-check-in">Check in</label>
                <input id="request-check-in" name="check_in" type="date" required>
                <span id="booking-error-check_in" class="booking-field-error" data-error-for="check_in"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-check-out">Check out</label>
                <input id="request-check-out" name="check_out" type="date" required>
                <span id="booking-error-check_out" class="booking-field-error" data-error-for="check_out"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-room-type">Room type</label>
                <select id="request-room-type" name="room_type" required>
                    @foreach (config('booking.rooms') as $key => $room)
                        <option
                            value="{{ $key }}"
                            data-capacity="{{ $room['capacity'] }}"
                            data-inventory="{{ $room['inventory'] }}"
                            data-base-price="{{ $room['base_price'] }}"
                            data-full-board-min="{{ $room['full_board_extra']['min'] }}"
                            data-full-board-max="{{ $room['full_board_extra']['max'] }}"
                        >{{ $room['label'] }}</option>
                    @endforeach
                </select>
                <span id="booking-error-room_type" class="booking-field-error" data-error-for="room_type"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-room-count">Rooms</label>
                <input id="request-room-count" name="room_count" type="number" min="1" step="1" value="1" required>
                <span class="booking-inventory-note" id="booking-inventory-note"></span>
                <span id="booking-error-room_count" class="booking-field-error" data-error-for="room_count"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-guests">Guests per room</label>
                <select id="request-guests" name="guests" required>
                    <option value="1">1 guest</option>
                    <option value="2">2 guests</option>
                </select>
                <span id="booking-error-guests" class="booking-field-error" data-error-for="guests"></span>
            </div>

            <fieldset class="booking-board-field" aria-describedby="booking-error-board">
                <legend>Board</legend>
                <div class="booking-board-options">
                    @foreach (config('booking.boards') as $key => $board)
                        <label class="booking-board-card">
                            <input
                                type="radio"
                                name="board"
                                value="{{ $key }}"
                                data-label="{{ $board['label'] }}"
                                data-meals="{{ $board['meals'] }}"
                                data-extra-min="{{ $board['extra']['min'] ?? 0 }}"
                                data-extra-max="{{ $board['extra']['max'] ?? 0 }}"
                                @checked($loop->first)
                            >
                            <span>
                                <strong>{{ $board['label'] }}</strong>
                                <small>{{ $board['meals'] }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
                <span id="booking-error-board" class="booking-field-error" data-error-for="board"></span>
            </fieldset>

            <div class="booking-request-field">
                <label for="request-full-name">Full name</label>
                <input id="request-full-name" name="full_name" type="text" autocomplete="name" required>
                <span id="booking-error-full_name" class="booking-field-error" data-error-for="full_name"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-email">Email</label>
                <input id="request-email" name="email" type="email" autocomplete="email" required>
                <span id="booking-error-email" class="booking-field-error" data-error-for="email"></span>
            </div>
            <div class="booking-request-field">
                <label for="request-phone">Phone</label>
                <input id="request-phone" name="phone" type="tel" autocomplete="tel" required>
                <span id="booking-error-phone" class="booking-field-error" data-error-for="phone"></span>
            </div>
            <div class="booking-request-field booking-requests-field">
                <label for="request-special">Special requests</label>
                <textarea id="request-special" name="special_requests" rows="3" maxlength="1000"></textarea>
            </div>
        </div>

        <aside class="booking-summary">
            <details class="booking-summary-details">
                <summary>Price summary <span id="booking-summary-total">UGX 200,000</span></summary>
                <dl>
                    <div><dt>Nights</dt><dd id="booking-summary-nights">Select your dates</dd></div>
                    <div><dt>Room rate</dt><dd id="booking-summary-room-rate">UGX 200,000 / night</dd></div>
                    <div><dt>Board extra</dt><dd id="booking-summary-board-extra">UGX 50,000 / night</dd></div>
                    <div class="booking-summary-total"><dt>Total</dt><dd id="booking-summary-total-detail">UGX 200,000</dd></div>
                </dl>
            </details>
            <p class="booking-demo-note">
                Preview only. Room inventory and prices are sample data; nothing is submitted and no room is reserved.
            </p>
            <p class="booking-submit-error" id="booking-submit-error" role="alert" hidden></p>
            <button class="btn booking-submit" type="button" disabled>Generate preview</button>
            <noscript>
                <p class="booking-demo-note">Enable JavaScript to generate this local preview. No booking is submitted.</p>
            </noscript>
        </aside>
    </div>
@else
    <form
        id="book"
        class="book booking-form"
        data-whatsapp-url="{{ config('ihunde.contact.whatsapp_href') }}"
        aria-labelledby="booking-form-title"
    >
        <div class="booking-form-heading">
            <h2 id="booking-form-title">Plan your stay</h2>
            <p>Each room accommodates a maximum of two guests. Rates are per guest per night.</p>
        </div>

        <div class="booking-field">
            <label for="ci">Check-in</label>
            <input id="ci" name="check_in" type="date" min="{{ now()->toDateString() }}" required>
        </div>
        <div class="booking-field">
            <label for="co">Check-out</label>
            <input id="co" name="check_out" type="date" min="{{ now()->addDay()->toDateString() }}" required>
        </div>
        <div class="booking-field">
            <label for="room-type">Room type</label>
            <select id="room-type" name="room_type" required>
                <option value="Single room">Single room</option>
                <option value="Double room">Double room</option>
            </select>
        </div>
        <div class="booking-field">
            <label for="rooms">Number of rooms</label>
            <input id="rooms" name="rooms" type="number" min="1" step="1" value="1" required>
        </div>
        <div class="booking-field">
            <label for="guests-per-room">Guests per room</label>
            <select id="guests-per-room" name="guests_per_room" required>
                <option value="1">1 guest</option>
                <option value="2">2 guests</option>
            </select>
        </div>
        <div class="booking-field">
            <label for="rate-plan">Rate plan</label>
            <select id="rate-plan" name="rate_plan" required>
                @foreach (config('ihunde.offers') as $offer)
                    <option value="{{ $offer['id'] }}" data-rate="{{ $offer['price_value'] }}">
                        {{ $offer['name'] }} — {{ $offer['price'] }} per guest/night
                    </option>
                @endforeach
            </select>
        </div>
        <div class="booking-field">
            <label for="guest-name">Your name</label>
            <input id="guest-name" name="guest_name" type="text" autocomplete="name" required>
        </div>
        <div class="booking-field">
            <label for="guest-phone">Phone number</label>
            <input id="guest-phone" name="guest_phone" type="tel" autocomplete="tel" required>
        </div>
        <div class="booking-field">
            <label for="guest-email">Email (optional)</label>
            <input id="guest-email" name="guest_email" type="email" autocomplete="email">
        </div>

        <div class="booking-form-summary">
            <div>
                <p class="booking-total-label">Estimated total</p>
                <p id="booking-estimate" class="booking-total" aria-live="polite" aria-atomic="true">
                    Choose your dates to calculate an estimate.
                </p>
                <p class="booking-disclaimer">
                    This is an estimate, not a live availability check or confirmed reservation. Meal inclusions and final pricing must be confirmed by the lodge.
                </p>
            </div>
            <a
                id="booking-whatsapp"
                class="btn"
                href="{{ config('ihunde.contact.whatsapp_href') }}?text={{ urlencode('Hello Ihunde Farm Lodge, I would like to enquire about room availability and rates.') }}"
                target="_blank"
                rel="noopener noreferrer"
            >Send enquiry on WhatsApp</a>
        </div>
    </form>
@endif
