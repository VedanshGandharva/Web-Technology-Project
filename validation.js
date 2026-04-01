/**
 * validation.js
 * Handles:
 *  1. Interactive star-rating widget
 *  2. Character counter for comments textarea
 *  3. Client-side form validation before submission
 *  4. Success / error message display after PHP response
 */

/* ──────────────────────────────────────
   1. STAR RATING WIDGET
   Each .star-group contains 5 .star spans.
   Clicking a star stores its value in
   the corresponding hidden <input>.
   ────────────────────────────────────── */

// Select all star groups on the page
const starGroups = document.querySelectorAll('.star-group');

starGroups.forEach(function(group) {
  const stars    = group.querySelectorAll('.star');   // all 5 stars in this group
  const fieldId  = group.getAttribute('data-field');  // e.g. "teaching_quality"
  const hiddenInput = document.getElementById(fieldId); // the hidden <input>

  stars.forEach(function(star) {
    // ── Hover: highlight stars up to hovered star ──
    star.addEventListener('mouseover', function() {
      const hovered = parseInt(this.getAttribute('data-val'));
      stars.forEach(function(s) {
        const val = parseInt(s.getAttribute('data-val'));
        s.classList.toggle('active', val <= hovered);
      });
    });

    // ── Mouse leave: restore to selected state ──
    group.addEventListener('mouseleave', function() {
      const selected = parseInt(hiddenInput.value) || 0;
      stars.forEach(function(s) {
        const val = parseInt(s.getAttribute('data-val'));
        s.classList.toggle('active', val <= selected);
      });
    });

    // ── Click: set rating value ──
    star.addEventListener('click', function() {
      const clicked = parseInt(this.getAttribute('data-val'));
      hiddenInput.value = clicked; // store in hidden input

      // Visually activate stars up to clicked
      stars.forEach(function(s) {
        const val = parseInt(s.getAttribute('data-val'));
        s.classList.toggle('active', val <= clicked);
      });

      // Clear any previous error for this field
      clearError('err_' + fieldId);
    });
  });
});


/* ──────────────────────────────────────
   2. CHARACTER COUNTER FOR COMMENTS
   ────────────────────────────────────── */

const commentsBox  = document.getElementById('comments');
const charCountEl  = document.getElementById('charCount');
const MAX_CHARS    = 500;

if (commentsBox) {
  commentsBox.addEventListener('input', function() {
    const len = this.value.length;
    charCountEl.textContent = len;

    // Warn user when nearing the limit
    charCountEl.style.color = len > MAX_CHARS * 0.9 ? '#dc2626' : '#9ca3af';

    // Prevent typing beyond max
    if (len > MAX_CHARS) {
      this.value = this.value.substring(0, MAX_CHARS);
      charCountEl.textContent = MAX_CHARS;
    }
  });
}


/* ──────────────────────────────────────
   3. HELPER FUNCTIONS
   ────────────────────────────────────── */

// Show an error message under a field
function showError(elementId, message) {
  const el = document.getElementById(elementId);
  if (el) el.textContent = message;
}

// Clear an error message
function clearError(elementId) {
  const el = document.getElementById(elementId);
  if (el) el.textContent = '';
}

// Mark an input as invalid
function markInvalid(fieldId) {
  const field = document.getElementById(fieldId);
  if (field) field.classList.add('invalid');
}

// Mark an input as valid
function markValid(fieldId) {
  const field = document.getElementById(fieldId);
  if (field) field.classList.remove('invalid');
}


/* ──────────────────────────────────────
   4. FORM VALIDATION
   Called on form submit.
   Returns true only if ALL fields pass.
   ────────────────────────────────────── */

function validateForm() {
  let isValid = true; // assume valid, set to false on any failure

  // ── 4a. Student Name ──
  const studentName = document.getElementById('student_name').value.trim();
  if (studentName === '') {
    showError('err_student_name', 'Student name is required.');
    markInvalid('student_name');
    isValid = false;
  } else if (studentName.length < 2) {
    showError('err_student_name', 'Name must be at least 2 characters.');
    markInvalid('student_name');
    isValid = false;
  } else {
    clearError('err_student_name');
    markValid('student_name');
  }

  // ── 4b. Teacher Name ──
  const teacherName = document.getElementById('teacher_name').value.trim();
  if (teacherName === '') {
    showError('err_teacher_name', 'Teacher name is required.');
    markInvalid('teacher_name');
    isValid = false;
  } else if (teacherName.length < 2) {
    showError('err_teacher_name', 'Name must be at least 2 characters.');
    markInvalid('teacher_name');
    isValid = false;
  } else {
    clearError('err_teacher_name');
    markValid('teacher_name');
  }

  // ── 4c. Subject ──
  const subject = document.getElementById('subject').value;
  if (subject === '') {
    showError('err_subject', 'Please select a subject.');
    markInvalid('subject');
    isValid = false;
  } else {
    clearError('err_subject');
    markValid('subject');
  }

  // ── 4d. Star Ratings ──
  // List of all rating fields we need to validate
  const ratingFields = [
    { id: 'teaching_quality', label: 'Teaching Quality' },
    { id: 'communication',    label: 'Communication Skills' },
    { id: 'punctuality',      label: 'Punctuality' },
    { id: 'knowledge',        label: 'Knowledge & Expertise' },
    { id: 'engagement',       label: 'Student Engagement' },
  ];

  ratingFields.forEach(function(field) {
    const val = parseInt(document.getElementById(field.id).value);
    if (!val || val < 1 || val > 5) {
      showError('err_' + field.id, 'Please rate ' + field.label + '.');
      isValid = false;
    } else {
      clearError('err_' + field.id);
    }
  });

  // ── 4e. Comments ──
  const comments = document.getElementById('comments').value.trim();
  if (comments === '') {
    showError('err_comments', 'Please add a comment or suggestion.');
    markInvalid('comments');
    isValid = false;
  } else if (comments.length < 10) {
    showError('err_comments', 'Comment must be at least 10 characters.');
    markInvalid('comments');
    isValid = false;
  } else {
    clearError('err_comments');
    markValid('comments');
  }

  return isValid; // true = submit; false = block submission
}


/* ──────────────────────────────────────
   5. FORM SUBMIT HANDLER
   We intercept submission, validate,
   then submit via fetch() to PHP.
   ────────────────────────────────────── */

const feedbackForm = document.getElementById('feedbackForm');

if (feedbackForm) {
  feedbackForm.addEventListener('submit', async function(e) {
    e.preventDefault(); // stop default browser submission

    // Run validation — stop if any field fails
    if (!validateForm()) {
      // Scroll to first error smoothly
      const firstError = document.querySelector('.error-msg:not(:empty)');
      if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      return;
    }

    // Disable button to prevent double-submit
    const submitBtn = document.getElementById('submitBtn');
    const btnText   = submitBtn.querySelector('.btn-text');
    submitBtn.disabled = true;
    btnText.textContent = 'Submitting…';

    // Collect form data
    const formData = new FormData(feedbackForm);

    try {
      // Send data to PHP backend
      const response = await fetch(feedbackForm.action, {
        method: 'POST',
        body: formData
      });

      const result = await response.json(); // PHP returns JSON

      if (result.success) {
        // Show success message
        document.getElementById('successMsg').style.display = 'block';
        document.getElementById('errorMsg').style.display   = 'none';
        feedbackForm.reset();          // clear the form
        resetAllStars();               // reset star visuals
        charCountEl.textContent = '0'; // reset counter
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        // Show server-side error
        document.getElementById('errorMsg').style.display   = 'block';
        document.getElementById('successMsg').style.display = 'none';
      }

    } catch (err) {
      // Network / fetch error
      console.error('Submission error:', err);
      document.getElementById('errorMsg').style.display   = 'block';
      document.getElementById('successMsg').style.display = 'none';
    }

    // Re-enable button
    submitBtn.disabled = false;
    btnText.textContent = 'Submit Feedback';
  });
}

// Reset all star visuals when form is cleared
function resetAllStars() {
  document.querySelectorAll('.star').forEach(function(s) {
    s.classList.remove('active');
  });
  document.querySelectorAll('.star-group').forEach(function(g) {
    const fieldId = g.getAttribute('data-field');
    const hidden  = document.getElementById(fieldId);
    if (hidden) hidden.value = '0';
  });
}

// Also hook the reset button
const resetBtn = document.getElementById('resetBtn');
if (resetBtn) {
  resetBtn.addEventListener('click', function() {
    resetAllStars();
    // Clear all error messages
    document.querySelectorAll('.error-msg').forEach(function(el) {
      el.textContent = '';
    });
    document.querySelectorAll('.invalid').forEach(function(el) {
      el.classList.remove('invalid');
    });
    if (charCountEl) charCountEl.textContent = '0';
  });
}

// Live validation: clear error as user types in text inputs
document.querySelectorAll('input[type="text"], select, textarea').forEach(function(field) {
  field.addEventListener('input', function() {
    markValid(this.id);
    clearError('err_' + this.id);
  });
});
