{{-- Vertical enquiry tab (matches the mockup) --}}
<button type="button" class="kv-rail" data-kv-open="offer" aria-label="Enquiry Now">
  <svg class="kv-rail__shape" viewBox="0 0 62 319" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <path d="M62 0C61.8 0.7 61.7 1.7 60.8 4.0C59.9 6.3 58.5 10.7 56.8 14.0C55.0 17.3 53.1 20.7 50.3 24.0C47.5 27.3 44.2 30.7 40.1 34.0C36.0 37.3 29.8 40.7 25.4 44.0C21.0 47.3 17.1 50.7 13.9 54.0C10.7 57.3 8.4 60.7 6.4 64.0C4.4 67.3 3.0 70.7 2.0 74.0C0.9 77.3 0.4 82.3 0.1 84.0V244C0.3 245.7 0.9 250.7 2.0 254.0C3.1 257.3 4.6 260.7 6.7 264.0C8.8 267.3 11.2 270.7 14.5 274.0C17.8 277.3 22.1 280.7 26.7 284.0C31.2 287.3 37.6 290.7 41.8 294.0C46.0 297.3 49.2 301.0 51.8 304.0C54.4 307.0 55.5 309.5 57.2 312.0C58.9 314.5 61.2 317.8 62.0 319.0Z"/>
  </svg>
  <span class="kv-rail__label">Enquiry Now</span>
</button>
@if ($showEnquirySanta)
  @include('partials.chrome.enquiry-santa')
@endif
