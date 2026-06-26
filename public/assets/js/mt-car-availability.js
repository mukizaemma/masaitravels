/**
 * Live car availability check for booking form.
 */
(function () {
    function debounce(fn, ms) {
        let timer;
        return function () {
            const args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () { fn.apply(null, args); }, ms);
        };
    }

    function getForm() {
        return document.getElementById('carBookingForm');
    }

    function getCarId(form) {
        const input = form && form.querySelector('input[name="car_id"]');
        return input ? input.value : null;
    }

    function getScheduleFields(form) {
        return {
            pickup_date: form.querySelector('#pickup_date')?.value,
            pickup_time: form.querySelector('#pickup_time')?.value,
            dropoff_date: form.querySelector('#dropoff_date')?.value,
            dropoff_time: form.querySelector('#dropoff_time')?.value,
        };
    }

    function setAlert(form, type, message) {
        let el = form.querySelector('.mt-availability-alert');
        if (!el) {
            el = document.createElement('div');
            el.className = 'mt-availability-alert mt-3';
            const summary = form.querySelector('#rental_period_summary');
            if (summary && summary.parentNode) {
                summary.parentNode.insertBefore(el, summary.nextSibling);
            } else {
                const step2 = form.querySelector('[data-step="2"]');
                if (step2) {
                    step2.appendChild(el);
                }
            }
        }
        el.className = 'mt-availability-alert mt-3 mt-availability-alert--' + type;
        el.textContent = message || '';
        el.hidden = !message;
    }

    function setSubmitDisabled(form, disabled) {
        const btn = form.querySelector('.kdr-car-booking__submit');
        if (btn) {
            btn.disabled = disabled;
        }
    }

    async function checkAvailability(form) {
        const carId = getCarId(form);
        const fields = getScheduleFields(form);
        if (!carId || !fields.pickup_date || !fields.dropoff_date) {
            setAlert(form, 'ok', '');
            setSubmitDisabled(form, false);
            return;
        }

        const params = new URLSearchParams(fields);
        try {
            const res = await fetch('/cars/' + carId + '/availability?' + params.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            const summary = form.querySelector('#rental_period_summary');
            if (summary && data.period_summary) {
                summary.textContent = data.period_summary;
            }
            if (data.available) {
                setAlert(form, 'ok', data.total_units > 1
                    ? data.total_units + ' vehicles available — your dates look good.'
                    : 'Vehicle available for your selected dates.');
                setSubmitDisabled(form, false);
            } else {
                setAlert(form, 'warn', data.message || 'Fully booked for selected dates.');
                setSubmitDisabled(form, true);
            }
        } catch (e) {
            setAlert(form, 'ok', '');
            setSubmitDisabled(form, false);
        }
    }

    const debouncedCheck = debounce(function (form) {
        checkAvailability(form);
    }, 400);

    function init() {
        const form = getForm();
        if (!form) {
            return;
        }
        ['pickup_date', 'pickup_time', 'dropoff_date', 'dropoff_time'].forEach(function (id) {
            const el = form.querySelector('#' + id);
            if (el) {
                el.addEventListener('change', function () { debouncedCheck(form); });
                el.addEventListener('input', function () { debouncedCheck(form); });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
