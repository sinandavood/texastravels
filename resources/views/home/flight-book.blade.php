<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
   <style>
/* =============================== */
/*      ENHANCED DROPDOWN STYLES   */
/* =============================== */

/* Base select styling with dropdown icon */
.form-select {
    border: 1px solid var(--border-color);
    border-radius: 7px;
    padding: 0.6rem 2.5rem 0.6rem 0.75rem;
    transition: all 0.3s ease;
    background: white;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 12px;
    cursor: pointer;
}

.form-select:hover {
    background-color: #fafafa;
    border-color: var(--primary-color);
}

.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(108, 92, 231, 0.15);
    outline: none;
    background-color: white;
}

/* =============================== */
/*      CHOICES.JS ENHANCEMENTS    */
/* =============================== */

.choices {
    margin-bottom: 0;
    position: relative;
}

.choices__inner {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    padding: 0.6rem 2.5rem 0.6rem 0.75rem;
    min-height: 38px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

/* Hover effect for Choices.js */
.choices__inner:hover {
    background-color: #fafafa;
    border-color: var(--primary-color);
}

/* Focus styling */
.choices.is-focused .choices__inner,
.choices.is-open .choices__inner {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(108, 92, 231, 0.15);
    background-color: white;
}

/* Dropdown arrow for Choices.js */
.choices[data-type*=select-one]::after {
    content: '';
    position: absolute;
    top: 50%;
    right: 0.75rem;
    width: 0;
    height: 0;
    margin-top: -3px;
    border-style: solid;
    border-width: 6px 5px 0 5px;
    border-color: #333 transparent transparent transparent;
    pointer-events: none;
    transition: transform 0.3s ease;
}

.choices.is-open[data-type*=select-one]::after {
    transform: rotate(180deg);
    margin-top: -9px;
}

/* Dropdown items hover - off-white for all dropdowns */
.choices__list--dropdown .choices__item--selectable:hover,
.choices__list--dropdown .choices__item--selectable.is-highlighted {
    background: #fafafa !important;
    color: var(--heading-color) !important;
}

/* Selected item styling */
.choices[data-type*=select-one] .choices__list--single .choices__item {
    background: transparent !important;
    color: var(--heading-color) !important;
    padding: 0 !important;
    margin: 0 !important;
    box-shadow: none !important;
}

/* Dropdown container */
.choices__list--dropdown {
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: white;
    margin-top: 4px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 100;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.choices__list--dropdown .choices__item {
    padding: 0.6rem 0.75rem;
    transition: background-color 0.2s ease;
}

/* Dropdown item active state */
.choices__list--dropdown .choices__item--selectable.is-selected {
    background-color: #f0f0f0 !important;
}

/* Search input styling */
.choices__input {
    background-color: white;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    padding: 0.5rem;
    margin: 0.5rem;
}

.choices__input:focus {
    border-color: var(--primary-color);
    outline: none;
}

/* =============================== */
/*      FORM CONTROL HOVER         */
/* =============================== */

.form-control {
    border: 1px solid var(--border-color);
    border-radius: 7px;
    padding: 0.6rem 0.75rem;
    transition: all 0.3s ease;
    background: white;
}

.form-control:hover {
    background-color: #fafafa;
    border-color: var(--primary-color);
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(108, 92, 231, 0.15);
    outline: none;
    background-color: white;
}

/* =============================== */
/*      EXISTING STYLES            */
/* =============================== */

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-overlay.active {
    display: flex;
}

.loading-content {
    text-align: center;
}

.spinner {
    width: 60px;
    height: 60px;
    border: 4px solid var(--border-color);
    border-top: 4px solid var(--primary-color);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-text {
    color: var(--heading-color);
    font-size: 1.2rem;
    font-weight: 500;
}

.page-banner-area {
    background-size: cover !important;
    background-position: center center !important;
    background-repeat: no-repeat !important;
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: fadeIn 1.2s ease-in-out forwards;
}

.main-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0px 10px 60px rgba(208, 208, 208, 0.25);
    border: 1px solid var(--border-color);
}

.section-divider {
    border: none;
    height: 1px;
    background: var(--border-color);
    margin: 2rem 0;
}

.passenger {
    background: var(--lighter-color);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    position: relative;
    transition: all 0.3s ease;
}

.passenger:hover {
    box-shadow: 0px 10px 60px rgba(208, 208, 208, 0.25);
    border-color: var(--primary-color);
}

.passenger-header {
    background: var(--primary-color);
    color: white;
    padding: 0.75rem 1rem;
    margin: -1.5rem -1.5rem 1rem -1.5rem;
    border-radius: 9px 9px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.passenger-number {
    font-weight: 600;
    font-size: 1.1rem;
}

.form-label {
    font-weight: 500;
    color: var(--heading-color);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.btn-remove {
    background: var(--secondary-color) !important;
    border: none;
    border-radius: 7px;
    padding: 0.4rem 0.8rem;
    font-size: 0.85rem;
    transition: all 0.3s ease;
    color: white !important;
}

.btn-remove:hover {
    background: var(--secondary-color) !important;
    color: white !important;
    transform: translateY(-2px);
}

.btn-add-passenger {
    background: var(--primary-color) !important;
    border: none;
    border-radius: 10px;
    padding: 0.6rem 1.2rem;
    color: white !important;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-add-passenger:hover {
    background: var(--primary-color) !important;
    color: white !important;
    transform: translateY(-2px);
}

.btn-submit {
    background: var(--primary-color) !important;
    border: none;
    border-radius: 30px;
    padding: 1rem;
    font-size: 1.1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    color: white !important;
}

.btn-submit:hover {
    background: var(--primary-color) !important;
    color: white !important;
    transform: translateY(-2px);
}

.passport-section {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 1.25rem;
}

.passport-section h6 {
    color: var(--heading-color);
    font-weight: 500;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.contact-section {
    background: var(--lighter-color);
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid var(--border-color);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: var(--heading-color);
}

.section-title i {
    color: var(--primary-color);
    font-size: 1.3rem;
}

.section-title h4 {
    margin: 0;
    font-weight: 500;
    font-size: 1.3rem;
}

.hidden-field {
    display: none;
}

.page-banner-area .banner-inner {
    position: absolute;
    bottom: 40px;
    left: 60px;
    text-align: left;
    width: auto;
}

/* =============================== */
/*      TWO COLUMN LAYOUT          */
/* =============================== */

.booking-container {
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 30px;
    padding: 40px 0;
}

.form-column {
    /* Left column - form */
}

.details-column {
    /* Right column - flight details */
    position: sticky;
    top: 20px;
    align-self: start;
}

/* =============================== */
/*   FLIGHT DETAILS CARD STYLES    */
/* =============================== */

.flight-details-section {
    background: white;
    border-radius: 10px;
    box-shadow: 0px 10px 60px rgba(208, 208, 208, 0.25);
    border: 1px solid var(--border-color);
    margin-bottom: 20px;
}

.flight-details-section .section-title {
    background: var(--primary-color);
    color: white;
    padding: 1rem 1.5rem;
    margin: 0;
    border-radius: 9px 9px 0 0;
}

.flight-details-section .section-title i,
.flight-details-section .section-title h4 {
    color: white;
}

.flight-details-body {
    padding: 1.5rem;
}

.trip-card {
    background: #fafafa;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 1.25rem;
    margin-bottom: 1rem;
}

.trip-card:last-child {
    margin-bottom: 0;
}

.trip-header {
    font-weight: 600;
    color: var(--heading-color);
    margin-bottom: 1rem;
    font-size: 1rem;
}

.flight-segment {
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 1rem;
    margin-bottom: 1rem;
}

.flight-segment:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
}

.route-display {
    font-weight: 700;
    color: var(--heading-color);
    font-size: 1rem;
    margin-bottom: 0.25rem;
}

.airline-info {
    color: #636e72;
    font-size: 0.9rem;
    margin-bottom: 0.75rem;
}

.flight-times {
    margin-bottom: 0.75rem;
}

.time-item {
    margin-bottom: 0.5rem;
}

.time-item strong {
    display: block;
    font-weight: 600;
    font-size: 0.85rem;
    color: var(--heading-color);
}

.time-item span {
    color: #636e72;
    font-size: 0.9rem;
}

.flight-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.85rem;
    color: #636e72;
}

.flight-meta span strong {
    font-weight: 600;
}

/* =============================== */
/*     PRICE SUMMARY STYLES        */
/* =============================== */

.price-summary-section {
    background: white;
    border-radius: 10px;
    box-shadow: 0px 10px 60px rgba(208, 208, 208, 0.25);
    border: 1px solid var(--border-color);
}

.price-summary-section .section-title {
    background: var(--primary-color) !important;
    color: #fff !important;
    padding: 1rem 1.5rem;
    margin: 0;
    border-radius: 9px 9px 0 0;
    border-bottom: 1px solid var(--border-color);
}

.price-summary-section .section-title i,
.price-summary-section .section-title h5 {
    color: #fff !important;
}

.price-summary-body {
    padding: 1.5rem;
}

.price-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    color: var(--heading-color);
}

.price-item strong {
    font-weight: 600;
}

.price-divider {
    border: none;
    height: 1px;
    background: var(--border-color);
    margin: 0.75rem 0;
}

.price-total-row {
    padding-top: 0.75rem;
    display: flex;
    justify-content: space-between;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--heading-color);
}

@media (max-width: 768px) {
    .page-banner-area .banner-inner {
        bottom: 30px;
        left: 30px;
    }

    .page-banner-area .page-title {
        font-size: 26px !important;
        text-align: left;
    }

    .booking-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .details-column {
        position: relative;
        top: 0;
        order: -1;
    }
}

@media (max-width: 576px) {
    .page-banner-area .banner-inner {
        bottom: 20px;
        left: 20px;
    }

    .page-banner-area .page-title {
        font-size: 22px !important;
        text-align: left;
    }
}

.passport-hint-inline {
    display: none;
    background: #FFF3CD;
    border: 2px solid #FFE69C;
    border-radius: 10px;
    padding: 1.5rem;
    margin-top: 1rem;
    animation: slideDown 0.3s ease;
}

.passport-hint-inline.active {
    display: block;
}

.passport-hint-inline h6 {
    color: #856404;
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.passport-hint-inline h6 i {
    color: #ff9800;
}

.passport-images-container {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 1rem;
}

.passport-image-box {
    flex: 1;
    min-width: 250px;
    max-width: 400px;
    text-align: center;
}

.passport-image-label {
    display: block;
    font-weight: 600;
    color: #856404;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.passport-sample-image {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    object-fit: contain;
    border: 2px solid #FFE69C;
}

@media (max-width: 768px) {
    .passport-images-container {
        flex-direction: column;
        gap: 1rem;
    }
    
    .passport-image-box {
        max-width: 100%;
        min-width: 100%;
    }

    .passport-hint-inline {
        padding: 1rem;
    }

    .passport-hint-inline h6 {
        font-size: 0.95rem;
        text-align: center;
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.page-title {
    animation: slideDown 0.8s ease-out;
}

.main-card {
    animation: scaleIn 0.8s ease-out;
}

.contact-section {
    animation: slideUp 0.6s ease-out 0.2s backwards;
}

.section-title {
    animation: fadeIn 0.6s ease-out 0.3s backwards;
}

.passenger {
    animation: slideUp 0.6s ease-out 0.4s backwards;
}

.passenger:nth-child(1) { animation-delay: 0.4s; }
.passenger:nth-child(2) { animation-delay: 0.5s; }
.passenger:nth-child(3) { animation-delay: 0.6s; }
.passenger:nth-child(4) { animation-delay: 0.7s; }

.btn-submit {
    animation: slideUp 0.6s ease-out 0.6s backwards;
}

.form-control, .form-select {
    animation: fadeIn 0.4s ease-out 0.5s backwards;
}

.btn-add-passenger {
    animation: fadeIn 0.6s ease-out 0.5s backwards;
}

.passport-section {
    animation: fadeIn 0.5s ease-out 0.6s backwards;
}

/* Prevent splitting for all dropdown items */
.choices__list--dropdown .choices__item {
    white-space: nowrap !important;
    overflow: visible !important;
    text-overflow: unset !important;
}

/* Make dropdown auto-expand to content width */
.choices__list--dropdown {
    min-width: max-content !important;
    width: auto !important;
}

/* Make parent container allow auto width */
.choices {
    width: 100% !important;
    position: relative;
}

/* Now dropdown aligns left & expands horizontally */
.choices__list--dropdown {
    left: 0 !important;
}

/* Add placeholder to choices.js search field */
.choices__input[data-placeholder]::placeholder {
    color: #888;
    opacity: 1; /* required for Firefox */
}

/* =============================== */
/*      FLATPICKR CUSTOM STYLES    */
/* =============================== */

/* Flatpickr Custom Theme Override */
.flatpickr-calendar {
    border-radius: 10px !important;
    overflow: hidden !important;
}

/* Complete header section - PRIMARY COLOR */
.flatpickr-months {
    background: var(--primary-color) !important;
}

/* Calendar header (Monthly top bar) - PRIMARY COLOR */
.flatpickr-months .flatpickr-month {
    background: var(--primary-color) !important;
    color: #fff !important;
}

/* Current month text - WHITE */
.flatpickr-current-month {
    color: #fff !important;
}

.flatpickr-current-month .flatpickr-monthDropdown-months {
    background: var(--primary-color) !important;
    color: #fff !important;
}

.flatpickr-current-month input.cur-year {
    color: #fff !important;
    background: var(--primary-color) !important;
}

/* Month navigation arrows - WHITE */
.flatpickr-months .flatpickr-prev-month,
.flatpickr-months .flatpickr-next-month {
    fill: #fff !important;
    color: #fff !important;
}

.flatpickr-months .flatpickr-prev-month svg,
.flatpickr-months .flatpickr-next-month svg {
    fill: #fff !important;
}

.flatpickr-months .flatpickr-prev-month:hover,
.flatpickr-months .flatpickr-next-month:hover {
    color: #fff !important;
}

/* Weekdays header - PRIMARY COLOR */
.flatpickr-weekdays {
    background-color: var(--primary-color) !important;
}

.flatpickr-weekday {
    color: #fff !important;
    font-weight: 600;
    background: var(--primary-color) !important;
}

/* Remove hover blue tint on weekdays */
.flatpickr-weekday:hover {
    background: var(--primary-color) !important;
}

/* Input wrapper to add icon */
.date-picker-wrapper {
    position: relative;
}

.date-picker-wrapper .date-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    font-size: 18px;
    transform: translateY(-50%);
    color: var(--primary-color);
    pointer-events: none;
}

/* Days - CIRCLE SHAPE */
.flatpickr-day {
    background: white !important;
    color: var(--heading-color) !important;
    border-radius: 50% !important;
}

/* Day hover */
.flatpickr-day:hover,
.flatpickr-day.today:hover {
    background: rgba(108, 92, 231, 0.15) !important;
    color: var(--heading-color) !important;
    border-radius: 50% !important;
}

/* Selected date - CIRCLE */
.flatpickr-day.selected,
.flatpickr-day.startRange,
.flatpickr-day.endRange {
    background: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
    color: white !important;
    border-radius: 50% !important;
}

/* Today highlight - CIRCLE */
.flatpickr-day.today {
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
    background: white !important;
    border-radius: 50% !important;
}

/* Outside days */
.flatpickr-day.flatpickr-disabled,
.flatpickr-day.prevMonthDay,
.flatpickr-day.nextMonthDay {
    color: #bbb !important;
    background: white !important;
    border-radius: 50% !important;
}

/* Month/Year dropdown - Remove white hover on month display */
/* Month/Year dropdown - Fixed icon position */
.flatpickr-monthDropdown-months {
    background: transparent !important;
    color: #fff !important;
    appearance: none !important;
    border: none !important;
    font-size: inherit !important;
    cursor: pointer !important;
    padding-right: 20px !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right center !important;
    background-size: 12px !important;
    transition: none !important;
}

.flatpickr-monthDropdown-months:hover {
    background-color: transparent !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right center !important;
    background-size: 12px !important;
    transition: none !important;
}

/* Month dropdown options - WHITE BACKGROUND with PRIMARY HOVER */
.flatpickr-monthDropdown-months option {
    background: #ffffff !important;
    color: var(--heading-color) !important;
    padding: 8px 12px !important;
}

/* PRIMARY hover for ALL months including currently selected */
.flatpickr-monthDropdown-months option:hover {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Selected/checked month - white background by default, primary on hover */
.flatpickr-monthDropdown-months option:checked {
    background: #ffffff !important;
    color: var(--heading-color) !important;
}

.flatpickr-monthDropdown-months option:checked:hover {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Force remove blue highlight */
.flatpickr-monthDropdown-months option::selection {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Remove blue selection and add primary color for focus */
.flatpickr-monthDropdown-months option:focus {
    background: var(--primary-color) !important;
    color: #ffffff !important;
    outline: none !important;
}

/* Remove blue highlight on select focus */
.flatpickr-monthDropdown-months:focus {
    outline: none !important;
    background-color: transparent !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23ffffff' d='M6 9L1 4h10z'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right center !important;
    background-size: 12px !important;
}

/* Year input */
.numInputWrapper {
    background: transparent !important;
}

.numInputWrapper:hover {
    background: transparent !important;
}

.numInputWrapper input {
    color: #fff !important;
    background: transparent !important;
}

/* Remove any blue/default browser styling */
.flatpickr-current-month select:focus {
    outline: none !important;
    box-shadow: none !important;
}

.flatpickr-current-month .flatpickr-monthDropdown-months::-webkit-scrollbar {
    width: 8px;
}

.flatpickr-current-month .flatpickr-monthDropdown-months::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 4px;
}

/* Force override any browser default blue highlighting */
.flatpickr-monthDropdown-months option:active {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}
/* Month dropdown options - WHITE BACKGROUND with PRIMARY HOVER */
.flatpickr-monthDropdown-months option {
    background: #ffffff !important;
    color: var(--heading-color) !important;
    padding: 8px 12px !important;
}

/* PRIMARY hover for dropdown items */
.flatpickr-monthDropdown-months option:hover {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Selected month - white background */
.flatpickr-monthDropdown-months option:checked {
    background: #ffffff !important;
    color: var(--heading-color) !important;
}

/* Force primary hover even on selected option */
.flatpickr-monthDropdown-months option:checked:hover {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Remove blue highlight */
.flatpickr-monthDropdown-months option::selection {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}

/* Primary color for focus */
.flatpickr-monthDropdown-months option:focus {
    background: var(--primary-color) !important;
    color: #ffffff !important;
    outline: none !important;
}

/* Force active state to be primary */
.flatpickr-monthDropdown-months option:active {
    background: var(--primary-color) !important;
    color: #ffffff !important;
}
/* Webkit-specific dropdown styling for better hover control */
@supports (-webkit-appearance: none) {
    .flatpickr-monthDropdown-months option {
        background: #ffffff !important;
        color: var(--heading-color) !important;
    }
    
    .flatpickr-monthDropdown-months option:hover,
    .flatpickr-monthDropdown-months option:focus,
    .flatpickr-monthDropdown-months option:active {
        background: var(--primary-color) !important;
        color: #ffffff !important;
    }
}
</style>
</head>

<body>
    <div class="page-wrapper">
        <section class="page-banner-area overlay pt-100 pb-80 rel z-1 text-start bgs-cover text-white" style="background-image: url(assets/images/banner/flight-book-banner.jpg);">
            <div class="container">
                <div class="banner-inner rpt-10">
                    <h2 class="page-title" style="font-size: 42px;">Confirm Your Flight Booking</h2>
                </div>
            </div>
        </section>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <div class="loading-text">
                <i class="fas fa-plane-departure"></i> Processing your booking...
            </div>
        </div>
    </div>

    <section class="py-4">
        <div class="container">
            <div class="booking-container">
                
                <!-- LEFT COLUMN - FORM -->
                <div class="form-column">
                    <div class="main-card">
                        <div class="card-body p-4 p-md-5">
                           <form method="POST" action="{{ route('flight.book') }}" onsubmit="return handleSubmit(event)">
                            @csrf
                                <input type="hidden" name="fsc" value="{{ $fsc }}">
                                
                                <div class="contact-section">
                                    <div class="section-title">
                                        <i class="fas fa-address-book"></i>
                                        <h4>Contact Information</h4>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label"><i class="fas fa-phone"></i> Dial Code</label>
                                            <input name="BookingRequest[DialCode]" type="text" class="form-control" value="974" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label"><i class="fas fa-mobile-alt"></i> Mobile Number</label>
                                            <input name="BookingRequest[MobileNumber]" type="text" class="form-control" placeholder="77930700" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
                                            <input name="BookingRequest[EmailAddress]" type="email" class="form-control" placeholder="you@example.com" required>
                                        </div>
                                    </div>
                                </div>

                                <hr class="section-divider">

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="section-title mb-0">
                                        <i class="fas fa-users"></i>
                                        <h4>Passenger Details</h4>
                                    </div>
                                    <!-- <button type="button" class="btn btn-add-passenger" onclick="addPassenger()">
                                        <i class="fas fa-user-plus"></i> Add Passenger
                                    </button> -->
                                </div>

                                
                                <div id="passenger-section">
@php
    $index = 0;
    $loopCount = [
        1 => $adults,
        2 => $children,
        3 => $infants
    ];
    $titles = ["MR", "MRS", "MS", "MSTR"];
@endphp

@foreach($loopCount as $paxType => $count)
    @for($i = 0; $i < $count; $i++)
        <div class="passenger">
            <div class="passenger-header">
                <span class="passenger-number">
                    <i class="fas fa-user"></i> Passenger {{ $index+1 }}
                </span>
            </div>

            <!-- FIXED PAX TYPE -->
            <input type="hidden" name="Passengers[{{ $index }}][PaxTypeID]" value="{{ $paxType }}">

            <div class="row g-3">

                <!-- TITLE -->
                <div class="col-md-2">
                    <label class="form-label">Title</label>
                    <select name="Passengers[{{ $index }}][PaxTitle]" class="form-select standard-select" required>
                        @foreach($titles as $t)
                            <option value="{{ $t }}">{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- FIRST NAME -->
                <div class="col-md-5">
                    <label class="form-label">First & Middle Name</label>
                    <input name="Passengers[{{ $index }}][FirstName]" 
                           type="text" 
                           class="form-control name-field" 
                           placeholder="Enter name as on passport"
                           required
                           onfocus="showPassportHint(this)">
                </div>

                <!-- LAST NAME -->
                <div class="col-md-5">
                    <label class="form-label">Last Name</label>
                    <input name="Passengers[{{ $index }}][LastName]" 
                           type="text"
                           class="form-control name-field"
                           placeholder="Enter name as on passport"
                           required
                           onfocus="showPassportHint(this)">
                </div>

                <!-- PASSPORT HINT (RESTORED FULL WORKING VERSION) -->
                <div class="col-12">
                    <div class="passport-hint-inline">
                        <h6><i class="fas fa-exclamation-triangle"></i> Enter Your Name Exactly as on Passport</h6>

                        <div class="passport-images-container">
                            <div class="passport-image-box">
                                <span class="passport-image-label">First / Middle Name Example</span>
                                <img src="/assets/images/passport-sample.jpg" 
                                     alt="Example 1" 
                                     class="passport-sample-image">
                            </div>

                            <div class="passport-image-box">
                                <span class="passport-image-label">Last Name Example</span>
                                <img src="/assets/images/passport-sample1.jpg" 
                                     alt="Example 2" 
                                     class="passport-sample-image">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GENDER -->
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="Passengers[{{ $index }}][Gender]" class="form-select standard-select" required>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>

                <!-- DOB -->
                <div class="col-md-3">
                    <label class="form-label">Date of Birth</label>
                    <div class="date-picker-wrapper">
                        <input name="Passengers[{{ $index }}][DOB]" 
                               type="text" 
                               class="form-control dob-date" 
                               placeholder="Select Date"
                               required>
                        <i class="far fa-calendar-alt date-icon"></i>
                    </div>
                </div>

                <!-- NATIONALITY -->
                <div class="col-md-3">
                    <label class="form-label">Nationality</label>
                    <select name="Passengers[{{ $index }}][Nationality]" 
                            class="form-select country-select" required>
                    </select>
                </div>

                <!-- RESIDENCE -->
                <div class="col-md-3">
                    <label class="form-label">Residence Country</label>
                    <select name="Passengers[{{ $index }}][CountryOfResidenceCode]" 
                            class="form-select country-select" required>
                    </select>
                </div>

                <!-- PASSPORT SECTION -->
                <div class="col-12 mt-3">
                    <div class="passport-section">
                        <h6><i class="fas fa-passport"></i> Passport Information</h6>

                        <div class="row g-3">

                            <input type="hidden" 
                                   name="Passengers[{{ $index }}][PassportInfo][DocumentTypeId]" 
                                   value="1">

                            <div class="col-md-4">
                                <label class="form-label">Passport Number</label>
                                <input name="Passengers[{{ $index }}][PassportInfo][Number]"
                                       placeholder="Enter passport number"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Issue Country</label>
                                <select name="Passengers[{{ $index }}][PassportInfo][IssueCountryCode]" 
                                        class="form-select country-select" required>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Issue City</label>
                                <input name="Passengers[{{ $index }}][PassportInfo][IssueCity]" 
                                        placeholder="Enter issue city"
                                       class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Issue Date</label>
                                <div class="date-picker-wrapper">
                                    <input name="Passengers[{{ $index }}][PassportInfo][IssueDate]" 
                                           type="text" 
                                           class="form-control issue-date" 
                                           placeholder="Select Date"
                                           required>
                                    <i class="far fa-calendar-alt date-icon"></i>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Expiry Date</label>
                                <div class="date-picker-wrapper">
                                    <input name="Passengers[{{ $index }}][PassportInfo][ExpiryDate]" 
                                           type="text" 
                                           class="form-control expiry-date" 
                                           placeholder="Select Date"
                                           required>
                                    <i class="far fa-calendar-alt date-icon"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>

        @php $index++; @endphp
    @endfor
@endforeach
</div>



                                <button class="btn btn-submit btn-primary w-100 mt-4" type="submit">
                                    Confirm Booking
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN - FLIGHT DETAILS & PRICE -->
                <div class="details-column">
                    
                    <!-- FLIGHT DETAILS CARD -->
                    <div class="flight-details-section">
                        <div class="section-title">
                            <i class="fas fa-plane"></i>
                            <h4>Flight Details</h4>
                        </div>
                        <div class="flight-details-body">
                            @foreach($revalidateData['FlightItinerary']['Trips'] as $tripIndex => $trip)
                                <div class="trip-card">
                                    <div class="trip-header">
                                        {{ $tripIndex == 0 ? 'OUTBOUND FLIGHT' : 'INBOUND FLIGHT' }}
                                    </div>

                                    @foreach($trip['FlightSegments'] as $seg)
                                        <div class="flight-segment">
                                            <div class="route-display">{{ $seg['Origin'] }} → {{ $seg['Destination'] }}</div>
                                            <div class="airline-info">{{ $seg['MarketingAirline'] }} {{ $seg['FlightNumber'] }}</div>
                                            
                                            <div class="flight-times">
                                                <div class="time-item">
                                                    <strong>Departure:</strong>
                                                    <span>{{ \Carbon\Carbon::createFromFormat('dmyHi', $seg['DepartureDate'].$seg['DepartureTime'])->format('d M Y, h:i A') }}</span>
                                                </div>
                                                <div class="time-item">
                                                    <strong>Arrival:</strong>
                                                    <span>{{ \Carbon\Carbon::createFromFormat('dmyHi', $seg['ArrivalDate'].$seg['ArrivalTime'])->format('d M Y, h:i A') }}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="flight-meta">
                                                <span><strong>Duration:</strong> {{ $seg['Duration'] }} mins</span>
                                                <span><strong>Baggage:</strong> {{ $seg['BaggageInfo']['QuantityAllowed'] }} KG</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- PRICE SUMMARY CARD -->
                   <div class="price-summary-section">
    <div class="section-title">
        <h5 class="mb-0">Price Summary</h5>
    </div>
    <div class="price-summary-body">

        <!-- Adults -->
<div class="price-item">
    <span><strong>Adults (<span id="adultCount">{{ $revalidateData['PriceSummary']['Adults'] }}</span>):</strong></span>
    <span id="adultAmount">BHD {{ $revalidateData['PriceSummary']['AdultTotal'] }}</span>
</div>

<!-- Children -->
<div class="price-item">
    <span><strong>Children (<span id="childCount">{{ $revalidateData['PriceSummary']['Children'] }}</span>):</strong></span>
    <span id="childAmount">BHD {{ $revalidateData['PriceSummary']['ChildTotal'] }}</span>
</div>

<!-- Infants -->
<div class="price-item">
    <span><strong>Infants (<span id="infantCount">{{ $revalidateData['PriceSummary']['Infants'] ?? 0 }}</span>):</strong></span>
    <span id="infantAmount">BHD {{ $revalidateData['PriceSummary']['InfantTotal'] }}</span>
</div>

<!-- Sub Total (Before VAT) -->
<div class="price-item">
    <span><strong>Sub Total (Before VAT):</strong></span>
    <span id="subTotal">BHD 0.00</span>
</div>

<!-- VAT -->
<div class="price-item">
    <span><strong>VAT (10%):</strong></span>
    <span id="vatAmount">BHD 0.00</span>
</div>

<hr class="price-divider">



        <!-- Total -->
        <div class="price-total-row">
            <span><strong>Total Price:</strong></span>
            <span id="totalAmount">BHD {{ $revalidateData['PriceSummary']['PriceTotal'] }}</span>
        </div>

    </div>
</div>


                </div>
            </div>
        </div>
    </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/choices.js/10.2.0/choices.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/choices.js/10.2.0/choices.min.css">

<!-- Flatpickr for modern calendar -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

<script>
/* -------------------------
   COUNTRY LIST
-------------------------- */
const countries = [
    { code: "AF", name: "Afghanistan" }, { code: "AL", name: "Albania" }, { code: "DZ", name: "Algeria" },
    { code: "AD", name: "Andorra" }, { code: "AO", name: "Angola" }, { code: "AG", name: "Antigua and Barbuda" },
    { code: "AR", name: "Argentina" }, { code: "AM", name: "Armenia" }, { code: "AU", name: "Australia" },
    { code: "AT", name: "Austria" }, { code: "AZ", name: "Azerbaijan" }, { code: "BS", name: "Bahamas" },
    { code: "BH", name: "Bahrain" }, { code: "BD", name: "Bangladesh" }, { code: "BB", name: "Barbados" },
    { code: "BY", name: "Belarus" }, { code: "BE", name: "Belgium" }, { code: "BZ", name: "Belize" },
    { code: "BJ", name: "Benin" }, { code: "BT", name: "Bhutan" }, { code: "BO", name: "Bolivia" },
    { code: "BA", name: "Bosnia and Herzegovina" }, { code: "BW", name: "Botswana" }, { code: "BR", name: "Brazil" },
    { code: "BN", name: "Brunei" }, { code: "BG", name: "Bulgaria" }, { code: "BF", name: "Burkina Faso" },
    { code: "BI", name: "Burundi" }, { code: "CV", name: "Cabo Verde" }, { code: "KH", name: "Cambodia" },
    { code: "CM", name: "Cameroon" }, { code: "CA", name: "Canada" }, { code: "CF", name: "Central African Republic" },
    { code: "TD", name: "Chad" }, { code: "CL", name: "Chile" }, { code: "CN", name: "China" },
    { code: "CO", name: "Colombia" }, { code: "KM", name: "Comoros" }, { code: "CG", name: "Congo" },
    { code: "CD", name: "Congo (Democratic Republic)" }, { code: "CR", name: "Costa Rica" },
    { code: "CI", name: "Côte d'Ivoire" }, { code: "HR", name: "Croatia" }, { code: "CU", name: "Cuba" },
    { code: "CY", name: "Cyprus" }, { code: "CZ", name: "Czech Republic" }, { code: "DK", name: "Denmark" },
    { code: "DJ", name: "Djibouti" }, { code: "DM", name: "Dominica" }, { code: "DO", name: "Dominican Republic" },
    { code: "EC", name: "Ecuador" }, { code: "EG", name: "Egypt" }, { code: "SV", name: "El Salvador" },
    { code: "GQ", name: "Equatorial Guinea" }, { code: "ER", name: "Eritrea" }, { code: "EE", name: "Estonia" },
    { code: "SZ", name: "Eswatini" }, { code: "ET", name: "Ethiopia" }, { code: "FJ", name: "Fiji" },
    { code: "FI", name: "Finland" }, { code: "FR", name: "France" }, { code: "GA", name: "Gabon" },
    { code: "GM", name: "Gambia" }, { code: "GE", name: "Georgia" }, { code: "DE", name: "Germany" },
    { code: "GH", name: "Ghana" }, { code: "GR", name: "Greece" }, { code: "GD", name: "Grenada" },
    { code: "GT", name: "Guatemala" }, { code: "GN", name: "Guinea" }, { code: "GW", name: "Guinea-Bissau" },
    { code: "GY", name: "Guyana" }, { code: "HT", name: "Haiti" }, { code: "HN", name: "Honduras" },
    { code: "HU", name: "Hungary" }, { code: "IS", name: "Iceland" }, { code: "IN", name: "India" },
    { code: "ID", name: "Indonesia" }, { code: "IR", name: "Iran" }, { code: "IQ", name: "Iraq" },
    { code: "IE", name: "Ireland" }, { code: "IL", name: "Israel" }, { code: "IT", name: "Italy" },
    { code: "JM", name: "Jamaica" }, { code: "JP", name: "Japan" }, { code: "JO", name: "Jordan" },
    { code: "KZ", name: "Kazakhstan" }, { code: "KE", name: "Kenya" }, { code: "KI", name: "Kiribati" },
    { code: "KP", name: "North Korea" }, { code: "KR", name: "South Korea" }, { code: "KW", name: "Kuwait" },
    { code: "KG", name: "Kyrgyzstan" }, { code: "LA", name: "Laos" }, { code: "LV", name: "Latvia" },
    { code: "LB", name: "Lebanon" }, { code: "LS", name: "Lesotho" }, { code: "LR", name: "Liberia" },
    { code: "LY", name: "Libya" }, { code: "LI", name: "Liechtenstein" }, { code: "LT", name: "Lithuania" },
    { code: "LU", name: "Luxembourg" }, { code: "MG", name: "Madagascar" }, { code: "MW", name: "Malawi" },
    { code: "MY", name: "Malaysia" }, { code: "MV", name: "Maldives" }, { code: "ML", name: "Mali" },
    { code: "MT", name: "Malta" }, { code: "MH", name: "Marshall Islands" }, { code: "MR", name: "Mauritania" },
    { code: "MU", name: "Mauritius" }, { code: "MX", name: "Mexico" }, { code: "FM", name: "Micronesia" },
    { code: "MD", name: "Moldova" }, { code: "MC", name: "Monaco" }, { code: "MN", name: "Mongolia" },
    { code: "ME", name: "Montenegro" }, { code: "MA", name: "Morocco" }, 
    { code: "MZ", name: "Mozambique" }, { code: "MM", name: "Myanmar" }, { code: "NA", name: "Namibia" },
    { code: "NR", name: "Nauru" }, { code: "NP", name: "Nepal" }, { code: "NL", name: "Netherlands" },
    { code: "NZ", name: "New Zealand" }, { code: "NI", name: "Nicaragua" }, { code: "NE", name: "Niger" },
    { code: "NG", name: "Nigeria" }, { code: "MK", name: "North Macedonia" }, { code: "NO", name: "Norway" },
    { code: "OM", name: "Oman" }, { code: "PK", name: "Pakistan" }, { code: "PW", name: "Palau" },
    { code: "PS", name: "Palestine" }, { code: "PA", name: "Panama" }, { code: "PG", name: "Papua New Guinea" },
    { code: "PY", name: "Paraguay" }, { code: "PE", name: "Peru" }, { code: "PH", name: "Philippines" },
    { code: "PL", name: "Poland" }, { code: "PT", name: "Portugal" }, { code: "QA", name: "Qatar" },
    { code: "RO", name: "Romania" }, { code: "RU", name: "Russia" }, { code: "RW", name: "Rwanda" },
    { code: "KN", name: "Saint Kitts and Nevis" }, { code: "LC", name: "Saint Lucia" },
    { code: "VC", name: "Saint Vincent and the Grenadines" }, { code: "WS", name: "Samoa" },
    { code: "SM", name: "San Marino" }, { code: "ST", name: "Sao Tome and Principe" },
    { code: "SA", name: "Saudi Arabia" }, { code: "SN", name: "Senegal" }, { code: "RS", name: "Serbia" },
    { code: "SC", name: "Seychelles" }, { code: "SL", name: "Sierra Leone" }, { code: "SG", name: "Singapore" },
    { code: "SK", name: "Slovakia" }, { code: "SI", name: "Slovenia" }, { code: "SB", name: "Solomon Islands" },
    { code: "SO", name: "Somalia" }, { code: "ZA", name: "South Africa" }, { code: "SS", name: "South Sudan" },
    { code: "ES", name: "Spain" }, { code: "LK", name: "Sri Lanka" }, { code: "SD", name: "Sudan" },
    { code: "SR", name: "Suriname" }, { code: "SE", name: "Sweden" }, { code: "CH", name: "Switzerland" },
    { code: "SY", name: "Syria" }, { code: "TW", name: "Taiwan" }, { code: "TJ", name: "Tajikistan" },
    { code: "TZ", name: "Tanzania" }, { code: "TH", name: "Thailand" }, { code: "TL", name: "Timor-Leste" },
    { code: "TG", name: "Togo" }, { code: "TO", name: "Tonga" }, { code: "TT", name: "Trinidad and Tobago" },
    { code: "TN", name: "Tunisia" }, { code: "TR", name: "Turkey" }, { code: "TM", name: "Turkmenistan" },
    { code: "TV", name: "Tuvalu" }, { code: "UG", name: "Uganda" }, { code: "UA", name: "Ukraine" },
    { code: "AE", name: "United Arab Emirates" }, { code: "GB", name: "United Kingdom" },
    { code: "US", name: "United States" }, { code: "UY", name: "Uruguay" }, { code: "UZ", name: "Uzbekistan" },
    { code: "VU", name: "Vanuatu" }, { code: "VA", name: "Vatican City" }, { code: "VE", name: "Venezuela" },
    { code: "VN", name: "Vietnam" }, { code: "YE", name: "Yemen" }, { code: "ZM", name: "Zambia" },
    { code: "ZW", name: "Zimbabwe" }
];

/* -------------------------
   GLOBAL VARS
-------------------------- */
let paxIndex = 1;
let choicesInstances = {};

/* -------------------------
   PASSPORT HINT
-------------------------- */
function showPassportHint(inputElement) {
    const passengerDiv = inputElement.closest('.passenger');
    const hintDiv = passengerDiv.querySelector('.passport-hint-inline');

    if (hintDiv && !hintDiv.classList.contains('active')) {
        hintDiv.classList.add('active');
    }
}

/* -------------------------
   REMOVE PASSENGER
-------------------------- */
function removePassenger(button) {
    const passenger = button.closest('.passenger');
    const passengers = document.querySelectorAll('.passenger');

    if (passengers.length > 1) passenger.remove();
    else alert('At least one passenger is required!');
}

/* -------------------------
   ADD PASSENGER
-------------------------- */
function addPassenger() {
    paxIndex++;

    const sec = document.getElementById('passenger-section');

    const html = `
    <div class="passenger">
        <div class="passenger-header">
            <span class="passenger-number"><i class="fas fa-user"></i> Passenger ${paxIndex}</span>
            <button type="button" class="btn btn-remove btn-sm" onclick="removePassenger(this)">
                <i class="fas fa-trash"></i> Remove
            </button>
        </div>

        <div class="row g-3">

            <div class="col-md-2">
                <label class="form-label">Title</label>
                <select name="Passengers[${paxIndex}][PaxTitle]" class="form-select standard-select-new" required>
                    <option value="MR">MR</option>
                    <option value="MRS">MRS</option>
                    <option value="MS">MS</option>
                    <option value="MSTR">MSTR</option>
                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label">First & Middle Name</label>
                <input name="Passengers[${paxIndex}][FirstName]" 
                       class="form-control name-field" 
                       required 
                       onfocus="showPassportHint(this)">
            </div>

            <div class="col-md-5">
                <label class="form-label">Last Name</label>
                <input name="Passengers[${paxIndex}][LastName]" 
                       class="form-control name-field" 
                       required 
                       onfocus="showPassportHint(this)">
            </div>

            <div class="col-12">
                <div class="passport-hint-inline">
                    <h6><i class="fas fa-exclamation-triangle"></i> Enter name exactly as on passport</h6>

                    <div class="passport-images-container">
                        <div class="passport-image-box">
                            <span class="passport-image-label">First / Middle Example</span>
                            <img src="/assets/images/passport-sample.jpg" class="passport-sample-image">
                        </div>

                        <div class="passport-image-box">
                            <span class="passport-image-label">Last Name Example</span>
                            <img src="/assets/images/passport-sample1.jpg" class="passport-sample-image">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Gender</label>
                <select name="Passengers[${paxIndex}][Gender]" class="form-select standard-select-new" required>
                    <option value="" disabled selected>Select</option>
                    <option value="M">Male</option>
                    <option value="F">Female</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Passenger Type</label>
                <select name="Passengers[${paxIndex}][PaxTypeID]" class="form-select standard-select-new" required>
                    <option value="1">Adult</option>
                    <option value="2">Child</option>
                    <option value="3">Infant</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <div class="date-picker-wrapper">
                    <input name="Passengers[${paxIndex}][DOB]" type="text" class="form-control dob-date-new" placeholder="Select Date" required>
                    <i class="far fa-calendar-alt date-icon"></i>
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nationality</label>
                <select name="Passengers[${paxIndex}][Nationality]" class="form-select country-select-new" required></select>
            </div>

            <div class="col-md-12">
                <label class="form-label">Country of Residence</label>
                <select name="Passengers[${paxIndex}][CountryOfResidenceCode]" class="form-select country-select-new" required></select>
            </div>

            <div class="col-12 mt-3">
                <div class="passport-section">
                    <h6><i class="fas fa-passport"></i> Passport Info</h6>

                    <div class="row g-3">
                        <input type="hidden" name="Passengers[${paxIndex}][PassportInfo][DocumentTypeId]" value="1">

                        <div class="col-md-4">
                            <label class="form-label">Number</label>
                            <input name="Passengers[${paxIndex}][PassportInfo][Number]" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Issue Country</label>
                            <select name="Passengers[${paxIndex}][PassportInfo][IssueCountryCode]" class="form-select country-select-new" required></select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Issue City</label>
                            <input name="Passengers[${paxIndex}][PassportInfo][IssueCity]" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Issue Date</label>
                            <div class="date-picker-wrapper">
                                <input name="Passengers[${paxIndex}][PassportInfo][IssueDate]" type="text" class="form-control issue-date-new" placeholder="Select Date" required>
                                <i class="far fa-calendar-alt date-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <div class="date-picker-wrapper">
                                <input name="Passengers[${paxIndex}][PassportInfo][ExpiryDate]" type="text" class="form-control expiry-date-new" placeholder="Select Date" required>
                                <i class="far fa-calendar-alt date-icon"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>`;

    sec.insertAdjacentHTML('beforeend', html);

    initializeNewCountryDropdowns();
    initializeNewStandardDropdowns();
    initFlatpickrForNewDates();
}

/* -------------------------
   DROPDOWN INITIALIZATION
-------------------------- */
function initializeCountryDropdown(selectElement) {
    const sortedCountries = [...countries].sort((a, b) => a.name.localeCompare(b.name));

    // Add placeholder option
    const placeholder = document.createElement("option");
    placeholder.value = "";
    placeholder.textContent = "Select Country";
    placeholder.disabled = true;
    placeholder.selected = true;
    selectElement.appendChild(placeholder);

    // Now load all countries
    sortedCountries.forEach(c => {
        const opt = document.createElement("option");
        opt.value = c.code;
        opt.textContent = `${c.name} (${c.code})`;
        selectElement.appendChild(opt);
    });

    const choicesInstance = new Choices(selectElement, {
        searchEnabled: true,
        searchPlaceholderValue: "Search...",
        searchChoices: true,
        shouldSort: false,
        position: "bottom",
        itemSelectText: "",
        allowHTML: true
    });

    choicesInstances[selectElement.name] = choicesInstance;
}

function initializeAllCountryDropdowns() {
    document.querySelectorAll('.country-select:not(.initialized)').forEach(select => {
        initializeCountryDropdown(select);
        select.classList.add('initialized');
    });
}

function initializeAllStandardDropdowns() {
    document.querySelectorAll('.standard-select:not(.initialized)').forEach(select => {
        const choicesInstance = new Choices(select, {
            searchEnabled: false,
            shouldSort: false,
            position: "bottom",
            allowHTML: false
        });

        choicesInstances[select.name] = choicesInstance;
        select.classList.add('initialized');
    });
}

function initializeNewCountryDropdowns() {
    document.querySelectorAll('.country-select-new').forEach(select => {
        initializeCountryDropdown(select);
        select.classList.remove('country-select-new');
        select.classList.add('country-select', 'initialized');
    });
}

function initializeNewStandardDropdowns() {
    document.querySelectorAll('.standard-select-new').forEach(select => {
        const choicesInstance = new Choices(select, {
            searchEnabled: false,
            shouldSort: false,
            position: "bottom",
            allowHTML: false
        });

        choicesInstances[select.name] = choicesInstance;
        select.classList.remove('standard-select-new');
        select.classList.add('standard-select', 'initialized');
    });
}

/* -------------------------
   FLATPICKR FOR DATE INPUTS
-------------------------- */
function initFlatpickrForDates() {
    // DOB dates
    flatpickr("input.dob-date", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            // Handle manual typing in d-m-Y format
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });

    // Issue dates
    flatpickr("input.issue-date", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });

    // Expiry dates
    flatpickr("input.expiry-date", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });
}

function initFlatpickrForNewDates() {
    // For dynamically added DOB fields
    flatpickr(".dob-date-new", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });

    // For dynamically added issue date fields
    flatpickr(".issue-date-new", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });

    // For dynamically added expiry date fields
    flatpickr(".expiry-date-new", {
        altInput: true,
        altFormat: "d M Y",
        dateFormat: "Y-m-d",
        disableMobile: false,
        allowInput: true,
        clickOpens: true,
        parseDate: (datestr, format) => {
            datestr = datestr.trim();
            datestr = datestr.replace(/\//g, "-").replace(/\s+/g, "-");
            const parts = datestr.split("-");
            if (parts.length === 3) {
                const [dd, mm, yyyy] = parts.map(Number);
                return new Date(yyyy, mm - 1, dd);
            }
            return new Date(datestr);
        }
    });
}

function displayVAT() {
    const totalStr = document.getElementById('totalAmount').innerText.replace('BHD ', '');
    const total = parseFloat(totalStr) || 0;

    // VAT included logic
    const subTotal = total / 1.10;     // price before VAT
    const vat = total - subTotal;      // VAT portion

    document.getElementById('subTotal').innerText = 'BHD ' + subTotal.toFixed(2);
    document.getElementById('vatAmount').innerText = 'BHD ' + vat.toFixed(2);
}

window.addEventListener('DOMContentLoaded', displayVAT);


/* -------------------------
   FORM SUBMIT HANDLER
-------------------------- */
function handleSubmit(event) {
    const form = event.target;

    if (!form.checkValidity()) return true;

    document.getElementById('loadingOverlay').classList.add('active');
    return true;
}

/* -------------------------
   ON PAGE LOAD
-------------------------- */
function initializeDropdowns() {
    setTimeout(() => {
        initializeAllCountryDropdowns();
        initializeAllStandardDropdowns();
        initFlatpickrForDates();
    }, 100);
}

if (document.readyState === 'loading')
    document.addEventListener('DOMContentLoaded', initializeDropdowns);
else
    initializeDropdowns();
</script>

</body>
</html>