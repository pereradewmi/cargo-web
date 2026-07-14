@extends('components.layout')
@section('content')
        <!-- Page Hero Section -->
        <section class="page-hero track-hero">
            <div class="wave-divider-hero bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="container">
                <h1 class="page-title">TRACK SHIPMENTS</h1>
                <p class="page-subtitle track-hero-subtitle">Stay updated on your shipments' progress.</p>
            </div>
        </section>
        
        <!-- Tracking Section -->
        <section class="tracking-section track-page-section">
            <div class="container animate-on-scroll animate-fadeIn">
                <div class="tracking-grid track-page-grid">
                    <!-- AWB Tracking -->
                    <div class="tracking-card track-page-card animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">AWB TRACKING</h2>
                        <div class="awb-tracking-panel">
                            <form id="awb-tracking-form" class="awb-form" novalidate>
                                <label for="awbNo" class="awb-label">Enter Your AWB No. (Eg: 319-12345678)</label>
                                <div class="awb-input-group">
                                    <input
                                        type="text"
                                        id="awbNo"
                                        name="awbNo"
                                        class="awb-input"
                                        placeholder="Reference Number"
                                        required
                                    >
                                </div>
                                <button type="submit" class="btn btn-primary awb-submit" style="">Track Shipment</button>
                                <p id="awb-feedback" class="awb-feedback" role="status" aria-live="polite"></p>
                            </form>

                            <div id="awb-results" class="awb-results" aria-live="polite">
                                <p class="awb-placeholder">Enter an AWB number to view tracking history.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Agent Code Tracking -->
                    <div class="tracking-card track-page-card animate-on-scroll animate-slideInRight">
                        <h2 class="section-title">AGENT CODE TRACKING</h2>
                        <div class="awb-tracking-panel">
                            <form id="agent-tracking-form" class="awb-form" novalidate>
                                <label for="hawb_number" class="awb-label">Enter Your Agent Code (Eg: XX-XXXXXX)</label>
                                <div class="awb-input-group">
                                    <input
                                        type="text"
                                        id="hawb_number"
                                        name="hawb_number"
                                        class="awb-input"
                                        placeholder="Reference Number"
                                        required
                                    >
                                </div>
                                <button type="submit" class="btn btn-primary awb-submit" style="background-color: #d32f2f;border-color: #d32f2f;margin-top: 12px;width: 50%;padding: 10px;border-radius: 4px;">Track Shipment(s)</button>
                                <p id="agent-feedback" class="awb-feedback" role="status" aria-live="polite"></p>
                            </form>

                            <div id="agent-results" class="awb-results" aria-live="polite">
                                <p class="awb-placeholder">Enter an agent code to view tracking history.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            (function () {
                const form = document.getElementById('awb-tracking-form');
                const awbInput = document.getElementById('awbNo');
                const feedback = document.getElementById('awb-feedback');
                const results = document.getElementById('awb-results');

                if (!form || !awbInput || !feedback || !results) {
                    return;
                }

                const trackUrl = "{{ route('track-shipments.details') }}";
                const agentTrackUrl = "{{ route('track-shipments.agent-details') }}";
                const csrfToken = "{{ csrf_token() }}";

                const escapeHtml = (value) => String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');

                const formatDate = (value) => {
                    if (!value) {
                        return 'Date unavailable';
                    }

                    const date = new Date(value.replace(' ', 'T'));
                    if (Number.isNaN(date.getTime())) {
                        return value;
                    }

                    return new Intl.DateTimeFormat('en-GB', {
                        year: 'numeric',
                        month: 'short',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    }).format(date);
                };

                const renderBooking = (payload) => {
                    const booking = payload && typeof payload.booking === 'object' ? payload.booking : null;
                    if (!booking) {
                        return '';
                    }

                    const normalizedValue = (value, suffix = '') => {
                        if (value === null || value === undefined || value === '') {
                            return 'N/A';
                        }

                        return `${escapeHtml(String(value))}${suffix}`;
                    };

                    return `
                        <section class="awb-booking-card" aria-label="Booking details">
                            <h3 class="awb-booking-title">Booking Details</h3>
                            <div class="awb-booking-grid">
                                <div class="awb-booking-item">
                                    <p class="awb-booking-label">Origin</p>
                                    <p class="awb-booking-value">${normalizedValue(booking.origin_iata)}</p>
                                </div>
                                <div class="awb-booking-item">
                                    <p class="awb-booking-label">Destination</p>
                                    <p class="awb-booking-value">${normalizedValue(booking.destination_iata)}</p>
                                </div>
                                <div class="awb-booking-item">
                                    <p class="awb-booking-label">Gross Weight</p>
                                    <p class="awb-booking-value">${normalizedValue(booking.actual_gross_weight, ' kg')}</p>
                                </div>
                                <div class="awb-booking-item">
                                    <p class="awb-booking-label">Chargeable Weight</p>
                                    <p class="awb-booking-value">${normalizedValue(booking.chargeable_weight, ' kg')}</p>
                                </div>
                                <div class="awb-booking-item">
                                    <p class="awb-booking-label">Pieces</p>
                                    <p class="awb-booking-value">${normalizedValue(booking.actual_pieces)}</p>
                                </div>
                            </div>
                        </section>
                    `;
                };

                const renderHistory = (payload, resultsEl, emptyMessage, includeBookingDetails) => {
                    const history = Array.isArray(payload.trackingHistory) ? payload.trackingHistory : [];
                    const bookingHtml = includeBookingDetails ? renderBooking(payload) : '';

                    if (history.length === 0) {
                        resultsEl.innerHTML = `${bookingHtml}<p class="awb-empty">${escapeHtml(emptyMessage)}</p>`;
                        return;
                    }

                    let latestIndex = 0;
                    let latestTimestamp = Number.NEGATIVE_INFINITY;
                    history.forEach((item, index) => {
                        const rawDate = item && item.date ? String(item.date) : '';
                        const parsedTimestamp = Date.parse(rawDate.replace(' ', 'T'));
                        if (!Number.isNaN(parsedTimestamp) && parsedTimestamp > latestTimestamp) {
                            latestTimestamp = parsedTimestamp;
                            latestIndex = index;
                        }
                    });

                    const cards = history.map((item, index) => {
                        const isLatest = index === latestIndex;
                        const cardClassName = isLatest ? 'awb-history-card awb-history-card-latest' : 'awb-history-card';
                        const locationClassName = isLatest ? 'awb-location awb-location-latest' : 'awb-location';
                        const safeDate = escapeHtml(formatDate(item.date));
                        const safeNote = escapeHtml(item.note || 'No note available');
                        const safeLocation = item.current_location
                            ? `<span class="${locationClassName}">${escapeHtml(item.current_location)}</span>`
                            : '';

                        return `
                            <article class="${cardClassName}">
                                <div class="awb-card-head">
                                    <p class="awb-date">${safeDate}</p>
                                    ${safeLocation}
                                </div>
                                <p class="awb-note">${safeNote}</p>
                            </article>
                        `;
                    }).join('');

                    resultsEl.innerHTML = `${bookingHtml}<div class="awb-history-list">${cards}</div>`;
                };

                const setLoading = (isLoading, formEl, feedbackEl, resultsEl) => {
                    const submitButton = formEl.querySelector('.awb-submit');
                    if (submitButton) {
                        submitButton.disabled = isLoading;
                    }

                    if (isLoading) {
                        feedbackEl.textContent = 'Loading tracking updates...';
                        feedbackEl.className = 'awb-feedback awb-info';
                        resultsEl.innerHTML = '<p class="awb-loading">Fetching latest tracking history...</p>';
                        return;
                    }

                    feedbackEl.textContent = '';
                    feedbackEl.className = 'awb-feedback';
                };

                const initTrackingWidget = ({
                    formId,
                    inputId,
                    feedbackId,
                    resultsId,
                    requestUrl,
                    requestKey,
                    emptyInputMessage,
                    placeholderMessage,
                    successMessage,
                    emptyHistoryMessage,
                    fallbackErrorMessage,
                    includeBookingDetails,
                }) => {
                    const formEl = document.getElementById(formId);
                    const inputEl = document.getElementById(inputId);
                    const feedbackEl = document.getElementById(feedbackId);
                    const resultsEl = document.getElementById(resultsId);

                    if (!formEl || !inputEl || !feedbackEl || !resultsEl) {
                        return;
                    }

                    formEl.addEventListener('submit', async function (event) {
                        event.preventDefault();

                        const trackingValue = inputEl.value.trim();
                        if (!trackingValue) {
                            feedbackEl.textContent = emptyInputMessage;
                            feedbackEl.className = 'awb-feedback awb-error';
                            resultsEl.innerHTML = `<p class="awb-placeholder">${escapeHtml(placeholderMessage)}</p>`;
                            return;
                        }

                        setLoading(true, formEl, feedbackEl, resultsEl);

                        try {
                            const payload = {};
                            payload[requestKey] = trackingValue;

                            const response = await fetch(requestUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify(payload),
                            });

                            const data = await response.json();
                            if (!response.ok) {
                                throw new Error(data.message || fallbackErrorMessage);
                            }

                            const updatesCount = Array.isArray(data.trackingHistory) ? data.trackingHistory.length : 0;
                            feedbackEl.textContent = successMessage(updatesCount, trackingValue);
                            feedbackEl.className = 'awb-feedback awb-success';
                            renderHistory(data, resultsEl, emptyHistoryMessage, includeBookingDetails);
                        } catch (error) {
                            feedbackEl.textContent = error.message || fallbackErrorMessage;
                            feedbackEl.className = 'awb-feedback awb-error';
                            resultsEl.innerHTML = `<p class="awb-empty">${escapeHtml(fallbackErrorMessage)}</p>`;
                        } finally {
                            setLoading(false, formEl, feedbackEl, resultsEl);
                        }
                    });
                };

                initTrackingWidget({
                    formId: 'awb-tracking-form',
                    inputId: 'awbNo',
                    feedbackId: 'awb-feedback',
                    resultsId: 'awb-results',
                    requestUrl: trackUrl,
                    requestKey: 'awbNo',
                    emptyInputMessage: 'Please enter an AWB number.',
                    placeholderMessage: 'Enter an AWB number to view tracking history.',
                    successMessage: (count, value) => `Showing ${count} updates for AWB ${value}.`,
                    emptyHistoryMessage: 'No tracking history found for this AWB.',
                    fallbackErrorMessage: 'Unable to load tracking details right now.',
                    includeBookingDetails: true,
                });

                initTrackingWidget({
                    formId: 'agent-tracking-form',
                    inputId: 'hawb_number',
                    feedbackId: 'agent-feedback',
                    resultsId: 'agent-results',
                    requestUrl: agentTrackUrl,
                    requestKey: 'hawb_number',
                    emptyInputMessage: 'Please enter an agent code.',
                    placeholderMessage: 'Enter an agent code to view tracking history.',
                    successMessage: (count, value) => `Showing ${count} updates for Agent Code ${value}.`,
                    emptyHistoryMessage: 'No tracking history found for this agent code.',
                    fallbackErrorMessage: 'Unable to load agent tracking details right now.',
                    includeBookingDetails: false,
                });
            })();
        </script>
@endsection
