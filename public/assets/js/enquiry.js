var host = $("meta[name='home_url']").attr("content");
var Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 5000
});

/* Success response for every form handled here: the form is replaced, in place, by a thank-you panel (no reload).
   "Send another enquiry" brings the form back. Styles: .hv2-sent* in home-v2.css (.hv2-sent--light on the white popups). */
function showSentPanel(form, data) {
    var f = form instanceof jQuery ? form[0] : form;
    var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
    var nameEl = f.elements && f.elements.name, first = nameEl && nameEl.value ? nameEl.value.trim().split(/\s+/)[0] : '';
    var msg = (data && data.message) || 'We have received your enquiry and our team will contact you shortly.';
    var panel = document.createElement('div');
    panel.className = 'hv2-sent hv2-sent--light'; panel.tabIndex = -1; panel.setAttribute('aria-live', 'polite');
    panel.innerHTML =
        '<span class="hv2-sent-ico" aria-hidden="true">&#10003;</span>' +
        '<div class="hv2-sent-title">Thank you' + (first ? ', ' + esc(first) : '') + '!</div>' +
        '<p class="hv2-sent-msg">' + esc(msg) + '</p>' +
        '<p class="hv2-sent-note">Our team replies within 60 minutes. Please check your inbox (and spam folder).</p>' +
        '<button type="button" class="hv2-sent-again">Send another enquiry</button>';
    f.reset();
    f.style.display = 'none';
    f.parentNode.insertBefore(panel, f.nextSibling);
    panel.querySelector('.hv2-sent-again').addEventListener('click', function () {
        panel.remove(); f.style.display = '';
    });
    panel.focus({ preventScroll: true });
}

/* The popup (and legacy aside) enquiry forms. One handler: the phone number is read at submit time (autofill and paste fire no keyup),
   the button is locked while sending, and errors show inside the form. */
function enquiryPhone(form) {
    var input = form.querySelector('input[type="tel"]'), hidden = form.querySelector('input[type="hidden"][name="phone"]');
    if (!input || !hidden) return;
    var iti = window.intlTelInput && window.intlTelInput.getInstance ? window.intlTelInput.getInstance(input) : null;
    hidden.value = (iti && iti.getNumber()) || (input.value || '').trim();
}

function enquiryError(form, msg) {
    var line = form.querySelector('.pop-err'), btn = form.querySelector('[type="submit"], button:not([type])');
    if (!line) {
        line = document.createElement('p');
        line.className = 'pop-err';
        line.setAttribute('role', 'alert');
        if (btn) btn.parentNode.insertBefore(line, btn); else form.appendChild(line);
    }
    line.textContent = msg || '';
    line.hidden = !msg;
}

$(document).on("submit", "#enquiry-form, #enquiry-help-form, #seo-help-form, #seo-ads-form", function (event) {
    event.preventDefault();
    var el = this, form = $(this);
    var btn = el.querySelector('[type="submit"], button:not([type])');
    if (btn && btn.disabled) return;
    enquiryError(el, '');

    var email = ((el.elements.email && el.elements.email.value) || '').trim();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { enquiryError(el, 'Please enter a valid email address.'); return; }
    enquiryPhone(el);

    var loader = form.find('.help-loading, .help-loading2'), block = form.find('.loading');
    var busy = function (on) {
        if (btn) btn.disabled = on;
        loader.css({ opacity: on ? "1" : "0" });
        block.css({ display: on ? "block" : "none" });
    };
    busy(true);
    $.ajax({
        type: "POST",
        url: form.attr("action"),
        data: new FormData(el),
        dataType: "json",
        encode: true,
        processData: false,
        contentType: false,
    })
    .done(function (data) {
        if (data.success == "success") {
            var type = el.id.indexOf('seo') === 0 ? 'seo_audit' : (el.id === 'enquiry-help-form' ? 'book_now' : 'enquiry');
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ event: "formSubmitEvent" });
            window.dataLayer.push({ event: "generate_lead", form_type: type, service: (el.elements.service && el.elements.service.value) || '' });
            showSentPanel(el, data);
        } else {
            enquiryError(el, data.message);
        }
        busy(false);
    })
    .fail(function (e) {
        busy(false);
        var errors = e && e.responseJSON && e.responseJSON.errors;
        enquiryError(el, errors ? errors[Object.keys(errors)[0]][0] : 'Something went wrong! Try again later.');
    });
});


//Newsletter Popup
/*document.addEventListener("DOMContentLoaded", function () {
    const popupKey = "popup_shown_time"; 

    function showPopup() {
        $('#newsletter-modal').addClass('show');
        $('#newsletter-modal').css({display: 'block'});
        
        localStorage.setItem(popupKey, new Date().getTime()); // Store timestamp
    }

    function hasSeenPopupToday() {
        const lastShown = localStorage.getItem(popupKey);
        if (!lastShown) return false; // If not shown before, return false
        const now = new Date().getTime();
        return now - lastShown < 24 * 60 * 60 * 1000; // Check if 24 hours have passed
    }

    if (!hasSeenPopupToday()) {
        setTimeout(showPopup, 10000); // Show popup after 20 seconds
    }

});*/