<?php
/**
 * =========================================================================
 * ONLINE STUDENT APPLICATION AND REGISTRATION SYSTEM
 * File: register.php (Student Application & Registration Form Page)
 * =========================================================================
 * Contains the complete 4-section, 13-field application form.
 * Uses HTML5, CSS3, Vanilla JavaScript, jQuery (CDN), and PHP 8.
 * Submits application data via HTTP POST to process.php.
 */

// List of Indian states and union territories for the State select field.
$indianStates = [
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chhattisgarh',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal',
    'Andaman and Nicobar Islands',
    'Chandigarh',
    'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi',
    'Jammu and Kashmir',
    'Ladakh',
    'Lakshadweep',
    'Puducherry',
];

// Permitted course options (matched strictly on the server in process.php).
$courses = [
    'B.E. Computer Science and Engineering',
    'B.E. Information Science and Engineering',
    'B.E. Electronics and Communication Engineering',
    'B.E. Mechanical Engineering',
    'B.E. Civil Engineering',
    'BCA',
    'B.Sc.',
    'B.Com.',
    'Other',
];

// Today's date in YYYY-MM-DD format for the HTML max attribute on Date of Birth.
$todayDate = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apply Online | Student Admission Portal 2026–27</title>

  <!-- Google Fonts: Playfair Display (Headings) & Poppins (Body & Controls) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Shared Theme Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- =====================================================================
       A. HEADER & NAVIGATION
       ===================================================================== -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand" aria-label="Student Admission Portal Home">
        <span class="brand-mark" aria-hidden="true">
          <!-- Minimal Graduation Cap Inline SVG Logo -->
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
            <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/>
            <path d="M22 10v6"/>
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">STUDENT ADMISSION PORTAL</span>
          <span class="brand-subtitle">APPLICATION &amp; REGISTRATION</span>
        </span>
      </a>

      <nav class="header-nav" aria-label="Primary Navigation">
        <a href="index.php" class="nav-link">Home</a>
        <a href="index.php#about" class="nav-link">About</a>
        <a href="index.php#courses" class="nav-link">Courses</a>
        <a href="index.php#faq" class="nav-link">FAQ</a>
        <a href="index.php#contact" class="nav-link">Contact</a>
        <a href="register.php" class="btn btn-primary btn-nav">Apply Now</a>
      </nav>
    </div>
  </header>

  <main>
    <!-- ===================================================================
         B. COMPACT PAGE BANNER
         =================================================================== -->
    <section class="page-banner">
      <div class="container page-banner-inner">
        <div>
          <div class="eyebrow">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            ONLINE APPLICATION &middot; 2026–27
          </div>
          <h1 class="page-banner-title">Student Registration Form</h1>
          <p class="page-banner-subtitle">
            Complete all four sections below with accurate personal, contact, and academic details to receive your unique application reference number.
          </p>
        </div>
        <a href="index.php" class="btn btn-secondary btn-hero">Back to Home</a>
      </div>
    </section>

    <!-- ===================================================================
         C. APPLICATION PROGRESS INDICATOR (VISUAL SECTION GUIDE)
         =================================================================== -->
    <section class="progress-section" aria-label="Application Form Sections">
      <div class="container">
        <div class="progress-bar-wrap">
          <ul class="progress-steps">
            <li class="progress-step is-active">
              <a href="#section-personal">
                <span class="step-num">01</span>
                <span class="step-info">
                  <span class="step-label">Personal</span>
                  <span class="step-sub">Identity Details</span>
                </span>
              </a>
            </li>
            <li class="progress-step">
              <a href="#section-contact">
                <span class="step-num">02</span>
                <span class="step-info">
                  <span class="step-label">Contact</span>
                  <span class="step-sub">Reach &amp; Location</span>
                </span>
              </a>
            </li>
            <li class="progress-step">
              <a href="#section-academics">
                <span class="step-num">03</span>
                <span class="step-info">
                  <span class="step-label">Academics</span>
                  <span class="step-sub">Scores &amp; Course</span>
                </span>
              </a>
            </li>
            <li class="progress-step">
              <a href="#section-declaration">
                <span class="step-num">04</span>
                <span class="step-info">
                  <span class="step-label">Declaration</span>
                  <span class="step-sub">Confirm &amp; Submit</span>
                </span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         D. STUDENT APPLICATION FORM (ALL 13 FIELDS)
         =================================================================== -->
    <section class="form-section-wrap" id="registration">
      <div class="container">
        <div class="form-card">
          <div class="form-card-header">
            <div>
              <h2 class="form-card-title">STUDENT APPLICATION FORM</h2>
              <p class="form-card-subtitle">Please provide accurate information in all required fields.</p>
            </div>
            <span class="app-badge">APPLICATION 2026–27</span>
          </div>

          <!-- novalidate disables native browser bubbles so jQuery displays inline validation messages -->
          <form id="applicationForm" class="application-form" method="POST" action="process.php" novalidate>

            <!-- SECTION 01 – PERSONAL INFORMATION -->
            <div class="form-block" id="section-personal">
              <div class="block-header">
                <span class="block-number">01</span>
                <h3 class="block-title">Personal Information</h3>
              </div>

              <div class="form-grid">
                <!-- Field 1: Full Name -->
                <div class="form-group full-width" data-field-group="full_name">
                  <label for="full_name" class="form-label">
                    Full Name <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    class="form-control"
                    placeholder="Enter your full name as per official records"
                    minlength="3"
                    autocomplete="name"
                    required
                  >
                  <span class="error-message" id="full_name_error" role="alert"></span>
                </div>

                <!-- Field 2: Date of Birth -->
                <div class="form-group" data-field-group="dob">
                  <label for="dob" class="form-label">
                    Date of Birth <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="date"
                    id="dob"
                    name="dob"
                    class="form-control"
                    max="<?php echo htmlspecialchars($todayDate, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                  >
                  <span class="field-hint">Must not be a future date.</span>
                  <span class="error-message" id="dob_error" role="alert"></span>
                </div>

                <!-- Field 3: Gender -->
                <div class="form-group" data-field-group="gender">
                  <span class="form-label">
                    Gender <span class="required-star" aria-hidden="true">*</span>
                  </span>
                  <div class="radio-group" role="radiogroup" aria-label="Gender">
                    <label class="radio-option" for="gender_male">
                      <input type="radio" id="gender_male" name="gender" value="Male" required>
                      <span>Male</span>
                    </label>
                    <label class="radio-option" for="gender_female">
                      <input type="radio" id="gender_female" name="gender" value="Female" required>
                      <span>Female</span>
                    </label>
                    <label class="radio-option" for="gender_other">
                      <input type="radio" id="gender_other" name="gender" value="Other" required>
                      <span>Other</span>
                    </label>
                  </div>
                  <span class="error-message" id="gender_error" role="alert"></span>
                </div>
              </div>
            </div>

            <!-- SECTION 02 – CONTACT INFORMATION -->
            <div class="form-block" id="section-contact">
              <div class="block-header">
                <span class="block-number">02</span>
                <h3 class="block-title">Contact Information</h3>
              </div>

              <div class="form-grid">
                <!-- Field 4: Email Address -->
                <div class="form-group" data-field-group="email">
                  <label for="email" class="form-label">
                    Email Address <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="student@example.com"
                    autocomplete="email"
                    required
                  >
                  <span class="error-message" id="email_error" role="alert"></span>
                </div>

                <!-- Field 5: Mobile Number -->
                <div class="form-group" data-field-group="mobile">
                  <label for="mobile" class="form-label">
                    Mobile Number <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="tel"
                    id="mobile"
                    name="mobile"
                    class="form-control"
                    placeholder="10-digit Indian mobile number"
                    maxlength="10"
                    inputmode="numeric"
                    autocomplete="tel"
                    required
                  >
                  <span class="field-hint">Starts with 6, 7, 8, or 9 (10 digits).</span>
                  <span class="error-message" id="mobile_error" role="alert"></span>
                </div>

                <!-- Field 6: Address -->
                <div class="form-group full-width" data-field-group="address">
                  <label for="address" class="form-label">
                    Address <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <textarea
                    id="address"
                    name="address"
                    class="form-control"
                    placeholder="House / Street / Area / City"
                    rows="3"
                    autocomplete="street-address"
                    required
                  ></textarea>
                  <span class="error-message" id="address_error" role="alert"></span>
                </div>

                <!-- Field 7: State -->
                <div class="form-group" data-field-group="state">
                  <label for="state" class="form-label">
                    State <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <select id="state" name="state" class="form-control" required>
                    <option value="">-- Select State --</option>
                    <?php foreach ($indianStates as $state): ?>
                      <option value="<?php echo htmlspecialchars($state, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($state, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <span class="error-message" id="state_error" role="alert"></span>
                </div>

                <!-- Field 8: District -->
                <div class="form-group" data-field-group="district">
                  <label for="district" class="form-label">
                    District <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="text"
                    id="district"
                    name="district"
                    class="form-control"
                    placeholder="Enter your district"
                    required
                  >
                  <span class="error-message" id="district_error" role="alert"></span>
                </div>
              </div>
            </div>

            <!-- SECTION 03 – ACADEMIC INFORMATION -->
            <div class="form-block" id="section-academics">
              <div class="block-header">
                <span class="block-number">03</span>
                <h3 class="block-title">Academic Information</h3>
              </div>

              <div class="form-grid">
                <!-- Field 9: 10th Standard Percentage -->
                <div class="form-group" data-field-group="tenth_percentage">
                  <label for="tenth_percentage" class="form-label">
                    10th Standard Percentage <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="number"
                    id="tenth_percentage"
                    name="tenth_percentage"
                    class="form-control"
                    placeholder="e.g., 92.50"
                    min="0"
                    max="100"
                    step="0.01"
                    required
                  >
                  <span class="field-hint">Enter a value between 0 and 100.</span>
                  <span class="error-message" id="tenth_percentage_error" role="alert"></span>
                </div>

                <!-- Field 10: 12th Standard Percentage -->
                <div class="form-group" data-field-group="twelfth_percentage">
                  <label for="twelfth_percentage" class="form-label">
                    12th Standard Percentage <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="number"
                    id="twelfth_percentage"
                    name="twelfth_percentage"
                    class="form-control"
                    placeholder="e.g., 89.75"
                    min="0"
                    max="100"
                    step="0.01"
                    required
                  >
                  <span class="field-hint">Enter a value between 0 and 100.</span>
                  <span class="error-message" id="twelfth_percentage_error" role="alert"></span>
                </div>

                <!-- Field 11: College Name -->
                <div class="form-group full-width" data-field-group="college_name">
                  <label for="college_name" class="form-label">
                    College Name <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <input
                    type="text"
                    id="college_name"
                    name="college_name"
                    class="form-control"
                    placeholder="Enter the name of your previous college or institution"
                    required
                  >
                  <span class="error-message" id="college_name_error" role="alert"></span>
                </div>

                <!-- Field 12: Course Applied For -->
                <div class="form-group full-width" data-field-group="course">
                  <label for="course" class="form-label">
                    Course Applied For <span class="required-star" aria-hidden="true">*</span>
                  </label>
                  <select id="course" name="course" class="form-control" required>
                    <option value="">-- Select a Course --</option>
                    <?php foreach ($courses as $course): ?>
                      <option value="<?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <span class="error-message" id="course_error" role="alert"></span>
                </div>
              </div>
            </div>

            <!-- SECTION 04 – DECLARATION -->
            <div class="form-block" id="section-declaration">
              <div class="block-header">
                <span class="block-number">04</span>
                <h3 class="block-title">Declaration</h3>
              </div>

              <div class="form-group" data-field-group="declaration">
                <div class="declaration-box" id="declarationBox">
                  <label class="checkbox-label" for="declaration">
                    <input type="checkbox" id="declaration" name="declaration" value="yes" required>
                    <span>
                      I hereby declare that the information provided above is true and correct to the best of my knowledge.
                    </span>
                  </label>
                </div>
                <span class="error-message" id="declaration_error" role="alert"></span>
              </div>
            </div>

            <!-- SUBMIT ACTION -->
            <div class="form-submit-area">
              <button type="submit" id="submitBtn" class="btn btn-primary">
                SUBMIT APPLICATION
              </button>
              <p class="submit-note">Please verify your information before submitting.</p>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       FOOTER
       ===================================================================== -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <span class="footer-brand">Student Admission Portal</span>
      <span class="footer-note">Academic Year 2026–27 &middot; Online Student Application &amp; Registration System</span>
    </div>
  </footer>

  <!-- Official jQuery CDN -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  <!-- Client-Side Validation & Interactions -->
  <script src="script.js"></script>
</body>
</html>
