/* ==========================================================================
   ONLINE STUDENT APPLICATION AND REGISTRATION SYSTEM
   Client-Side Validation & UI Interactions (Vanilla JS + jQuery)
   ========================================================================== */

$(document).ready(function () {
  /* ------------------------------------------------------------------------
     0. SHARED INTERACTIONS (SMOOTH SCROLL, FAQ ACCORDION, ENQUIRY FORM)
     ------------------------------------------------------------------------ */

  // Smooth scrolling for in-page anchor links across all pages.
  $('a[href^="#"]').on('click', function (e) {
    var targetId = $(this).attr('href');
    if (targetId && targetId.length > 1 && $(targetId).length) {
      e.preventDefault();
      var offsetTop = targetId === '#top' ? 0 : $(targetId).offset().top - 84;
      $('html, body').animate({ scrollTop: offsetTop }, 380);
    }
  });

  // Interactive FAQ Accordion (used on index.php).
  $('.faq-question').on('click', function () {
    var $button = $(this);
    var $item = $button.closest('.faq-item');
    var $answer = $item.find('.faq-answer');
    var isOpen = $item.hasClass('is-open');

    // Close all other open FAQ items for a clean accordion feel.
    $('.faq-item.is-open').not($item).each(function () {
      $(this).removeClass('is-open');
      $(this).find('.faq-question').attr('aria-expanded', 'false');
      $(this).find('.faq-toggle').text('+');
      $(this).find('.faq-answer').stop(true, true).slideUp(240);
    });

    if (isOpen) {
      $item.removeClass('is-open');
      $button.attr('aria-expanded', 'false');
      $button.find('.faq-toggle').text('+');
      $answer.stop(true, true).slideUp(240);
    } else {
      $item.addClass('is-open');
      $button.attr('aria-expanded', 'true');
      $button.find('.faq-toggle').text('−');
      $answer.stop(true, true).slideDown(240);
    }
  });

  // Contact Enquiry Form — Front-End Validation Only (no backend submission).
  var $enquiryForm = $('#enquiryForm');
  if ($enquiryForm.length) {
    function setEnquiryError(id, message) {
      var $group = $('[data-enquiry-group="' + id + '"]');
      $group.removeClass('is-valid').addClass('is-invalid');
      $('#' + id + '_error').text(message).addClass('is-visible');
      return false;
    }

    function clearEnquiryError(id) {
      var $group = $('[data-enquiry-group="' + id + '"]');
      $group.removeClass('is-invalid').addClass('is-valid');
      $('#' + id + '_error').text('').removeClass('is-visible');
      return true;
    }

    function validateEnquiryName() {
      var val = $.trim($('#enquiry_name').val());
      if (!val) {
        return setEnquiryError('enquiry_name', 'Please enter your name.');
      }
      if (val.length < 3) {
        return setEnquiryError('enquiry_name', 'Name must be at least 3 characters.');
      }
      return clearEnquiryError('enquiry_name');
    }

    function validateEnquiryEmail() {
      var val = $.trim($('#enquiry_email').val());
      var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      if (!val) {
        return setEnquiryError('enquiry_email', 'Please enter your email address.');
      }
      if (!emailPattern.test(val)) {
        return setEnquiryError('enquiry_email', 'Please enter a valid email address.');
      }
      return clearEnquiryError('enquiry_email');
    }

    function validateEnquiryMessage() {
      var val = $.trim($('#enquiry_message').val());
      if (!val) {
        return setEnquiryError('enquiry_message', 'Please enter your enquiry message.');
      }
      if (val.length < 10) {
        return setEnquiryError('enquiry_message', 'Please enter at least 10 characters.');
      }
      return clearEnquiryError('enquiry_message');
    }

    $('#enquiry_name').on('blur input', function () {
      if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
        validateEnquiryName();
      }
    });

    $('#enquiry_email').on('blur input', function () {
      if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
        validateEnquiryEmail();
      }
    });

    $('#enquiry_message').on('blur input', function () {
      if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
        validateEnquiryMessage();
      }
    });

    $enquiryForm.on('submit', function (e) {
      e.preventDefault();
      var $feedback = $('#enquiryFeedback');
      var ok = [
        validateEnquiryName(),
        validateEnquiryEmail(),
        validateEnquiryMessage()
      ].every(Boolean);

      if (!ok) {
        $feedback.removeClass('is-visible').text('');
        return false;
      }

      // Honest notice: no backend exists to send or store enquiries.
      $feedback
        .text('All fields look valid! Note: This is a front-end validation demo only — your enquiry has not been sent or stored.')
        .addClass('is-visible');
      return false;
    });
  }

  /* ------------------------------------------------------------------------
     REGISTRATION FORM MODULE (register.php)
     ------------------------------------------------------------------------ */
  var $form = $('#applicationForm');
  var $submitBtn = $('#submitBtn');

  // Stop early if the registration form is not present on the current page.
  if (!$form.length) {
    return;
  }

  /* ------------------------------------------------------------------------
     1. HELPER FUNCTIONS
     ------------------------------------------------------------------------ */

  // Returns today's local date in YYYY-MM-DD format for DOB comparison.
  function getTodayISO() {
    var today = new Date();
    var year = today.getFullYear();
    var month = String(today.getMonth() + 1).padStart(2, '0');
    var day = String(today.getDate()).padStart(2, '0');
    return year + '-' + month + '-' + day;
  }

  // Sets the max selectable date on the DOB input dynamically.
  $('#dob').attr('max', getTodayISO());

  // Display an inline error message below a specific field.
  function showError(fieldId, message) {
    var $group = $('[data-field-group="' + fieldId + '"]');
    var $error = $('#' + fieldId + '_error');

    $group.removeClass('is-valid').addClass('is-invalid');
    if (fieldId === 'declaration') {
      $('#declarationBox').addClass('has-error');
    }
    $error.text(message).addClass('is-visible');
    return false;
  }

  // Clear an inline error message and mark the field as valid.
  function clearError(fieldId, markValid) {
    var $group = $('[data-field-group="' + fieldId + '"]');
    var $error = $('#' + fieldId + '_error');

    $group.removeClass('is-invalid');
    if (markValid) {
      $group.addClass('is-valid');
    } else {
      $group.removeClass('is-valid');
    }

    if (fieldId === 'declaration') {
      $('#declarationBox').removeClass('has-error');
    }
    $error.text('').removeClass('is-visible');
    return true;
  }

  /* ------------------------------------------------------------------------
     2. INDIVIDUAL FIELD VALIDATORS
     ------------------------------------------------------------------------ */

  function validateFullName() {
    var value = $.trim($('#full_name').val());
    if (!value) {
      return showError('full_name', 'Please enter your full name.');
    }
    if (value.length < 3) {
      return showError('full_name', 'Full name must be at least 3 characters long.');
    }
    if (!/^[A-Za-z\s.'-]+$/.test(value)) {
      return showError('full_name', 'Full name should contain only letters, spaces, dots, hyphens, or apostrophes.');
    }
    return clearError('full_name', true);
  }

  function validateDob() {
    var value = $.trim($('#dob').val());
    if (!value) {
      return showError('dob', 'Please select your date of birth.');
    }
    var datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (!datePattern.test(value)) {
      return showError('dob', 'Please enter a valid date of birth.');
    }
    var parsedDate = new Date(value + 'T00:00:00');
    if (isNaN(parsedDate.getTime())) {
      return showError('dob', 'Please enter a valid calendar date.');
    }
    if (value > getTodayISO()) {
      return showError('dob', 'Date of birth cannot be a future date.');
    }
    return clearError('dob', true);
  }

  function validateGender() {
    var isChecked = $('input[name="gender"]:checked').length > 0;
    if (!isChecked) {
      return showError('gender', 'Please select your gender.');
    }
    return clearError('gender', true);
  }

  function validateEmail() {
    var value = $.trim($('#email').val());
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    if (!value) {
      return showError('email', 'Please enter your email address.');
    }
    if (!emailPattern.test(value)) {
      return showError('email', 'Please enter a valid email address (e.g., student@example.com).');
    }
    return clearError('email', true);
  }

  function validateMobile() {
    var value = $.trim($('#mobile').val());
    var mobilePattern = /^[6-9]\d{9}$/;
    if (!value) {
      return showError('mobile', 'Please enter your 10-digit mobile number.');
    }
    if (!mobilePattern.test(value)) {
      return showError('mobile', 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.');
    }
    return clearError('mobile', true);
  }

  function validateAddress() {
    var value = $.trim($('#address').val());
    if (!value) {
      return showError('address', 'Please enter your residential address.');
    }
    return clearError('address', true);
  }

  function validateState() {
    var value = $.trim($('#state').val());
    if (!value) {
      return showError('state', 'Please select your state.');
    }
    return clearError('state', true);
  }

  function validateDistrict() {
    var value = $.trim($('#district').val());
    if (!value) {
      return showError('district', 'Please enter your district.');
    }
    return clearError('district', true);
  }

  function validatePercentage(fieldId, label) {
    var raw = $.trim($('#' + fieldId).val());
    if (raw === '') {
      return showError(fieldId, 'Please enter your ' + label + '.');
    }
    var num = Number(raw);
    if (isNaN(num)) {
      return showError(fieldId, label + ' must be a valid number.');
    }
    if (num < 0 || num > 100) {
      return showError(fieldId, label + ' must be between 0 and 100.');
    }
    return clearError(fieldId, true);
  }

  function validateCollege() {
    var value = $.trim($('#college_name').val());
    if (!value) {
      return showError('college_name', 'Please enter your college or institution name.');
    }
    return clearError('college_name', true);
  }

  function validateCourse() {
    var value = $.trim($('#course').val());
    if (!value) {
      return showError('course', 'Please select the course you are applying for.');
    }
    return clearError('course', true);
  }

  function validateDeclaration() {
    if (!$('#declaration').is(':checked')) {
      return showError('declaration', 'You must accept the declaration before submitting your application.');
    }
    return clearError('declaration', true);
  }

  /* ------------------------------------------------------------------------
     3. PROGRESS INDICATOR UPDATES (SECTION COMPLETION TRACKING)
     ------------------------------------------------------------------------ */

  function updateProgressIndicator() {
    var s1Complete = $.trim($('#full_name').val()).length >= 3 &&
                     $.trim($('#dob').val()) !== '' &&
                     $.trim($('#dob').val()) <= getTodayISO() &&
                     $('input[name="gender"]:checked').length > 0;

    var s2Complete = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test($.trim($('#email').val())) &&
                     /^[6-9]\d{9}$/.test($.trim($('#mobile').val())) &&
                     $.trim($('#address').val()) !== '' &&
                     $.trim($('#state').val()) !== '' &&
                     $.trim($('#district').val()) !== '';

    var tenth = $.trim($('#tenth_percentage').val());
    var twelfth = $.trim($('#twelfth_percentage').val());
    var s3Complete = tenth !== '' && Number(tenth) >= 0 && Number(tenth) <= 100 &&
                     twelfth !== '' && Number(twelfth) >= 0 && Number(twelfth) <= 100 &&
                     $.trim($('#college_name').val()) !== '' &&
                     $.trim($('#course').val()) !== '';

    var s4Complete = $('#declaration').is(':checked');

    var states = [s1Complete, s2Complete, s3Complete, s4Complete];

    $('.progress-step').each(function (index) {
      $(this).toggleClass('is-complete', Boolean(states[index]));
    });
  }

  // Highlight the progress step that corresponds to the currently focused section.
  $form.on('focusin', '.form-block', function () {
    var sectionId = $(this).attr('id');
    $('.progress-step').removeClass('is-active');
    $('.progress-step a[href="#' + sectionId + '"]').parent().addClass('is-active');
  });

  /* ------------------------------------------------------------------------
     4. REAL-TIME JQUERY EVENT BINDINGS
     ------------------------------------------------------------------------ */

  // Keep mobile number input clean (digits only, max 10 characters).
  $('#mobile').on('input', function () {
    var digitsOnly = $(this).val().replace(/\D/g, '').slice(0, 10);
    if ($(this).val() !== digitsOnly) {
      $(this).val(digitsOnly);
    }
    if ($(this).val().length === 10 || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateMobile();
    }
    updateProgressIndicator();
  });

  $('#full_name').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateFullName();
    }
    updateProgressIndicator();
  });

  $('#dob').on('blur change', function () {
    validateDob();
    updateProgressIndicator();
  });

  // Radio button visual selection highlight.
  $('input[name="gender"]').on('change', function () {
    $('.radio-option').removeClass('is-selected');
    $(this).closest('.radio-option').addClass('is-selected');
    validateGender();
    updateProgressIndicator();
  });

  $('#email').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateEmail();
    }
    updateProgressIndicator();
  });

  $('#address').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateAddress();
    }
    updateProgressIndicator();
  });

  $('#state').on('blur change', function () {
    validateState();
    updateProgressIndicator();
  });

  $('#district').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateDistrict();
    }
    updateProgressIndicator();
  });

  $('#tenth_percentage').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validatePercentage('tenth_percentage', '10th standard percentage');
    }
    updateProgressIndicator();
  });

  $('#twelfth_percentage').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validatePercentage('twelfth_percentage', '12th standard percentage');
    }
    updateProgressIndicator();
  });

  $('#college_name').on('blur input', function () {
    if ($.trim($(this).val()) !== '' || $(this).closest('.form-group').hasClass('is-invalid')) {
      validateCollege();
    }
    updateProgressIndicator();
  });

  $('#course').on('blur change', function () {
    validateCourse();
    updateProgressIndicator();
  });

  $('#declaration').on('change', function () {
    validateDeclaration();
    updateProgressIndicator();
  });

  /* ------------------------------------------------------------------------
     5. FORM SUBMISSION VALIDATION
     ------------------------------------------------------------------------ */

  $form.on('submit', function (e) {
    // Run every validator so all invalid fields show feedback at once.
    var results = [
      validateFullName(),
      validateDob(),
      validateGender(),
      validateEmail(),
      validateMobile(),
      validateAddress(),
      validateState(),
      validateDistrict(),
      validatePercentage('tenth_percentage', '10th standard percentage'),
      validatePercentage('twelfth_percentage', '12th standard percentage'),
      validateCollege(),
      validateCourse(),
      validateDeclaration()
    ];

    var isFormValid = results.every(Boolean);

    if (!isFormValid) {
      e.preventDefault();

      // Scroll smoothly to the first invalid field and focus its control.
      var $firstInvalid = $form.find('.form-group.is-invalid').first();
      if ($firstInvalid.length) {
        var scrollTop = $firstInvalid.offset().top - 110;
        $('html, body').animate({ scrollTop: scrollTop }, 350, function () {
          $firstInvalid.find('input, select, textarea').first().trigger('focus');
        });
      }
      return false;
    }

    // Provide subtle submit feedback while PHP processes the POST request.
    $submitBtn.prop('disabled', true).text('Submitting Application...');
    return true;
  });

  // Sync initial UI state (helpful if the browser restores form values on back).
  $('input[name="gender"]:checked').closest('.radio-option').addClass('is-selected');
  updateProgressIndicator();

  // Re-enable the submit button if the page is restored from browser bfcache (Back button).
  $(window).on('pageshow', function () {
    $submitBtn.prop('disabled', false).text('SUBMIT APPLICATION');
  });
});
