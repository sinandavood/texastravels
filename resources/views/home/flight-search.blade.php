<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')

    <body>
        <div class="page-wrapper">
            @include('home.header')

            <!-- HERO / SEARCH -->
            <section class="hero-compact bgc-black rel z-2">
                <div class="container container-1400">
                    <div class="hero-inner grid-hero">
                        <!-- Left / Branding -->
                        <div class="hero-left">
                            @if(session('contact_success_msg'))
                                <div class="container mb-3" id="SuccessAlert">
                                    <div class="row align-items-center justify-content-end p-3 w-100" style="position:fixed;z-index:999;bottom:3%;">
                                        <div class="col-md-5 col-12">
                                            <div class="success_msg_pop bg-success" style="border-radius: 6px;padding: 8px;color: #edffe9;">
                                                <div class="d-flex justify-content-between align-items-baseline">
                                                    <b><i class="fa fa-check me-2" aria-hidden="true"></i> {{session('contact_success_msg')}}</b>
                                                    <i class="fa fa-times" aria-hidden="true" role="button" onclick="hideAlert()"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <h1 class="hero-title">Find flights for your journey</h1>
                            <p class="hero-sub">Discover flight ticket deals for a smooth, budget-friendly travel experience.
Find the best prices in seconds and plan your journey with ease.</p>
                        </div>

                        <!-- Right / Search Card -->
                        <div class="hero-right">
                            <div class="search-card-wrapper">
                                <form id="flightSearch" class="search-card" action="{{route('flight.search')}}" method="post">
                                    @csrf

                                    <!-- Travel type pills -->
                                    <div class="travel-type" role="radiogroup" aria-label="Travel type">
                                        <label class="pill-type" tabindex="0">
                                            <input class="form-check-input" checked type="radio" name="travel_type" id="one-way" value="one-way">
                                            <span>One Way</span>
                                        </label>
                                        <label class="pill-type" tabindex="0">
                                            <input class="form-check-input" type="radio" name="travel_type" id="round-trip" value="round-trip">
                                            <span>Round Trip</span>
                                        </label>
                                    </div>

                                    <!-- ROW 1: FROM | TO | DEPARTURE -->
                                    <div class="inputs-row inputs-row-1">
                                        <!-- FROM - Bootstrap Dropdown -->
                                        <div class="input-wrap">
                                            <label class="floating-label" for="from_textBox">From</label>
                                            <button type="button" class="swap-btn" id="swapBtn" title="Swap from/to" aria-label="Swap from and to">
                                                <i class="fas fa-exchange-alt"></i>
                                            </button>
                                            <div class="input-icon">
                                                <i class="fas fa-plane-departure"></i>
                                            </div>
                                            <input
                                                type="text"
                                                class="pill-input form-control"
                                                id="from_textBox"
                                                name="from_dep"
                                                required
                                                autocomplete="off"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                            <ul class="dropdown-menu airport-dropdown" id="from-dropdown" aria-labelledby="from_textBox">
                                                <!-- Results will be populated here -->
                                            </ul>
                                        </div>

                                        <!-- TO - Bootstrap Dropdown -->
                                        <div class="input-wrap">
                                            <label class="floating-label" for="to_textBox">To</label>
                                            <div class="input-icon">
                                                <i class="fas fa-plane-arrival"></i>
                                            </div>
                                            <input
                                                type="text"
                                                class="pill-input form-control"
                                                id="to_textBox"
                                                name="to_arv"
                                                required
                                                autocomplete="off"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                            <ul class="dropdown-menu airport-dropdown" id="to-dropdown" aria-labelledby="to_textBox">
                                                <!-- Results will be populated here -->
                                            </ul>
                                        </div>

                                        <!-- DEPART DATE -->
                                        <div class="input-wrap date-wrap">
                                            <label class="floating-label" for="trv_date">Departure</label>
                                            <div class="input-icon">
                                                <i class="fal fa-calendar-alt"></i>
                                            </div>
                                            <input
                                                type="text"
                                                class="pill-input flat-input form-control"
                                                id="trv_date"
                                                name="travel_date"
                                                placeholder="Select departure date"
                                                required
                                            >
                                        </div>
                                    </div>

                                    <!-- ROW 2: RETURN | PASSENGERS | EMPTY -->
                                    <div class="inputs-row inputs-row-2">
                                        <!-- RETURN DATE -->
                                        <div class="input-wrap date-wrap" id="return_date_wrap" style="opacity:0.6">
                                            <label class="floating-label" for="rtn_date">Return</label>
                                            <div class="input-icon">
                                                <i class="fal fa-calendar-alt"></i>
                                            </div>
                                            <input
                                                type="text"
                                                class="pill-input flat-input form-control"
                                                id="rtn_date"
                                                name="return_date"
                                                placeholder="Select return date"
                                                disabled
                                            >
                                        </div>

                                        <!-- PASSENGERS - Custom Dropdown -->
                                        <div class="input-wrap passenger-wrap">
                                            <label class="floating-label floating-active" for="passengerDisplay">Travellers & Class</label>
                                            <div class="input-icon">
                                                <i class="fal fa-users"></i>
                                            </div>

                                            <!-- CLICKABLE DISPLAY -->
                                            <div 
                                                class="passenger-display" 
                                                id="passengerDisplay"
                                                role="button"
                                                tabindex="0"
                                                data-bs-toggle=""
                                            >
                                                <span id="displayText">1 Adult — Economy</span>
                                                <i class="fas fa-chevron-down dropdown-arrow"></i>
                                            </div>

                                            <!-- CUSTOM DROPDOWN -->
                                            <div class="passenger-dropdown-menu">
                                                <div class="passenger-section">
                                                    <h6 class="section-title">Travellers</h6>
                                                    
                                                    <div class="passenger-row">
                                                        <div class="passenger-info">
                                                            
                                                            <span class="passenger-desc">(12+ years)</span>
                                                        </div>
                                                        <div class="passenger-controls">
                                                            <button type="button" class="counter-btn" data-action="decrease" data-target="adults">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="number" id="adults" name="adults" min="1" max="9" value="1" class="counter-input" readonly>
                                                            <button type="button" class="counter-btn" data-action="increase" data-target="adults">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="passenger-row">
                                                        <div class="passenger-info">
                                                            
                                                            <span class="passenger-desc">(2-11 years)</span>
                                                        </div>
                                                        <div class="passenger-controls">
                                                            <button type="button" class="counter-btn" data-action="decrease" data-target="childs">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="number" id="childs" name="childs" min="0" max="9" value="0" class="counter-input" readonly>
                                                            <button type="button" class="counter-btn" data-action="increase" data-target="childs">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="passenger-row">
                                                        <div class="passenger-info">
                                                            
                                                            <span class="passenger-desc">(Under 2 years)</span>
                                                        </div>
                                                        <div class="passenger-controls">
                                                            <button type="button" class="counter-btn" data-action="decrease" data-target="infants">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="number" id="infants" name="infants" min="0" max="9" value="0" class="counter-input" readonly>
                                                            <button type="button" class="counter-btn" data-action="increase" data-target="infants">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="divider"></div>

                                                <div class="class-section">
                                                    <h6 class="section-title">Class</h6>
                                                    <div class="class-options">
                                                        <label class="class-option">
                                                            <input type="radio" name="travel_class" value="0" checked>
                                                            <span class="class-card">
                                                                <i class="fas fa-chair"></i>
                                                                <span>Economy</span>
                                                            </span>
                                                        </label>
                                                        <label class="class-option">
                                                            <input type="radio" name="travel_class" value="1">
                                                            <span class="class-card">
                                                                <i class="fas fa-briefcase"></i>
                                                                <span>Business</span>
                                                            </span>
                                                        </label>
                                                        <label class="class-option">
                                                            <input type="radio" name="travel_class" value="2">
                                                            <span class="class-card">
                                                                <i class="fas fa-crown"></i>
                                                                <span>First Class</span>
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- EMPTY SPACE -->
                                        <div class="input-wrap empty-space"></div>
                                    </div>

                                    <!-- ROW 3: SEARCH BUTTON -->
                                    <div class="inputs-row inputs-row-3">
                                        <div class="input-wrap search-btn-wrap">
                                            <button type="submit" class="btn-search theme-btn" id="searchSubmitBtn" aria-label="Search flights">
                                                <span data-hover="Search">Search</span>
                                                <i class="far fa-search ms-2"></i>
                                            </button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- ✈ Flight Search Loader Overlay -->
            <div class="flight-search-overlay" id="flightSearchOverlay">
                <div class="flight-animation-container">
                    <div class="flight-locations">
                        <div class="location">
                            <div class="location-icon"><i class="fas fa-plane-departure"></i></div>
                            <div class="location-name" id="animFromCity">Bahrain</div>
                            <div class="location-code" id="animFromCode">BAH</div>
                        </div>
                        <div class="location">
                            <div class="location-icon"><i class="fas fa-plane-arrival"></i></div>
                            <div class="location-name" id="animToCity">Dubai</div>
                            <div class="location-code" id="animToCode">DXB</div>
                        </div>
                    </div>
                    <div class="flight-path-container">
                        <svg class="flight-path-svg" viewBox="0 0 400 150" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
                            <path id="planePath" class="flight-path" d="M 20,100 Q 200,20 400,100" />
                        </svg>
                        <div class="airplane">✈</div>
                    </div>
                    <div class="search-message">
                        <h3>Searching for best flights <div class="loading-dots"><span></span><span></span><span></span></div></h3>
                        <p>Please wait while we find the perfect options for you</p>
                    </div>
                </div>
            </div>

            @include('home.footer')
        </div>

        @include('home.scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> 

<script>
// Simple debounce utility
function debounce(fn, wait) {
    let t;
    return function () {
        const ctx = this, args = arguments;
        clearTimeout(t);
        t = setTimeout(function () {
            fn.apply(ctx, args);
        }, wait);
    };
}

// Swap From / To
document.addEventListener('DOMContentLoaded', function () {
    const swapBtn = document.getElementById('swapBtn');
    if (swapBtn) {
        swapBtn.addEventListener('click', function () {
            const from = document.getElementById('from_textBox');
            const to = document.getElementById('to_textBox');
            const tmp = from.value;
            from.value = to.value;
            to.value = tmp;

            const tmpCode = from.getAttribute('data-code');
            from.setAttribute('data-code', to.getAttribute('data-code') || '');
            to.setAttribute('data-code', tmpCode || '');

            [from, to].forEach(function (inp) {
                const wrap = inp.closest('.input-wrap');
                if (!wrap) return;
                const label = wrap.querySelector('.floating-label');
                if (!label) return;
                if (inp.value.trim() !== '') {
                    label.classList.add('floating-active');
                } else {
                    label.classList.remove('floating-active');
                }
            });
        });
    }
});

// Bootstrap Dropdown Autocomplete for FROM / TO
$(document).ready(function () {
    const minQueryLength = 2;
    let fromDropdown, toDropdown;

    // Initialize Bootstrap dropdowns
    const fromInput = document.getElementById('from_textBox');
    const toInput = document.getElementById('to_textBox');
    
    if (fromInput) {
        fromDropdown = new bootstrap.Dropdown(fromInput, {
            autoClose: true
        });
    }
    
    if (toInput) {
        toDropdown = new bootstrap.Dropdown(toInput, {
            autoClose: true
        });
    }

    function renderDropdownList($dropdown, data) {
        $dropdown.empty();
        if (data.length > 0) {
            $.each(data, function (index, airport) {
                const item = $(`
                    <li>
                        <a class="dropdown-item airport-item" href="#" 
                           data-code="${airport.code}" 
                           data-label="${airport.code} - ${airport.cityName}">
                            <strong>${airport.code}</strong> - ${airport.cityName}
                        </a>
                    </li>
                `);
                $dropdown.append(item);
            });
        } else {
            $dropdown.append('<li><span class="dropdown-item-text text-muted">No results found</span></li>');
        }
    }

    const fetchAirports = debounce(function (query, $dropdown, dropdownInstance) {
        if (!query || query.length < minQueryLength) {
            $dropdown.empty();
            if (dropdownInstance) {
                bootstrap.Dropdown.getInstance(dropdownInstance._element)?.hide();
            }
            return;
        }

        $.ajax({
            url: "{{ route('airports.search') }}",
            type: "GET",
            data: { key: query },
            success: function (data) {
                renderDropdownList($dropdown, data);
                // Show dropdown
                if (dropdownInstance && data.length > 0) {
                    dropdownInstance.show();
                }
            },
            error: function () {
                $dropdown.empty().append('<li><span class="dropdown-item-text text-danger">Error loading airports</span></li>');
            }
        });
    }, 300);

    // FROM input handling
    $('#from_textBox').on('focus click', function () {
        $(this).val('');
        $(this).removeAttr('data-code');
        const wrap = $(this).closest('.input-wrap');
        const label = wrap.find('.floating-label');
        if (label.length) {
            label.removeClass('floating-active');
        }
        $('#from-dropdown').empty();
    });

    $('#from_textBox').on('input', function () {
        const q = $(this).val();
        fetchAirports(q, $('#from-dropdown'), fromDropdown);
    });

    // TO input handling
    $('#to_textBox').on('focus click', function () {
        $(this).val('');
        $(this).removeAttr('data-code');
        const wrap = $(this).closest('.input-wrap');
        const label = wrap.find('.floating-label');
        if (label.length) {
            label.removeClass('floating-active');
        }
        $('#to-dropdown').empty();
    });

    $('#to_textBox').on('input', function () {
        const q = $(this).val();
        fetchAirports(q, $('#to-dropdown'), toDropdown);
    });

    // Select FROM airport
    $(document).on('click', '#from-dropdown .airport-item', function (e) {
        e.preventDefault();
        const label = $(this).data('label');
        const code = $(this).data('code');

        $('#from_textBox')
            .val(label)
            .attr('data-code', code);

        const wrap = $('#from_textBox').closest('.input-wrap');
        const labelEl = wrap.find('.floating-label');
        if (labelEl.length) {
            labelEl.addClass('floating-active');
        }

        fromDropdown?.hide();
    });

    // Select TO airport
    $(document).on('click', '#to-dropdown .airport-item', function (e) {
        e.preventDefault();
        const label = $(this).data('label');
        const code = $(this).data('code');

        $('#to_textBox')
            .val(label)
            .attr('data-code', code);

        const wrap = $('#to_textBox').closest('.input-wrap');
        const labelEl = wrap.find('.floating-label');
        if (labelEl.length) {
            labelEl.addClass('floating-active');
        }

        toDropdown?.hide();
    });
});

// Floating label behavior for text/date inputs
(function () {
    function setupFloating(inputSelector) {
        document.querySelectorAll(inputSelector).forEach(function (inp) {
            const wrap = inp.closest('.input-wrap');
            if (!wrap) return;
            const label = wrap.querySelector('.floating-label');
            if (!label) return;

            function update() {
                if (inp.value && inp.value.trim() !== '') {
                    label.classList.add('floating-active');
                } else {
                    label.classList.remove('floating-active');
                }
            }

            update();

            inp.addEventListener('input', update);
            inp.addEventListener('focus', function () {
                label.classList.add('floating-focus');
            });
            inp.addEventListener('blur', function () {
                label.classList.remove('floating-focus');
            });
        });
    }

    setupFloating('.pill-input:not(.flat-input)');
})();

// Flatpickr initialization for dates
(function () {
    if (typeof flatpickr === 'undefined') {
        console.warn('flatpickr not found.');
        return;
    }

    // Departure
    flatpickr("#trv_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        altInput: true,
        altFormat: "M d, Y",
        defaultDate: "today",
        onReady: function (selectedDates, dateStr, instance) {
            const wrap = instance.altInput.parentElement.closest('.input-wrap');
            if (!wrap) return;
            const label = wrap.querySelector('.floating-label');
            if (label) {
                label.classList.add('floating-active');
            }
        },
        onChange: function (selectedDates) {
            const travelType = $('input[name="travel_type"]:checked').val();
            if (travelType === "round-trip" && selectedDates.length > 0) {
                const travelDate = selectedDates[0];
                const returnPicker = document.querySelector("#rtn_date")._flatpickr;
                if (returnPicker) {
                    let currentReturn = returnPicker.selectedDates[0];
                    if (!currentReturn || currentReturn < travelDate) {
                        let returnDate = new Date(travelDate);
                        returnDate.setDate(travelDate.getDate() + 7);
                        returnPicker.setDate(returnDate, true);
                    }
                }
            }
        }
    });

    // Return
    flatpickr("#rtn_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        altInput: true,
        altFormat: "M d, Y",
        onReady: function (selectedDates, dateStr, instance) {
            const wrap = instance.altInput.parentElement.closest('.input-wrap');
            if (!wrap) return;
            const label = wrap.querySelector('.floating-label');
            if (label && selectedDates.length > 0) {
                label.classList.add('floating-active');
            }
        },
        onChange: function (selectedDates) {
            const wrap = document.querySelector('#return_date_wrap');
            if (!wrap) return;
            const label = wrap.querySelector('.floating-label');
            if (label && selectedDates.length > 0) {
                label.classList.add('floating-active');
            }
        }
    });

    // Toggle round-trip / one-way
    $('input[name="travel_type"]').on('change', function () {
        const travelType = $(this).val();
        const wrap = $('#return_date_wrap');
        const rtnInput = document.getElementById('rtn_date');
        const rtnPicker = rtnInput && rtnInput._flatpickr;

        if (!rtnPicker) return;

        if (travelType === "round-trip") {
            wrap.css('opacity', '1');
            $('#rtn_date').prop('disabled', false);
            if (rtnPicker.altInput) rtnPicker.altInput.disabled = false;

            const trvInp = document.getElementById('trv_date');
            const trvPicker = trvInp && trvInp._flatpickr;
            if (trvPicker && trvPicker.selectedDates[0]) {
                const travelDate = trvPicker.selectedDates[0];
                let returnDate = new Date(travelDate);
                returnDate.setDate(travelDate.getDate() + 7);

                let currentReturn = rtnPicker.selectedDates[0];
                if (!currentReturn || currentReturn <= travelDate) {
                    rtnPicker.setDate(returnDate, true);
                }
            }

            wrap.find('.floating-label').addClass('floating-active');
        } else {
            wrap.css('opacity', '0.5');
            $('#rtn_date').prop('disabled', true);
            if (rtnPicker.altInput) rtnPicker.altInput.disabled = true;
            rtnPicker.clear();
            wrap.find('.floating-label').removeClass('floating-active');
        }
    });
})();

// Passenger Dropdown Logic
document.addEventListener("DOMContentLoaded", function () {

    const trigger = document.getElementById("passengerDisplay");
    const menu = document.querySelector(".passenger-dropdown-menu");
    const arrow = trigger.querySelector(".dropdown-arrow");
    let open = false;

    // Prevent Bootstrap from interfering
    trigger.setAttribute('data-bs-toggle', '');
    
    // Toggle dropdown
    trigger.addEventListener("click", (e) => {
        e.stopPropagation();
        e.preventDefault();
        open = !open;
        trigger.classList.toggle("active", open);
        menu.classList.toggle("show", open);
        arrow?.classList.toggle("rotate", open);
    });

    // Prevent closing when clicking inside
    menu.addEventListener("click", function(e){
        e.stopPropagation();
    });

    // Close when clicking outside
    document.addEventListener("click", () => {
        if(open){
            open = false;
            trigger.classList.remove("active");
            menu.classList.remove("show");
            arrow?.classList.remove("rotate");
        }
    });

    // Counter buttons
    document.querySelectorAll(".counter-btn").forEach(btn => {
        btn.addEventListener("click", function(e) {
            e.preventDefault();
            const action = this.getAttribute("data-action");
            const target = this.getAttribute("data-target");
            const input = document.getElementById(target);
            
            if (!input) return;
            
            let val = parseInt(input.value) || 0;
            const min = parseInt(input.getAttribute("min")) || 0;
            const max = parseInt(input.getAttribute("max")) || 9;
            
            if (action === "increase" && val < max) {
                input.value = val + 1;
            } else if (action === "decrease" && val > min) {
                input.value = val - 1;
            }
            
            updateDisplay();
        });
    });

    // Update display
    function updateDisplay() {
        let adults = +document.getElementById("adults").value || 1;
        let childs = +document.getElementById("childs").value || 0;
        let infants = +document.getElementById("infants").value || 0;
        
        const selectedClass = document.querySelector('input[name="travel_class"]:checked');
        let className = "Economy";
        if (selectedClass) {
            const classValue = selectedClass.value;
            if (classValue === "1") className = "Business";
            else if (classValue === "2") className = "First Class";
        }

        let result = [];
        if(adults) result.push(`${adults} Adult${adults>1?'s':''}`);
        if(childs) result.push(`${childs} Child${childs>1?'ren':''}`);
        if(infants) result.push(`${infants} Infant${infants>1?'s':''}`);

        if(result.length===0) result.push("1 Adult");

        document.getElementById("displayText").innerText = `${result.join(", ")} — ${className}`;
    }

    // Listen to class radio changes
    document.querySelectorAll('input[name="travel_class"]').forEach(radio => {
        radio.addEventListener("change", updateDisplay);
    });

    updateDisplay();
});


// Flight Search Animation
function parseLocation(input) {
    if (!input) return { code: '', city: '' };
    const parts = input.trim().split('-');
    if (parts.length >= 2) {
        return { code: parts[0].trim().toUpperCase(), city: parts[1].trim() };
    } else {
        const code = input.trim().toUpperCase();
        return { code: code, city: code };
    }
}

function showFlightAnimation(fromLocation, toLocation) {
    const from = parseLocation(fromLocation);
    const to = parseLocation(toLocation);
    document.getElementById('animFromCode').textContent = from.code;
    document.getElementById('animFromCity').textContent = from.city;
    document.getElementById('animToCode').textContent = to.code;
    document.getElementById('animToCity').textContent = to.city;
    document.getElementById('flightSearchOverlay').classList.add('active');
}

$(document).ready(function () {
    $('#flightSearch').on('submit', function () {
        const fromLabel = $('#from_textBox').val() || 'BAH - Bahrain';
        const toLabel = $('#to_textBox').val() || 'DXB - Dubai';

        const fromCode = $('#from_textBox').attr('data-code') || (fromLabel.split('-')[0] || '').trim().toUpperCase();
        const toCode = $('#to_textBox').attr('data-code') || (toLabel.split('-')[0] || '').trim().toUpperCase();

        $('#from_textBox').val(fromCode);
        $('#to_textBox').val(toCode);

        showFlightAnimation(fromLabel, toLabel);
    });
});

// Success alert auto-hide
function hideAlert() {
    document.getElementById('SuccessAlert')?.remove();
}

// Auto hide success message after 5 seconds
setTimeout(function() {
    hideAlert();
}, 5000);
</script>
<style>
    :root {
    --primary-color: #634b9f;
    --primary-dark: #523a85;
    --muted: #6b6b6b;
    --card-bg: #ffffff;
}

body {
    font-family: "Inter", "Poppins", Helvetica, Arial, sans-serif;
    background: #1a1d1f;
    color: #fff;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.container-1400 {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 18px;
}

.hero-compact {
    padding: 100px 0 36px;
    background: #1a1d1f;
    overflow-x: hidden;
}

.grid-hero {
    display: flex;
    gap: 40px;
    align-items: center;
}

.hero-left {
    flex: 0 0 380px;
    max-width: 380px;
    padding: 20px 0;
    text-align: left;
}

.hero-title {
    font-size: 52px;
    margin: 0 0 20px;
    color: #fff;
    letter-spacing: -1.5px;
    font-weight: 700;
    line-height: 1.1;
}

.hero-sub {
    color: rgba(255, 255, 255, 0.75);
    margin-bottom: 0;
    font-size: 18px;
    line-height: 1.6;
}

.hero-right {
    flex: 1;
    min-width: 0;
}

.search-card-wrapper {
    width: 100%;
}

.search-card {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    background: var(--card-bg);
    color: #1C231F;
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 24px;
}

.travel-type {
    width: 100%;
    display: flex;
    gap: 12px;
    margin-bottom: 0;
    justify-content: flex-start;
}

.pill-type {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    border-radius: 999px;
    padding: 10px 20px;
    cursor: pointer;
    border: 2px solid #e0e0e0;
    font-weight: 600;
    transition: all .2s ease;
}

.pill-type input {
    display: none;
}

.pill-type span {
    color: #333;
    font-size: 14px;
    font-weight: 600;
}

.pill-type:hover {
    border-color: #c0c0c0;
    background: #f8f8f8;
}

.pill-type input:checked + span {
    color: var(--primary-color);
}

.pill-type:has(input:checked) {
    border-color: var(--primary-color);
    background: rgba(99, 75, 159, 0.08);
}

.inputs-row {
    width: 100%;
    margin: 0;
    display: grid;
    gap: 14px;
    align-items: start;
}

.inputs-row-1 {
    grid-template-columns: 1fr 1fr 1fr;
}

.inputs-row-2 {
    grid-template-columns: 1fr 1fr 1fr;
}

.inputs-row-3 {
    grid-template-columns: 1fr;
    justify-items: center;
}

.input-wrap {
    position: relative;
    min-height: 58px;
}

.input-wrap.empty-space {
    min-height: 0;
}

.inputs-row-3 .input-wrap {
    max-width: 300px;
    width: 100%;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 18px;
    opacity: 0.85;
    pointer-events: none;
    z-index: 2;
}

.date-wrap .input-icon {
    right: 14px;
    left: auto;
}

.swap-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: #f5f5f5;
    border: 1px solid #e0e0e0;
    padding: 8px 10px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
    color: var(--primary-color);
    z-index: 4;
    transition: all .2s ease;
    font-size: 15px;
}

.swap-btn:hover {
    transform: translateY(-50%) translateY(-2px);
    background: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    border-color: var(--primary-color);
}

.pill-input {
    width: 100%;
    padding: 16px 44px 16px 44px;
    border-radius: 14px;
    border: 2px solid #e5e5e5;
    font-size: 15px;
    height: 58px;
    background: #fff !important;
    box-shadow: none;
    transition: all .25s ease;
    color: #1a1a1a;
    font-weight: 500;
    box-sizing: border-box;
}

.pill-input.flat-input {
    padding: 16px 44px 16px 16px;
    background: #fff !important;
}

.pill-input::placeholder {
    color: transparent;
    font-weight: 400;
}

.pill-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(99, 75, 159, 0.12);
}

.floating-label {
    position: absolute;
    left: 44px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    pointer-events: none;
    transition: all .25s ease;
    font-size: 15px;
    z-index: 10;
    background: #fff;
    padding: 0 4px;
    font-weight: 500;
}

.date-wrap .floating-label {
    left: 16px;
}

.floating-label.floating-active {
    transform: translateY(-170%);
    font-size: 12px;
    color: var(--primary-color);
    font-weight: 600;
}

.floating-label.floating-focus {
    color: var(--primary-color);
}

.date-wrap {
    position: relative;
    min-height: 58px;
}

.date-wrap .pill-input {
    background: #fff !important;
    opacity: 1 !important;
}

#return_date_wrap {
    opacity: 0.5;
    transition: opacity 0.3s ease;
}

#return_date_wrap.active {
    opacity: 1 !important;
}

.search-btn-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-search {
    background: var(--primary-color);
    color: #fff;
    border-radius: 12px;
    padding: 16px 32px;
    border: none;
    font-weight: 700;
    font-size: 15px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 6px 20px rgba(99, 75, 159, 0.35);
    cursor: pointer;
    transition: all .25s ease;
    position: relative;
    height: 58px;
    width: 100%;
    justify-content: center;
}

.btn-search:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 28px rgba(99, 75, 159, 0.45);
    background: var(--primary-dark);
}

.btn-search:active {
    transform: translateY(-1px);
}

/* Bootstrap Dropdown Customization */
.airport-dropdown {
    width: 100%;
    position: absolute !important;
    top: 100%;
    left: 0;
    max-height: 220px !important;
    overflow-y: auto !important;
    overflow-x: hidden;
    border-radius: 14px;
    border: 2px solid #e5e5e5;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    padding: 8px;
    margin-top: 8px;
    background: #fff;
    z-index: 2000;
}

.airport-dropdown::-webkit-scrollbar {
    width: 6px;
}

.airport-dropdown::-webkit-scrollbar-thumb {
    background: #bcbcbc;
    border-radius: 10px;
}

.airport-dropdown .dropdown-item:hover {
    background: #f1ecff;
    color: var(--primary-color);
    transform: translateX(2px);
    transition: 0.15s ease;
}

.airport-dropdown .dropdown-item {
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 15px;
    font-weight: 500;
    color: #333;
    transition: all .16s ease;
    margin-bottom: 4px;
}

.airport-dropdown .dropdown-item:hover,
.airport-dropdown .dropdown-item:focus {
    background: #f6f5ff;
    color: var(--primary-color);
}

.airport-dropdown .dropdown-item strong {
    color: var(--primary-color);
}

.airport-dropdown .dropdown-item-text {
    padding: 12px 14px;
    font-size: 14px;
}

/* Flight Search Animation Overlay */
.flight-search-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(29, 35, 31, 0.95);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    transition: opacity 0.4s ease;
}

.flight-search-overlay.active {
    display: flex;
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.flight-animation-container {
    position: relative;
    width: 90%;
    max-width: 900px;
    min-height: 450px;
    background: #fff;
    border-radius: 20px;
    padding: 50px 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.flight-locations {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 80px;
    position: relative;
    padding: 0 20px;
}

.location {
    text-align: center;
}

.location-icon {
    width: 70px;
    height: 70px;
    background: #634b9f;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: #fff;
    font-size: 28px;
    box-shadow: 0 8px 20px rgba(99, 75, 159, 0.3);
}

.location-name {
    font-size: 26px;
    font-weight: 600;
    color: #1C231F;
}

.location-code {
    font-size: 15px;
    font-weight: 500;
    color: #484848;
}

.flight-path-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 75%;
    height: 200px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.flight-path {
    fill: none;
    stroke: #3bc3d8;
    stroke-width: 2.5;
    stroke-dasharray: 6, 10;
    stroke-linecap: round;
    animation: drawPath 1.5s ease forwards;
}

.airplane {
    position: absolute;
    top: 0;
    left: 0;
    font-size: 32px;
    filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.3));
    offset-path: path("M 20,100 Q 400,-20 680,100");
    offset-rotate: auto;
    animation: flyAlong 6s ease-in-out infinite;
    color:#000;
}

@keyframes flyAlong {
    0% { offset-distance: 0%; opacity: 0; }
    5% { opacity: 1; }
    50% { offset-distance: 50%; }
    95% { opacity: 1; }
    100% { offset-distance: 100%; opacity: 0; }
}

@keyframes drawPath {
    from { stroke-dashoffset: 1000; opacity: 0.3; }
    to { stroke-dashoffset: 0; opacity: 1; }
}

.search-message {
    text-align: center;
    margin-top: 50px;
}

.search-message h3 {
    font-size: 24px;
    color: #1C231F;
    margin-bottom: 10px;
}

.loading-dots {
    display: inline-flex;
    gap: 5px;
    margin-left: 5px;
}

.loading-dots span {
    width: 8px;
    height: 8px;
    background: #634b9f;
    border-radius: 50%;
    animation: bounce 1.4s infinite ease-in-out;
}

.loading-dots span:nth-child(1) {
    animation-delay: -0.32s;
}

.loading-dots span:nth-child(2) {
    animation-delay: -0.16s;
}

@keyframes bounce {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1); }
}

.success_msg_pop {
    animation: slideInRight 0.4s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.rel { position: relative; }
.z-2 { z-index: 2; }
.bgc-black { background-color: #1a1d1f; }

/* Passenger Wrap - FIXED Z-INDEX */
.passenger-wrap { 
    position: relative;
    z-index: 1000;
    overflow: visible;
}

/* Passenger Display (Main Input Button) */
.passenger-display {
    padding: 16px 44px 16px 44px;
    border-radius: 14px;
    border: 2px solid #e5e5e5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 58px;
    background: #fff;
    color: #1a1a1a;
    cursor: pointer;
    transition: all .25s ease;
    font-size: 15px;
    font-weight: 500;
    box-sizing: border-box;
    position: relative;
    z-index: 1;
}

.passenger-display:hover {
    border-color: #c0c0c0;
}

.passenger-display.active {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(99, 75, 159, 0.12);
}

.dropdown-arrow {
    color: var(--primary-color);
    font-size: 14px;
    transition: transform 0.3s ease;
}

.dropdown-arrow.rotate {
    transform: rotate(180deg);
}

/* Passenger Dropdown Menu - FIXED Z-INDEX */
.passenger-dropdown-menu {
    position: absolute !important;
    top: calc(100% + 6px) !important;
    left: 0 !important;
    right: 0 !important;
    width: 100%;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, opacity 0.3s ease;
    opacity: 0;
    border-radius: 16px;
    border: 2px solid #e5e5e5;
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.2);
    background: #fff;
    z-index: 10000;
    pointer-events: none;
}

.passenger-dropdown-menu.show {
    max-height: 350px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    opacity: 1;
    pointer-events: auto;
}

/* Custom Scrollbar for Passenger Dropdown */
.passenger-dropdown-menu::-webkit-scrollbar {
    width: 6px;
}

.passenger-dropdown-menu::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.passenger-dropdown-menu::-webkit-scrollbar-thumb {
    background: #bcbcbc;
    border-radius: 10px;
}

.passenger-dropdown-menu::-webkit-scrollbar-thumb:hover {
    background: #999;
}

/* Section Title */
.section-title {
    font-size: 14px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 12px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Passenger Section */
.passenger-section {
    padding: 18px 20px;
}

/* Passenger Row - FIXED ALIGNMENT */
.passenger-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    min-height: 56px;
}

.passenger-row:not(:last-child) {
    margin-bottom: 4px;
}

.passenger-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
    justify-content: center;
}

/* Passenger Labels - FIXED */
.passenger-label {
    display: block;
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 3px 0;
    line-height: 1.3;
}

.passenger-desc {
    display: block;
    font-size: 13px;
    color: #777;
    font-weight: 400;
    line-height: 1.3;
    margin: 0;
}

/* Counter Buttons - FIXED VISIBILITY & CENTERING */
.passenger-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.counter-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 2px solid #e5e5e5;
    background: #fff;
    color: var(--primary-color);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-size: 14px;
    font-weight: 700;
    line-height: 1;
}

.counter-btn i {
    display: block;
    font-size: 12px;
    line-height: 1;
}

.counter-btn:hover {
    border-color: var(--primary-color);
    background: #f6f5ff;
    transform: scale(1.05);
}

.counter-btn:active {
    transform: scale(0.95);
}

.counter-input {
    width: 45px;
    height: 32px;
    text-align: center;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    background: #f8f8f8;
    line-height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Divider */
.divider {
    height: 1px;
    background: #e5e5e5;
    margin: 0;
}

/* Class Section */
.class-section {
    padding: 18px 20px;
}

.class-section .section-title {
    margin-bottom: 12px;
}

.class-options {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}

.class-option {
    cursor: pointer;
    margin: 0;
}

.class-option input {
    display: none;
}

.class-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 14px 8px;
    border: 2px solid #e5e5e5;
    border-radius: 10px;
    background: #fff;
    transition: all 0.25s ease;
    gap: 0;
    min-height: 56px;
}

.class-card i {
    display: none;
}

.class-card span {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    text-align: center;
}

.class-option:hover .class-card {
    border-color: #c0c0c0;
    background: #f8f8f8;
    transform: translateY(-2px);
}

.class-option input:checked + .class-card {
    border-color: var(--primary-color);
    background: rgba(99, 75, 159, 0.08);
    box-shadow: 0 4px 12px rgba(99, 75, 159, 0.15);
}

.class-option input:checked + .class-card i {
    color: var(--primary-color);
}

.class-option input:checked + .class-card span {
    color: var(--primary-color);
}

/* Prevent page stretch */
.hero-compact,
.search-card-wrapper,
.search-card {
    overflow: visible !important;
}

/* Prevent right-side extra scrollbar */
.page-wrapper {
    overflow-x: hidden !important;
    overflow-y: auto !important;
}

/* Responsive Styles */
@media (max-width: 1200px) {
    .hero-left {
        flex: 0 0 300px;
        max-width: 300px;
    }

    .hero-title {
        font-size: 44px;
    }

    .inputs-row-1,
    .inputs-row-2 {
        grid-template-columns: 1fr 1fr;
    }

    .inputs-row-2 .empty-space {
        display: none;
    }
}

@media (max-width: 992px) {
    .grid-hero {
        flex-direction: column;
        gap: 30px;
    }

    .hero-left {
        flex: none;
        max-width: 100%;
        text-align: center;
    }

    .hero-title {
        font-size: 40px;
    }

    .hero-sub {
        font-size: 17px;
    }

    .hero-right {
        width: 100%;
    }

    .search-card {
        padding: 28px;
    }

    .travel-type {
        justify-content: center;
    }

    .inputs-row-3 .input-wrap {
        max-width: 100%;
    }
}

@media (max-width: 768px) {
    .search-card {
        border-radius: 16px;
        padding: 24px;
    }

    .inputs-row-1,
    .inputs-row-2 {
        grid-template-columns: 1fr;
    }

    .inputs-row-2 .empty-space {
        display: none;
    }

    .hero-title {
        font-size: 36px;
    }

    .hero-sub {
        font-size: 16px;
    }

    .flight-animation-container {
        padding: 40px 30px;
        min-height: 400px;
    }
    
    .airplane {
        font-size: 24px;
        offset-path: path("M 20,100 Q 300, -10 500,100");
    }
    
    .location-name {
        font-size: 22px;
    }
    
    .search-message h3 {
        font-size: 20px;
    }
}

@media (max-width: 576px) {
    .passenger-dropdown-menu {
        position: fixed !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        bottom: 16px !important;
        top: auto !important;
        margin-bottom: 0;
        min-width: 0;
        width: calc(100% - 36px);
        max-width: 420px;
        border-radius: 20px;
    }

    .hero-title {
        font-size: 32px;
    }

    .hero-sub {
        font-size: 15px;
    }

    .flight-animation-container {
        padding: 30px 20px;
        min-height: 350px;
    }
    
    .airplane {
        font-size: 20px;
        offset-path: path("M 20,90 Q 180, 40 260,100");
    }
    
    .location-icon {
        width: 60px;
        height: 60px;
        font-size: 24px;
    }
    
    .location-name {
        font-size: 20px;
    }
    
    .location-code {
        font-size: 14px;
    }
    
    .search-message h3 {
        font-size: 18px;
    }
    
    .search-message p {
        font-size: 14px;
    }

    .class-options {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .class-card {
        flex-direction: row;
        justify-content: flex-start;
        padding: 14px 16px;
        gap: 12px;
    }

    .class-card i {
        font-size: 20px;
    }

    .class-card span {
        font-size: 14px;
        text-align: left;
    }
}
</style>
    </body>
</html>