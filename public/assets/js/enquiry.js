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

//Sell With DCM
$(document).on("submit", "#enquiry-form", function (event) {

    var form = $(this);
    var formData = new FormData($("#enquiry-form")[0]);

    let isValid = true;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Email validation
    let email = $(".aside-email").val().trim();
    if (email === "" || !emailPattern.test(email)) {
        Toast.fire({
            icon: "warning",
            title: "Please Enter valid Email address",
        });
        isValid = false;
    } else {
        isValid = true;
    }

    if (isValid) {
        $(".errors").css({ display: "none" });
        $(".loading").css({display:"block"});
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: formData,
            dataType: "json",
            encode: true,
            processData: false,
            contentType: false,
        })
        .done(function (data) {
            if (data.success == "success") {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                  event: "formSubmitEvent",       // Name of your custom event
                });

                showSentPanel(form, data);
            } else {
                Toast.fire({
                    icon: "warning",
                    title: data.message,
                });
            }
            $(".loading").css({display:"none"});
        })
        .fail(function (e) {
            $(".loading").css({display:"none"});
            Toast.fire({
                icon: "warning",
                title: (e && e.responseJSON && e.responseJSON.errors ? e.responseJSON.errors[Object.keys(e.responseJSON.errors)[0]][0] : 'Something went wrong! Try again later.'),
            });
        });
    }
    event.preventDefault();
});


$(document).on("submit", "#enquiry-form-exit", function (event) {

    var form = $(this);
    var formData = new FormData($("#enquiry-form-exit")[0]);

    let isValid = true;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Email validation
    let email = $(".exit-email").val().trim();
    if (email === "" || !emailPattern.test(email)) {
        Toast.fire({
            icon: "warning",
            title: "Please Enter valid Email address",
        });
        isValid = false;
    } else {
        isValid = true;
    }

    if (isValid) {
        $(".errors").css({ display: "none" });
        $(".exit-loading").css({display:"block"});
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: formData,
            dataType: "json",
            encode: true,
            processData: false,
            contentType: false,
        })
        .done(function (data) {
            if (data.success == "success") {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                  event: "formSubmitEvent",       // Name of your custom event
                });

                showSentPanel(form, data);
            } else {
                Toast.fire({
                    icon: "warning",
                    title: data.message,
                });
            }
            $(".exit-loading").css({display:"none"});
        })
        .fail(function (e) {
            $(".exit-loading").css({display:"none"});
            Toast.fire({
                icon: "warning",
                title: (e && e.responseJSON && e.responseJSON.errors ? e.responseJSON.errors[Object.keys(e.responseJSON.errors)[0]][0] : 'Something went wrong! Try again later.'),
            });
        });
    }
    event.preventDefault();
});


$(document).on("submit", "#enquiry-help-form", function (event) {

    var form = $(this);
    var formData = new FormData($("#enquiry-help-form")[0]);

    let isValid = true;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Email validation
    let email = $(".help-email").val().trim();
    if (email === "" || !emailPattern.test(email)) {
        Toast.fire({
            icon: "warning",
            title: "Please Enter valid Email address",
        });
        isValid = false;
    } else {
        isValid = true;
    }

    if (isValid) {
        $(".errors").css({ display: "none" });
        $(".help-loading").css({opacity:"1"});
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: formData,
            dataType: "json",
            encode: true,
            processData: false,
            contentType: false,
        })
        .done(function (data) {
            if (data.success == "success") {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                  event: "formSubmitEvent",       // Name of your custom event
                });

                showSentPanel(form, data);
            } else {
                Toast.fire({
                    icon: "warning",
                    title: data.message,
                });
            }
            $(".help-loading").css({opacity:"0"});
        })
        .fail(function (e) {
            $(".help-loading").css({opacity:"0"});
            Toast.fire({
                icon: "warning",
                title: (e && e.responseJSON && e.responseJSON.errors ? e.responseJSON.errors[Object.keys(e.responseJSON.errors)[0]][0] : 'Something went wrong! Try again later.'),
            });
        });
    }
    event.preventDefault();
});



$(document).on("submit", "#seo-help-form", function (event) {

    var form = $(this);
    var formData = new FormData($("#seo-help-form")[0]);

    let isValid = true;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Email validation
    let email = $(".help-email2").val().trim();
    if (email === "" || !emailPattern.test(email)) {
        Toast.fire({
            icon: "warning",
            title: "Please Enter valid Email address",
        });
        isValid = false;
    } else {
        isValid = true;
    }

    if (isValid) {
        $(".errors2").css({ display: "none" });
        $(".seo-loading").css({opacity:"1"});
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: formData,
            dataType: "json",
            encode: true,
            processData: false,
            contentType: false,
        })
        .done(function (data) {
            if (data.success == "success") {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                  event: "formSubmitEvent",       // Name of your custom event
                });

                showSentPanel(form, data);
            } else {
                Toast.fire({
                    icon: "warning",
                    title: data.message,
                });
            }
            $(".seo-loading").css({opacity:"0"});
        })
        .fail(function (e) {
            $(".seo-loading").css({opacity:"0"});
            Toast.fire({
                icon: "warning",
                title: (e && e.responseJSON && e.responseJSON.errors ? e.responseJSON.errors[Object.keys(e.responseJSON.errors)[0]][0] : 'Something went wrong! Try again later.'),
            });
        });
    }
    event.preventDefault();
});



$(document).on("submit", "#seo-ads-form", function (event) {

    var form = $(this);
    var formData = new FormData($("#seo-ads-form")[0]);

    let isValid = true;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Email validation
    let email = $(".seo-ads-email").val().trim();
    if (email === "" || !emailPattern.test(email)) {
        Toast.fire({
            icon: "warning",
            title: "Please Enter valid Email address",
        });
        isValid = false;
    } else {
        isValid = true;
    }

    if (isValid) {
        $(".errors2").css({ display: "none" });
        $(".seo-loading").css({opacity:"1"});
        $.ajax({
            type: "POST",
            url: form.attr("action"),
            data: formData,
            dataType: "json",
            encode: true,
            processData: false,
            contentType: false,
        })
        .done(function (data) {
            if (data.success == "success") {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                  event: "formSubmitEvent",       // Name of your custom event
                });

                showSentPanel(form, data);
            } else {
                Toast.fire({
                    icon: "warning",
                    title: data.message,
                });
            }
            $(".seo-loading").css({opacity:"0"});
        })
        .fail(function (e) {
            $(".seo-loading").css({opacity:"0"});
            Toast.fire({
                icon: "warning",
                title: (e && e.responseJSON && e.responseJSON.errors ? e.responseJSON.errors[Object.keys(e.responseJSON.errors)[0]][0] : 'Something went wrong! Try again later.'),
            });
        });
    }
    event.preventDefault();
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