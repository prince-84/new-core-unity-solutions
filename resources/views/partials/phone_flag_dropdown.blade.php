{{-- Global Country Flag Dropdown for all phone/contact inputs --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/css/intlTelInput.min.css">
<style>
    .iti {
        width: 100%;
        display: block;
    }
    .iti input[type="tel"],
    .iti input[name="phone"] {
        width: 100% !important;
    }
    .iti__selected-country {
        border-top-left-radius: inherit;
        border-bottom-left-radius: inherit;
    }
    .iti__selected-dial-code {
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        color: #111827 !important;
    }
    .iti.iti--dark-input .iti__selected-country,
    .iti.iti--dark-input .iti__selected-dial-code {
        color: #ffffff !important;
    }
    .iti.iti--dark-input .iti__arrow {
        border-top-color: rgba(255, 255, 255, 0.8) !important;
    }
    .iti.iti--dark-input .iti__arrow--up {
        border-bottom-color: rgba(255, 255, 255, 0.8) !important;
    }
    .iti--container {
        z-index: 999999 !important;
    }
    .iti__dropdown-content {
        background-color: #ffffff !important;
        color: #111827 !important;
        z-index: 999999 !important;
        max-width: min(320px, 88vw) !important;
        border-radius: 12px !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.18) !important;
        overflow: hidden;
    }
    .iti__search-input {
        width: 100% !important;
        color: #111827 !important;
        background-color: #f9fafb !important;
        padding: 10px 12px !important;
        font-size: 0.875rem !important;
        border: none !important;
        border-bottom: 1px solid #e5e7eb !important;
        outline: none !important;
    }
    .iti__country-list {
        max-height: 220px;
        overflow-y: auto;
    }
    .iti__country-name {
        color: #111827 !important;
    }
    .iti__dial-code {
        color: #6b7280 !important;
    }
    .iti__country.iti__highlight {
        background-color: #f3f4f6 !important;
    }
    .iti-phone-error {
        margin-top: 6px;
        font-size: 0.75rem;
        line-height: 1.25;
        color: #ef4444;
        font-weight: 500;
        display: none;
    }
    .iti-phone-error.is-visible {
        display: block;
    }
    .iti-input-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.35) !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/intlTelInput.min.js"></script>
<script>
(function () {
    const PHONE_SELECTOR = 'input[type="tel"], input[name="phone"]';
    const instances = new WeakMap();
    const errorNodes = new WeakMap();
    let geoPromise = null;

    function detectCountryFromTimezone() {
        try {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
            const tzMap = {
                'Asia/Karachi': 'pk',
                'Asia/Dubai': 'ae',
                'Asia/Riyadh': 'sa',
                'Asia/Qatar': 'qa',
                'Asia/Kuwait': 'kw',
                'Asia/Bahrain': 'bh',
                'Asia/Muscat': 'om',
                'Europe/London': 'gb',
                'America/New_York': 'us',
                'America/Chicago': 'us',
                'America/Denver': 'us',
                'America/Los_Angeles': 'us',
                'America/Toronto': 'ca',
                'Asia/Kolkata': 'in',
                'Asia/Calcutta': 'in',
                'Australia/Sydney': 'au',
                'Europe/Berlin': 'de',
                'Europe/Paris': 'fr',
                'Asia/Singapore': 'sg',
                'Asia/Tokyo': 'jp',
            };
            if (tzMap[tz]) return tzMap[tz];
        } catch (e) {}
        return null;
    }

    function getUserCountry() {
        const tzCountry = detectCountryFromTimezone();

        try {
            const cached = sessionStorage.getItem('iti_geo_country_v2');
            if (cached && /^[a-z]{2}$/i.test(cached)) {
                return Promise.resolve(cached.toLowerCase());
            }
        } catch (e) {}

        if (geoPromise) return geoPromise;

        geoPromise = fetch('https://ipwho.is/', { cache: 'no-store' })
            .then(function (res) { return res.ok ? res.json() : Promise.reject(); })
            .then(function (data) {
                if (data && data.success !== false && data.country_code) {
                    return data.country_code.toLowerCase();
                }
                return Promise.reject();
            })
            .catch(function () {
                return fetch('https://api.country.is/', { cache: 'no-store' })
                    .then(function (res) { return res.ok ? res.json() : Promise.reject(); })
                    .then(function (data) {
                        if (data && data.country) {
                            return data.country.toLowerCase();
                        }
                        return tzCountry || 'pk';
                    })
                    .catch(function () {
                        return tzCountry || 'pk';
                    });
            })
            .then(function (code) {
                try {
                    sessionStorage.setItem('iti_geo_country_v2', code);
                } catch (e) {}
                return code;
            });

        return geoPromise;
    }

    function getOrCreateErrorNode(input) {
        if (errorNodes.has(input)) return errorNodes.get(input);
        const wrapper = input.closest('.iti');
        if (!wrapper) return null;

        const err = document.createElement('div');
        err.className = 'iti-phone-error';
        err.setAttribute('role', 'alert');
        wrapper.insertAdjacentElement('afterend', err);
        errorNodes.set(input, err);
        return err;
    }

    function clearError(input) {
        input.setCustomValidity('');
        input.classList.remove('iti-input-invalid');
        const err = getOrCreateErrorNode(input);
        if (err) {
            err.textContent = '';
            err.classList.remove('is-visible');
        }
    }

    function showError(input, message) {
        input.setCustomValidity(message);
        input.classList.add('iti-input-invalid');
        const err = getOrCreateErrorNode(input);
        if (err) {
            err.textContent = message;
            err.classList.add('is-visible');
        }
    }

    function validatePhoneInput(input) {
        const iti = instances.get(input);
        if (!iti) return true;

        const digits = (input.value || '').replace(/\D/g, '');
        if (!digits) {
            if (input.required) {
                const msg = 'Please enter a valid phone number.';
                showError(input, msg);
                return false;
            }
            clearError(input);
            return true;
        }

        // Prefer intl-tel-input's libphonenumber validation when utils is loaded
        const isValid = typeof iti.isValidNumber === 'function' ? iti.isValidNumber() : null;
        if (isValid === true) {
            clearError(input);
            return true;
        }

        if (isValid === false) {
            const countryData = iti.getSelectedCountryData();
            const countryLabel = countryData && countryData.name
                ? countryData.name + (countryData.dialCode ? ' (+' + countryData.dialCode + ')' : '')
                : 'the selected country';
            showError(input, 'Please enter a valid phone number for ' + countryLabel + '.');
            return false;
        }

        // Fallback if utils script hasn't finished loading yet
        if (digits.length < 7 || digits.length > 15) {
            showError(input, 'Please enter a valid phone number (7-15 digits).');
            return false;
        }

        clearError(input);
        return true;
    }

    function initPhoneInput(input) {
        if (!input || instances.has(input) || typeof window.intlTelInput !== 'function') {
            return;
        }

        // Ensure numeric keyboard on mobile & prevent non-numeric input
        if (input.getAttribute('type') === 'text') {
            input.setAttribute('inputmode', 'numeric');
        } else {
            input.setAttribute('inputmode', 'tel');
        }

        const tzDefault = detectCountryFromTimezone();
        let userChangedCountry = false;

        const iti = window.intlTelInput(input, {
            initialCountry: tzDefault || 'auto',
            geoIpLookup: function (success) {
                getUserCountry().then(function (code) {
                    success(code || tzDefault || 'pk');
                });
            },
            separateDialCode: true,
            autoPlaceholder: 'aggressive',
            strictMode: true,
            nationalMode: true,
            dropdownContainer: document.body,
            useFullscreenPopup: false,
            loadUtilsOnInit: 'https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js',
        });

        instances.set(input, iti);

        // Sync detected GeoIP country if initialCountry started from timezone/auto and user hasn't manually changed
        getUserCountry().then(function (code) {
            if (!userChangedCountry && code) {
                const current = iti.getSelectedCountryData();
                if (!current || current.iso2 !== code) {
                    iti.setCountry(code);
                }
            }
        });

        // Apply dark input class when input has dark background / white text
        const wrapper = input.closest('.iti');
        if (wrapper) {
            const isDark = input.classList.contains('text-white') ||
                input.className.includes('bg-[#242427]') ||
                input.className.includes('bg-black');
            if (isDark) {
                wrapper.classList.add('iti--dark-input');
            }
        }

        // Strictly allow only numbers (0-9) to be typed or pasted
        input.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) return;
            const allowedKeys = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                'Home', 'End'
            ];
            if (allowedKeys.includes(e.key)) return;
            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function () {
            if (/[^\d\s\-()+]/.test(this.value)) {
                this.value = this.value.replace(/\D/g, '');
            }
            const digitsOnly = this.value.replace(/\D/g, '');
            if (digitsOnly.length === 0 || (typeof iti.isValidNumber === 'function' && iti.isValidNumber())) {
                clearError(input);
            }
        });

        input.addEventListener('paste', function (e) {
            const pasted = (e.clipboardData || window.clipboardData)?.getData('text') || '';
            if (/\D/.test(pasted)) {
                e.preventDefault();
                const digitsOnly = pasted.replace(/\D/g, '');
                if (digitsOnly) {
                    document.execCommand('insertText', false, digitsOnly);
                }
            }
        });

        input.addEventListener('blur', function () {
            if ((this.value || '').trim().length > 0) {
                validatePhoneInput(input);
            }
        });

        input.addEventListener('countrychange', function () {
            userChangedCountry = true;
            if ((this.value || '').trim().length > 0) {
                validatePhoneInput(input);
            } else {
                clearError(input);
            }
        });
    }

    function initAllPhoneInputs(root) {
        const scope = root && root.querySelectorAll ? root : document;
        scope.querySelectorAll(PHONE_SELECTOR).forEach(initPhoneInput);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initAllPhoneInputs(document);
        });
    } else {
        initAllPhoneInputs(document);
    }

    // Capture-phase submit listener: validate according to selected country & prepend dial code
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || !form.querySelectorAll) return;

        const phoneInputs = form.querySelectorAll(PHONE_SELECTOR);
        for (const input of phoneInputs) {
            const iti = instances.get(input);
            if (!iti) continue;

            if (!validatePhoneInput(input)) {
                e.preventDefault();
                e.stopImmediatePropagation();
                input.focus();
                return;
            }

            const digits = (input.value || '').replace(/\D/g, '');
            if (digits) {
                const fullNumber = typeof iti.getNumber === 'function' ? iti.getNumber() : '';
                if (fullNumber && fullNumber.startsWith('+')) {
                    input.value = fullNumber;
                } else {
                    const countryData = iti.getSelectedCountryData();
                    if (countryData && countryData.dialCode) {
                        input.value = '+' + countryData.dialCode + digits;
                    }
                }
            }
        }
    }, true);

    // Watch for any dynamically added forms
    if (typeof MutationObserver !== 'undefined' && document.body) {
        const observer = new MutationObserver(function (mutations) {
            for (const m of mutations) {
                for (const node of m.addedNodes) {
                    if (node.nodeType === 1) {
                        if (node.matches && node.matches(PHONE_SELECTOR)) {
                            initPhoneInput(node);
                        } else if (node.querySelectorAll) {
                            initAllPhoneInputs(node);
                        }
                    }
                }
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
