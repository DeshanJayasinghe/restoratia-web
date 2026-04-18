/******/ (() => { // webpackBootstrap
/*!**********************************************************************!*\
  !*** ./platform/plugins/restaurant/resources/js/booking-calendar.js ***!
  \**********************************************************************/
document.addEventListener('DOMContentLoaded', function () {
  var calendarEl = document.getElementById('booking-calendar');
  if (!calendarEl) {
    return;
  }
  var config = window.bookingCalendarConfig || {};
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    locale: config.locale || 'en',
    height: 650,
    contentHeight: 600,
    aspectRatio: 1.8,
    navLinks: true,
    editable: false,
    dayMaxEvents: true,
    selectable: true,
    selectMirror: true,
    events: function events(info, successCallback, failureCallback) {
      fetch(config.eventsUrl + '?start=' + info.startStr + '&end=' + info.endStr).then(function (response) {
        return response.json();
      }).then(function (data) {
        return successCallback(data);
      })["catch"](function (error) {
        console.error('Error fetching events:', error);
        failureCallback(error);
      });
    },
    dateClick: function dateClick(info) {
      // Open create reservation modal with the selected date
      var modal = document.getElementById('create-reservation-modal');
      if (modal) {
        var dateInput = modal.querySelector('#reservation_date');
        if (dateInput) {
          dateInput.value = info.dateStr;
        }
        var bsModal = new bootstrap.Modal(modal);
        bsModal.show();
      }
    },
    eventClick: function eventClick(info) {
      var modal = new bootstrap.Modal(document.getElementById('booking-detail-modal'));
      var contentEl = document.getElementById('booking-detail-content');
      var editBtn = document.getElementById('edit-booking-btn');

      // Show loading
      contentEl.innerHTML = "\n                <div class=\"text-center\">\n                    <div class=\"spinner-border\" role=\"status\">\n                        <span class=\"visually-hidden\">Loading...</span>\n                    </div>\n                </div>\n            ";

      // Fetch booking details
      var detailUrl = config.detailUrl.replace('__ID__', info.event.id);
      fetch(detailUrl).then(function (response) {
        return response.json();
      }).then(function (data) {
        contentEl.innerHTML = data.html;
        editBtn.href = data.editUrl;
      })["catch"](function (error) {
        console.error('Error fetching booking details:', error);
        contentEl.innerHTML = '<div class="alert alert-danger">Error loading booking details</div>';
      });
      modal.show();
    },
    eventDidMount: function eventDidMount(info) {
      // Add tooltip with basic info
      var props = info.event.extendedProps;
      if (props) {
        var tooltipContent = "\n                    <strong>".concat(props.name, "</strong><br>\n                    ").concat(props.guests, " guests<br>\n                    Status: ").concat(props.status, "\n                ");
        info.el.setAttribute('data-bs-toggle', 'tooltip');
        info.el.setAttribute('data-bs-html', 'true');
        info.el.setAttribute('data-bs-placement', 'top');
        info.el.setAttribute('title', tooltipContent);
        new bootstrap.Tooltip(info.el);
      }
    }
  });
  calendar.render();

  // Refresh calendar every 5 minutes
  setInterval(function () {
    calendar.refetchEvents();
  }, 300000);

  // Handle reservation form submission
  var reservationForm = document.getElementById('create-reservation-form');
  if (reservationForm) {
    reservationForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var formData = new FormData(reservationForm);
      // Find the submit button in the modal footer
      var submitBtn = document.querySelector('#create-reservation-modal button[form="create-reservation-form"]');
      if (!submitBtn) {
        console.error('Submit button not found');
        return;
      }
      var originalText = submitBtn.innerHTML;

      // Show loading state
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
      fetch(config.createReservationUrl, {
        method: 'POST',
        body: formData,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        }
      }).then(function (response) {
        return response.json();
      }).then(function (data) {
        if (data.error) {
          // Show error message
          Botble.showError(data.message || 'An error occurred');
        } else {
          // Success
          Botble.showSuccess(data.message || 'Reservation created successfully');

          // Close modal
          var modal = bootstrap.Modal.getInstance(document.getElementById('create-reservation-modal'));
          if (modal) {
            modal.hide();
          }

          // Reset form
          reservationForm.reset();

          // Refresh calendar events
          calendar.refetchEvents();
        }
      })["catch"](function (error) {
        console.error('Error creating reservation:', error);
        Botble.showError('An error occurred while creating the reservation');
      })["finally"](function () {
        // Restore button state
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
      });
    });
  }
});
/******/ })()
;