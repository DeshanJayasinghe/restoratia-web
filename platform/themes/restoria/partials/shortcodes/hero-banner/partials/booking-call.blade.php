@php
    $bookingPhone = theme_option('booking_phone');
@endphp

@if ($bookingPhone)
    <div class="banner-call">
        <span class="line"></span>

        <ul class="call-ul">
            <li>
                <a href="tel:{{ $bookingPhone }}">
                    {{ __('Booking') }} : {{ $bookingPhone }}
                </a>
            </li>
        </ul>

        <span class="line"></span>
    </div>
@endif
