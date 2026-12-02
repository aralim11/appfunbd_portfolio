(function($) { 
"use strict";

var assets = window.portfolioAssets || {};

/* Load a script once; runs callback after it has executed. */
var scriptState = {}; // src -> { done: bool, callbacks: [] }
function loadScript(src, callback) {
  if (!src) { return; }
  var state = scriptState[src];
  if (state) {
    if (callback) { state.done ? callback() : state.callbacks.push(callback); }
    return;
  }
  state = scriptState[src] = { done: false, callbacks: callback ? [callback] : [] };
  var s = document.createElement('script');
  s.src = src;
  s.async = true;
  s.onload = function () {
    state.done = true;
    state.callbacks.forEach(function (cb) { cb(); });
    state.callbacks = [];
  };
  document.body.appendChild(s);
}

/* Run callback when element comes near the viewport (never, if it stays hidden). */
function whenNearViewport(el, margin, callback) {
  if (!el) { return; }
  if (!('IntersectionObserver' in window)) {
    $(window).on('load', callback);
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        io.disconnect();
        callback();
      }
    });
  }, { rootMargin: margin });
  io.observe(el);
}


/*=================================================================
    Desktop-only effects: Magic Mouse + tilt
    Only for real mouse devices, and only after the page has loaded,
    so they never compete with first paint or touch input on mobile.
==================================================================*/
var hasFineMouse = window.matchMedia &&
  window.matchMedia('(hover: hover) and (pointer: fine)').matches;

if (hasFineMouse) {
  $(window).on('load', function () {
    loadScript(assets.magicMouseJs, function () {
      if (typeof magicMouse === 'function') {
        magicMouse({
          "cursorOuter": "circle-basic",
          "hoverEffect": "circle-move",
          "hoverItemMove": true,
          "defaultCursor": true,
          "outerWidth": 30,
          "outerHeight": 30
        });
      }
    });
    // vanilla-tilt initialises every [data-tilt] element on its own once loaded
    loadScript(assets.tiltJs);
  });
}



/*================================================================= 
    Isotope initialization 
==================================================================*/
var $grid = $('.grid').isotope({
  // options
});
// layout Isotope after each image loads
$grid.imagesLoaded().progress( function() {
  $grid.isotope('layout');
}); 

// filter items on button click
$('.filter-button-group').on( 'click', 'button', function() {
  var filterValue = $(this).attr('data-filter');
  $grid.isotope({ filter: filterValue });
});

/* checking active filter */
// change is-checked class on buttons
var buttonGroups = document.querySelectorAll('.button-group');
for ( var i=0, len = buttonGroups.length; i < len; i++ ) {
var buttonGroup = buttonGroups[i];
radioButtonGroup( buttonGroup );
}

function radioButtonGroup( buttonGroup ) {
buttonGroup.addEventListener( 'click', function( event ) {
// only work with buttons
if ( !matchesSelector( event.target, 'button' ) ) {
  return;
}
buttonGroup.querySelector('.active').classList.remove('active');
event.target.classList.add('active');
});
}


/*================================================================= 
    Map
==================================================================*/
// Leaflet (JS + CSS) is fetched only when the map is about to be seen.
// While its column is display:none it never intersects, so nothing loads.
function initMap() {
  var map = L.map('mapwrapper', { scrollWheelZoom: false }).setView([23.8103, 90.4125], 12); // Dhaka, Bangladesh

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

  var greenIcon = L.icon({
      iconUrl: assets.mapMarker || "/frontEnd/portfolio/image/map-marker.webp",
      iconSize:     [36, 48], // size of the icon
      iconAnchor:   [18, 48], // tip of the pin sits on the location
  });

  L.marker([23.8103, 90.4125], {icon: greenIcon, alt: 'AppFunBD — Dhaka, Bangladesh'}).addTo(map);
}

whenNearViewport(document.getElementById('mapwrapper'), '300px', function () {
  if (assets.leafletCss) {
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = assets.leafletCss;
    document.head.appendChild(link);
  }
  loadScript(assets.leafletJs, initMap);
});


/*=================================================================
    reCAPTCHA: load when the contact form is near, or on first focus
==================================================================*/
window.loadRecaptcha = function () {
  loadScript(assets.recaptchaJs);
};

var contactForm = document.getElementById('fungi-contact');
whenNearViewport(contactForm, '600px', window.loadRecaptcha);
if (contactForm) {
  contactForm.addEventListener('focusin', window.loadRecaptcha);
}



/*================================================================= 
    Navbar fixed top
==================================================================*/
$(document).ready(function () {

    var menu = $('.site-header nav');
    var origOffsetY = $('.hero-area').height();

    function scroll() {
        if ($(window).scrollTop() >= origOffsetY) {
            $('.site-header nav').addClass('fixed-top');
            
        } else {
            $('.site-header nav').removeClass('fixed-top');
           
        }
    }

    document.onscroll = scroll;

});


/*================================================================= 
    Contact form 
==================================================================*/
$(function() {
    // Here is the form
    var form = $('#fungi-contact');

    // Getting the messages div
    var formMessages = $('.form-message p');


    // Setting up an event listener for the contact form
  $(form).submit(function(event) {
      // Stopping the browser to submit the form
      event.preventDefault();
      
      // Serializing the form data
    var formData = $(form).serialize();

    // Submitting the form using AJAX
    $.ajax({
        type: 'POST',
        url: $(form).attr('action'),
        data: formData
    }).done(function(response) {
      
        // Making the formMessages div to have the 'success' class
        $(formMessages).removeClass('error');
        $(formMessages).addClass('success');

        // Setting the message text
        $(formMessages).text(response);

        // Clearing the form after successful submission 
        $('#inputName').val('');
        $('#inputEmail').val('');
        $('#inputPhone').val('');
        $('#inputMessage').val('');
    }).fail(function(data) {
      
        // Making the formMessages div to have the 'error' class
        $(formMessages).removeClass('success');
        $(formMessages).addClass('error');

        // Setting the message text
        if (data.responseText !== '') {
            $(formMessages).text(data.responseText);
        } else {
            $(formMessages).text('Oops! An error occured and your message could not be sent.');
        }
    });

  });

});

/*================================================================= 
    Animate on scroll initialization
==================================================================*/
AOS.init({
  once: true,
});

})(jQuery);

