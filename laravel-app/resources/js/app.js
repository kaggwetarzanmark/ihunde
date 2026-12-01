const header = document.getElementById('hd');
const mobileMenu = document.getElementById('mnav');
const menuOpenButton = document.querySelector('[data-m="open"]');
const menuCloseButton = document.querySelector('[data-m="close"]');
const isHomePage = document.body.dataset.homepage === 'true';
const cookieNotice = document.getElementById('cookie-notice');
const cookieDismissButton = document.querySelector('[data-cookie-dismiss]');
const cookieNoticeValue = 'ihunde_cookie_notice=acknowledged';

function updateHeader() {
    header?.classList.toggle('solid', !isHomePage || window.scrollY > 60);
}

function setMobileMenuOpen(isOpen) {
    if (!mobileMenu || !menuOpenButton) return;

    mobileMenu.classList.toggle('open', isOpen);
    mobileMenu.setAttribute('aria-hidden', String(!isOpen));
    mobileMenu.inert = !isOpen;
    menuOpenButton.setAttribute('aria-expanded', String(isOpen));

    if (isOpen) {
        menuCloseButton?.focus();
    } else {
        menuOpenButton.focus();
    }
}

updateHeader();
window.addEventListener('scroll', updateHeader, { passive: true });

menuOpenButton?.addEventListener('click', () => setMobileMenuOpen(true));
menuCloseButton?.addEventListener('click', () => setMobileMenuOpen(false));

mobileMenu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMobileMenuOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && mobileMenu?.classList.contains('open')) {
        setMobileMenuOpen(false);
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth > 1120 && mobileMenu?.classList.contains('open')) {
        setMobileMenuOpen(false);
    }
});

const checkIn = document.getElementById('ci');
const checkOut = document.getElementById('co');
const bookingForm = document.getElementById('book');
const bookingEstimate = document.getElementById('booking-estimate');
const bookingWhatsApp = document.getElementById('booking-whatsapp');
const bookingRooms = document.getElementById('rooms');
const bookingGuestsPerRoom = document.getElementById('guests-per-room');
const bookingRoomType = document.getElementById('room-type');
const bookingRatePlan = document.getElementById('rate-plan');
const bookingGuestName = document.getElementById('guest-name');
const bookingGuestPhone = document.getElementById('guest-phone');
const bookingGuestEmail = document.getElementById('guest-email');

function formatBookingPrice(value) {
    return `UGX ${new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(value)}`;
}

function updateCheckOutMinimum() {
    if (!checkIn || !checkOut || !checkIn.value) return;

    const earliestCheckOut = new Date(`${checkIn.value}T00:00:00`);
    earliestCheckOut.setDate(earliestCheckOut.getDate() + 1);
    checkOut.min = [
        earliestCheckOut.getFullYear(),
        String(earliestCheckOut.getMonth() + 1).padStart(2, '0'),
        String(earliestCheckOut.getDate()).padStart(2, '0'),
    ].join('-');

    if (checkOut.value && checkOut.value < checkOut.min) {
        checkOut.value = '';
    }
}

function formatBookingDate(value) {
    return new Date(`${value}T00:00:00`).toLocaleDateString('en-UG', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function resetBookingWhatsApp() {
    if (!bookingForm || !bookingWhatsApp) return;

    const whatsappUrl = new URL(bookingForm.dataset.whatsappUrl);
    whatsappUrl.searchParams.set(
        'text',
        'Hello Ihunde Farm Lodge, I would like to enquire about room availability and rates.'
    );
    bookingWhatsApp.href = whatsappUrl.toString();
}

function updateBookingDetails() {
    if (!bookingForm || !bookingEstimate || !bookingWhatsApp || !checkIn || !checkOut) return;

    resetBookingWhatsApp();
    bookingRooms.setCustomValidity('');

    if (!checkIn.value || !checkOut.value) {
        bookingEstimate.textContent = 'Choose your dates to calculate an estimate.';
        return;
    }

    const nights = (Date.parse(`${checkOut.value}T00:00:00Z`) - Date.parse(`${checkIn.value}T00:00:00Z`)) / 86400000;
    const rooms = Number(bookingRooms.value);
    const guestsPerRoom = Number(bookingGuestsPerRoom.value);
    const selectedRate = bookingRatePlan.selectedOptions[0];
    const rate = Number(selectedRate.dataset.rate);
    const guests = rooms * guestsPerRoom;
    const total = nights * guests * rate;

    if (!Number.isInteger(nights) || nights < 1 || !Number.isSafeInteger(rooms) || rooms < 1 ||
        !Number.isSafeInteger(guests) || !Number.isSafeInteger(total)) {
        bookingRooms.setCustomValidity('Enter a smaller, whole number of rooms to calculate this estimate.');
        bookingEstimate.textContent = 'Check your stay details to calculate an estimate.';
        return;
    }

    const formattedTotal = new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(total);
    bookingEstimate.textContent = `UGX ${formattedTotal} · ${nights} ${nights === 1 ? 'night' : 'nights'} · ${guests} ${guests === 1 ? 'guest' : 'guests'}`;

    if (!bookingForm.checkValidity()) return;

    const message = [
        'Hello Ihunde Farm Lodge, I would like to enquire about a stay.',
        `Name: ${bookingGuestName.value.trim()}`,
        `Phone: ${bookingGuestPhone.value.trim()}`,
        bookingGuestEmail.value.trim() ? `Email: ${bookingGuestEmail.value.trim()}` : null,
        `Check-in: ${formatBookingDate(checkIn.value)}`,
        `Check-out: ${formatBookingDate(checkOut.value)}`,
        `Nights: ${nights}`,
        `Room: ${bookingRoomType.value} × ${rooms}`,
        `Guests per room: ${guestsPerRoom} (${guests} total)`,
        `Rate plan: ${selectedRate.textContent.trim()}`,
        `Estimated total: UGX ${formattedTotal}`,
        'Please confirm availability, meal inclusions and the final price. This is an enquiry, not a confirmed booking.',
    ].filter(Boolean).join('\n');

    const whatsappUrl = new URL(bookingForm.dataset.whatsappUrl);
    whatsappUrl.searchParams.set('text', message);
    bookingWhatsApp.href = whatsappUrl.toString();
}

if (bookingForm) {
    updateCheckOutMinimum();
    updateBookingDetails();

    checkIn?.addEventListener('change', () => {
        updateCheckOutMinimum();
        updateBookingDetails();
    });
    bookingForm.addEventListener('input', updateBookingDetails);
    bookingForm.addEventListener('change', updateBookingDetails);
    bookingForm.addEventListener('submit', (event) => event.preventDefault());
    bookingWhatsApp?.addEventListener('click', (event) => {
        if (!bookingForm.checkValidity()) {
            event.preventDefault();
            bookingForm.reportValidity();
        }
    });
}

const bookingRequestForm = document.getElementById('booking-request-form');

if (bookingRequestForm) {
    const field = (name) => bookingRequestForm.querySelector(`[name="${name}"]`);
    const checkIn = field('check_in');
    const checkOut = field('check_out');
    const roomType = field('room_type');
    const roomCount = field('room_count');
    const guests = field('guests');
    const boardOptions = bookingRequestForm.querySelectorAll('[name="board"]');
    const fullName = field('full_name');
    const email = field('email');
    const phone = field('phone');
    const submitButton = bookingRequestForm.querySelector('.booking-submit');
    const submitError = document.getElementById('booking-submit-error');
    const summaryDetails = bookingRequestForm.querySelector('.booking-summary-details');
    const storageKey = 'ihunde_booking_preview';

    function bookingDateInputValue(date) {
        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0'),
        ].join('-');
    }

    function selectedRoom() {
        return roomType.selectedOptions[0];
    }

    function selectedBoard() {
        return bookingRequestForm.querySelector('[name="board"]:checked');
    }

    function updateRoomLimits() {
        const room = selectedRoom();
        const capacity = Number(room.dataset.capacity);
        const inventory = Number(room.dataset.inventory);

        Array.from(guests.options).forEach((option) => {
            option.disabled = Number(option.value) > capacity;
        });
        guests.value = '1';
        roomCount.max = String(inventory);
        document.getElementById('booking-inventory-note').textContent =
            `${inventory} rooms in sample inventory`;
        updateBookingSummary();
    }

    function updateBookingSummary() {
        const room = selectedRoom();
        const board = selectedBoard();
        const nights = checkIn.value && checkOut.value
            ? (Date.parse(`${checkOut.value}T00:00:00Z`) - Date.parse(`${checkIn.value}T00:00:00Z`)) / 86400000
            : 0;
        const count = Number(roomCount.value) || 1;
        const roomRate = Number(room.dataset.basePrice);
        let boardMin = 0;
        let boardMax = 0;

        if (board?.value === 'half_board') {
            boardMin = Number(board.dataset.extraMin);
            boardMax = Number(board.dataset.extraMax);
        } else if (board?.value === 'full_board') {
            boardMin = Number(room.dataset.fullBoardMin);
            boardMax = Number(room.dataset.fullBoardMax);
        }

        const validNights = Number.isInteger(nights) && nights > 0;
        const totalMin = validNights ? nights * count * (roomRate + boardMin) : roomRate + boardMin;
        const totalMax = validNights ? nights * count * (roomRate + boardMax) : roomRate + boardMax;
        const range = (min, max) => min === max ? formatBookingPrice(min) : `${formatBookingPrice(min)} to ${formatBookingPrice(max)}`;

        document.getElementById('booking-summary-nights').textContent =
            validNights ? `${nights} ${nights === 1 ? 'night' : 'nights'}` : 'Select valid dates';
        document.getElementById('booking-summary-room-rate').textContent =
            `${formatBookingPrice(roomRate)} / room / night`;
        document.getElementById('booking-summary-board-extra').textContent =
            `${range(boardMin, boardMax)} / room / night`;
        document.getElementById('booking-summary-total').textContent = range(totalMin, totalMax);
        document.getElementById('booking-summary-total-detail').textContent =
            `${range(totalMin, totalMax)}${validNights ? '' : ' / night'}`;
    }

    function setFieldError(name, message) {
        const field = name === 'board'
            ? bookingRequestForm.querySelector('.booking-board-field')
            : bookingRequestForm.querySelector(`[name="${name}"]`);
        const error = bookingRequestForm.querySelector(`[data-error-for="${name}"]`);

        if (field) {
            field.setAttribute('aria-describedby', error.id);
            field.setAttribute('aria-invalid', String(Boolean(message)));
        }
        error.textContent = message;
        error.hidden = !message;
    }

    function validateBookingRequest() {
        const errors = {};
        const today = bookingDateInputValue(new Date());
        const room = selectedRoom();
        const inventory = Number(room.dataset.inventory);
        const capacity = Number(room.dataset.capacity);
        const phoneDigits = phone.value.replace(/\D/g, '');

        if (!checkIn.value) errors.check_in = 'Choose a check-in date.';
        else if (checkIn.value < today) errors.check_in = 'Check-in cannot be in the past.';

        if (!checkOut.value) errors.check_out = 'Choose a check-out date.';
        else if (checkIn.value && checkOut.value <= checkIn.value) {
            errors.check_out = 'Check-out must be after check-in.';
        } else if (checkOut.value < today) {
            errors.check_out = 'Check-out cannot be in the past.';
        }

        if (!Number.isInteger(Number(roomCount.value)) || Number(roomCount.value) < 1 ||
            Number(roomCount.value) > inventory) {
            errors.room_count = `Choose between 1 and ${inventory} rooms.`;
        }
        if (!guests.value || Number(guests.value) > capacity) {
            errors.guests = `This room allows up to ${capacity} ${capacity === 1 ? 'guest' : 'guests'}.`;
        }
        if (!selectedBoard()) errors.board = 'Choose a board option.';
        if (!fullName.value.trim()) errors.full_name = 'Enter your full name.';
        if (!email.value.trim() || email.validity.typeMismatch) {
            errors.email = 'Enter a valid email address.';
        }
        if (!/^\+?[0-9\s()-]+$/.test(phone.value.trim()) || phoneDigits.length < 9 || phoneDigits.length > 15) {
            errors.phone = 'Enter a valid phone number with 9 to 15 digits.';
        }

        ['check_in', 'check_out', 'room_type', 'room_count', 'guests', 'board', 'full_name', 'email', 'phone']
            .forEach((name) => setFieldError(name, errors[name] || ''));

        return errors;
    }

    function formatConfirmationDate(value) {
        return new Date(`${value}T00:00:00`).toLocaleDateString('en-UG', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        });
    }

    checkIn.min = bookingDateInputValue(new Date());
    checkOut.min = bookingDateInputValue(new Date(Date.now() + 86400000));
    roomType.addEventListener('change', updateRoomLimits);
    checkIn.addEventListener('change', () => {
        const earliestCheckout = new Date(`${checkIn.value}T00:00:00`);
        earliestCheckout.setDate(earliestCheckout.getDate() + 1);
        checkOut.min = bookingDateInputValue(earliestCheckout);
        if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = '';
        updateBookingSummary();
    });
    [checkOut, roomCount, guests].forEach((field) => {
        field.addEventListener('input', updateBookingSummary);
        field.addEventListener('change', updateBookingSummary);
    });
    boardOptions.forEach((option) => option.addEventListener('change', updateBookingSummary));

    const mobileSummary = window.matchMedia('(max-width: 900px)');
    let attemptedSubmit = false;
    const setSummaryMode = () => {
        summaryDetails.open = !mobileSummary.matches;
    };
    setSummaryMode();
    mobileSummary.addEventListener('change', setSummaryMode);
    updateRoomLimits();

    bookingRequestForm.addEventListener('input', () => {
        updateBookingSummary();
        if (attemptedSubmit) validateBookingRequest();
    });
    bookingRequestForm.addEventListener('change', () => {
        updateBookingSummary();
        if (attemptedSubmit) validateBookingRequest();
    });

    submitButton.addEventListener('click', () => {
        submitError.hidden = true;
        submitError.textContent = '';
        attemptedSubmit = true;

        const errors = validateBookingRequest();
        if (Object.keys(errors).length) {
            const firstInvalid = bookingRequestForm.querySelector('[aria-invalid="true"]');
            (firstInvalid?.matches('fieldset')
                ? firstInvalid.querySelector('input[type="radio"]')
                : firstInvalid)?.focus();
            return;
        }

        const room = selectedRoom();
        const board = selectedBoard();
        const nights = (Date.parse(`${checkOut.value}T00:00:00Z`) -
            Date.parse(`${checkIn.value}T00:00:00Z`)) / 86400000;
        const roomCountValue = Number(roomCount.value);
        const boardMin = board.value === 'full_board'
            ? Number(room.dataset.fullBoardMin)
            : Number(board.dataset.extraMin);
        const boardMax = board.value === 'full_board'
            ? Number(room.dataset.fullBoardMax)
            : Number(board.dataset.extraMax);
        const basePrice = Number(room.dataset.basePrice);
        const reference = `PREVIEW-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${Math.random().toString(36).slice(2, 8).toUpperCase()}`;
        const booking = {
            reference,
            checkIn: formatConfirmationDate(checkIn.value),
            checkOut: formatConfirmationDate(checkOut.value),
            nights,
            room: room.textContent.trim(),
            rooms: roomCountValue,
            guestsPerRoom: Number(guests.value),
            board: `${board.dataset.label}: ${board.dataset.meals}`,
            fullName: fullName.value.trim(),
            email: email.value.trim(),
            phone: phone.value.trim(),
            specialRequests: field('special_requests').value.trim(),
            roomRate: basePrice,
            boardExtraMin: boardMin,
            boardExtraMax: boardMax,
            totalMin: nights * roomCountValue * (basePrice + boardMin),
            totalMax: nights * roomCountValue * (basePrice + boardMax),
        };

        submitButton.disabled = true;
        submitButton.textContent = 'Preparing preview...';

        window.setTimeout(() => {
            try {
                window.sessionStorage.setItem(storageKey, JSON.stringify(booking));
                window.location.assign(bookingRequestForm.dataset.confirmationUrl);
            } catch {
                submitError.textContent = 'We could not prepare the confirmation in this browser. Please try again.';
                submitError.hidden = false;
                submitButton.disabled = false;
                submitButton.textContent = 'Generate preview';
            }
        }, 200);
    });

    submitButton.disabled = false;
}

const confirmationSummary = document.getElementById('confirmation-summary');

if (confirmationSummary) {
    try {
        const booking = JSON.parse(window.sessionStorage.getItem('ihunde_booking_preview') || 'null');
        if (booking) {
            document.getElementById('confirmation-reference').textContent = booking.reference;
            confirmationSummary.replaceChildren();

            const details = [
                ['Guest', booking.fullName],
                ['Stay', `${booking.checkIn} to ${booking.checkOut} (${booking.nights} ${booking.nights === 1 ? 'night' : 'nights'})`],
                ['Room', `${booking.rooms} ${booking.room.toLowerCase()}${booking.rooms === 1 ? '' : 's'}, ${booking.guestsPerRoom} ${booking.guestsPerRoom === 1 ? 'guest' : 'guests'} per room`],
                ['Board', booking.board],
                ['Email', booking.email],
                ['Phone', booking.phone],
                ['Estimated total', booking.totalMin === booking.totalMax
                    ? formatBookingPrice(booking.totalMin)
                    : `${formatBookingPrice(booking.totalMin)} to ${formatBookingPrice(booking.totalMax)}`],
            ];
            if (booking.specialRequests) details.push(['Special requests', booking.specialRequests]);

            const list = document.createElement('dl');
            list.className = 'booking-confirmation-list';
            details.forEach(([label, value]) => {
                const row = document.createElement('div');
                const term = document.createElement('dt');
                const description = document.createElement('dd');
                term.textContent = label;
                description.textContent = value;
                row.append(term, description);
                list.append(row);
            });
            confirmationSummary.append(list);
        } else {
            confirmationSummary.textContent =
                'No preview is available in this browser session. Start a new preview to see a stay summary.';
        }
    } catch {
        confirmationSummary.textContent =
            'The booking preview could not be loaded in this browser. Start a new preview to continue.';
    }
}

if (cookieNotice && !document.cookie.split(';').some((cookie) => cookie.trim() === cookieNoticeValue)) {
    cookieNotice.hidden = false;
    document.body.classList.add('cookie-notice-visible');
}

cookieDismissButton?.addEventListener('click', () => {
    if (!cookieNotice) return;

    const secureAttribute = window.location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${cookieNoticeValue}; Max-Age=31536000; Path=/; SameSite=Lax${secureAttribute}`;
    cookieNotice.hidden = true;
    document.body.classList.remove('cookie-notice-visible');
});
