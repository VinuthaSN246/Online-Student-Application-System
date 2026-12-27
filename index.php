<?php
/**
 * =========================================================================
 * ONLINE STUDENT APPLICATION AND REGISTRATION SYSTEM
 * File: index.php (Dedicated Home / Landing Page)
 * =========================================================================
 * Premium College Admission Portal home page.
 * Sections: Navigation, Hero, Admission Highlights, About (Vision & Mission),
 * Courses Offered, How It Works, Interactive FAQ Accordion (jQuery),
 * Contact Enquiry Form (front-end demo validation only), and Footer.
 * The complete 13-field registration form lives separately in register.php.
 */

$featuredCourses = [
    [
        'code' => 'B.E.',
        'name' => 'Bachelor of Engineering',
        'description' => 'Four-year undergraduate engineering programmes spanning Computer Science, Information Science, Electronics, Mechanical, and Civil Engineering.',
        'duration' => '4 Years · Full-Time',
    ],
    [
        'code' => 'BCA',
        'name' => 'Bachelor of Computer Applications',
        'description' => 'Industry-oriented computing degree focusing on programming, web technologies, databases, and modern software development.',
        'duration' => '3 Years · Full-Time',
    ],
    [
        'code' => 'BBA',
        'name' => 'Bachelor of Business Administration',
        'description' => 'Foundation in management, leadership, finance, marketing, and entrepreneurship designed for aspiring business professionals.',
        'duration' => '3 Years · Full-Time',
    ],
    [
        'code' => 'B.Com',
        'name' => 'Bachelor of Commerce',
        'description' => 'Comprehensive commerce education covering accounting, taxation, business law, banking, and corporate economics.',
        'duration' => '3 Years · Full-Time',
    ],
];

$faqs = [
    [
        'question' => 'What is the eligibility criteria for applying?',
        'answer' => 'Applicants should have completed their 10th and 12th standard (or equivalent pre-university examination) from a recognized board. Specific eligibility requirements may vary by the chosen programme.',
    ],
    [
        'question' => 'How does the online application process work?',
        'answer' => 'Click the Apply Now button to open the registration form, fill in your Personal, Contact, and Academic details, accept the declaration, and submit. Once validated, you will receive an immediate acknowledgement with a unique application reference number.',
    ],
    [
        'question' => 'What details are required to complete the form?',
        'answer' => 'You will need your full name, date of birth, gender, valid email address, 10-digit Indian mobile number, complete address (state and district), 10th and 12th standard percentages, previous college name, and preferred course.',
    ],
    [
        'question' => 'Will I receive a confirmation after submitting my application?',
        'answer' => 'Yes. After passing both client-side and PHP server-side validation, the portal generates a unique reference number (format: APP-2026-XXXXXXXX) and displays a printable acknowledgement receipt.',
    ],
    [
        'question' => 'Can I print a copy of my submitted application?',
        'answer' => 'Yes. On the acknowledgement page, click the Print Application button. The stylesheet automatically hides navigation bars and buttons so you get a clean, receipt-style printout.',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Admission Portal | Academic Year 2026–27</title>

  <!-- Google Fonts: Playfair Display (Headings) & Poppins (Body & Controls) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Shared Theme Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>
<body id="top">

  <!-- =====================================================================
       A. NAVIGATION BAR
       ===================================================================== -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="brand" aria-label="Student Admission Portal Home">
        <span class="brand-mark" aria-hidden="true">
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
        <a href="index.php" class="nav-link active">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#courses" class="nav-link">Courses</a>
        <a href="#faq" class="nav-link">FAQ</a>
        <a href="#contact" class="nav-link">Contact</a>
        <a href="register.php" class="btn btn-primary btn-nav">Apply Now</a>
      </nav>
    </div>
  </header>

  <main>
    <!-- ===================================================================
         B. HERO SECTION
         =================================================================== -->
    <section class="hero hero-home">
      <div class="container hero-grid">
        <div class="hero-content">
          <div class="eyebrow">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            ADMISSIONS OPEN &middot; 2026–27
          </div>

          <h1 class="hero-title">
            Your Future Begins With the
            <span class="text-highlight">Right Education.</span>
          </h1>

          <p class="hero-description">
            Welcome to the official Online Student Admission Portal. Discover our undergraduate programmes, review admission guidelines, and submit your application online with instant acknowledgement.
          </p>

          <div class="hero-actions">
            <a href="register.php" class="btn btn-primary btn-hero">Apply Now</a>
            <a href="#courses" class="btn btn-secondary btn-hero">Explore Courses</a>
          </div>

          <p class="hero-note hero-note-spaced">Simple. Secure. Student-focused.</p>
        </div>

        <!-- Inline SVG Academic Illustration -->
        <div class="hero-visual" aria-hidden="true">
          <div class="illustration-card">
            <svg viewBox="0 0 360 300" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="20" y="18" width="320" height="264" rx="18" fill="#FFFFFF" stroke="#E7E2D8"/>
              <circle cx="282" cy="78" r="56" fill="#DCE8DF"/>
              <circle cx="88" cy="222" r="46" fill="#F6F0E4"/>
              <rect x="44" y="42" width="54" height="6" rx="3" fill="#F28B72" opacity="0.85"/>
              <rect x="44" y="56" width="34" height="4" rx="2" fill="#DCE8DF"/>

              <!-- Minimal Academic Arch -->
              <path d="M108 242V132C108 92.2355 140.236 60 180 60C219.764 60 252 92.2355 252 132V242" fill="#F6F0E4" stroke="#E7E2D8" stroke-width="1.5"/>

              <!-- Abstract Graduation Cap -->
              <g transform="translate(0, 6)">
                <polygon points="180,82 256,116 180,150 104,116" fill="#214C3A"/>
                <polygon points="180,82 256,116 180,132 104,116" fill="#173629" opacity="0.28"/>
                <path d="M134 130V154C134 166 155 174 180 174C205 174 226 166 226 154V130L180 150L134 130Z" fill="#214C3A"/>
                <path d="M244 121V156" stroke="#F28B72" stroke-width="3" stroke-linecap="round"/>
                <circle cx="244" cy="159" r="5" fill="#F28B72"/>
                <circle cx="180" cy="116" r="4.5" fill="#F6F0E4"/>
              </g>

              <!-- Minimal Open Book -->
              <g transform="translate(0, 12)">
                <path d="M104 206C128 194 156 196 180 212C204 196 232 194 256 206V236C232 224 204 226 180 242C156 226 128 224 104 236V206Z" fill="#FFFFFF" stroke="#214C3A" stroke-width="2" stroke-linejoin="round"/>
                <path d="M180 212V242" stroke="#214C3A" stroke-width="2"/>
                <path d="M122 214C136 210 150 211 164 218" stroke="#DCE8DF" stroke-width="3" stroke-linecap="round"/>
                <path d="M122 224C136 220 150 221 164 228" stroke="#DCE8DF" stroke-width="3" stroke-linecap="round"/>
                <path d="M196 218C210 211 224 210 238 214" stroke="#F28B72" stroke-width="3" stroke-linecap="round" opacity="0.7"/>
                <path d="M196 228C210 221 224 220 238 224" stroke="#DCE8DF" stroke-width="3" stroke-linecap="round"/>
              </g>

              <circle cx="66" cy="118" r="6" fill="#F28B72"/>
              <circle cx="298" cy="196" r="5" fill="#214C3A" opacity="0.8"/>
              <circle cx="288" cy="214" r="3" fill="#F28B72" opacity="0.75"/>
            </svg>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         C. ADMISSION HIGHLIGHTS (4 PILLARS)
         =================================================================== -->
    <section class="highlights-section" aria-label="Admission Highlights">
      <div class="container">
        <div class="highlights-grid-4">
          <div class="highlight-item">
            <span class="highlight-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
              </svg>
            </span>
            <h2 class="highlight-title">Simple Process</h2>
            <p class="highlight-text">A clean, single-page form organized into four easy-to-follow sections.</p>
          </div>

          <div class="highlight-item">
            <span class="highlight-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
              </svg>
            </span>
            <h2 class="highlight-title">Multiple Courses</h2>
            <p class="highlight-text">Choose from engineering, computer applications, management, science, and commerce.</p>
          </div>

          <div class="highlight-item">
            <span class="highlight-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <line x1="7" y1="9" x2="17" y2="9"/>
                <line x1="7" y1="13" x2="13" y2="13"/>
              </svg>
            </span>
            <h2 class="highlight-title">Easy Registration</h2>
            <p class="highlight-text">Guided online validation helps you enter accurate details before submission.</p>
          </div>

          <div class="highlight-item">
            <span class="highlight-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                <polyline points="14 2 14 8 20 8"/>
                <polyline points="9 15 11 17 15 13"/>
              </svg>
            </span>
            <h2 class="highlight-title">Acknowledgement</h2>
            <p class="highlight-text">Receive a unique reference number and printable receipt immediately on submit.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         D. ABOUT SECTION (INSTITUTION, VISION & MISSION)
         =================================================================== -->
    <section class="about-section" id="about">
      <div class="container about-grid">
        <div class="about-content">
          <span class="section-eyebrow">About Our Institution</span>
          <h2 class="section-title">Academic Excellence &amp; Student Development</h2>
          <p class="section-lead">
            Committed to nurturing knowledgeable, ethical, and industry-ready graduates through modern education and mentorship.
          </p>
          <p class="about-body">
            Our institution blends strong academic foundations with practical learning, encouraging curiosity, leadership, and lifelong growth. Every student begins their journey through this transparent digital admission portal designed to make registration smooth and reliable.
          </p>
        </div>

        <div class="vision-mission-stack">
          <div class="vm-block">
            <span class="vm-label">Our Vision</span>
            <p class="vm-text">
              To be a premier centre of higher education recognized for academic excellence, innovation, and holistic student development that empowers learners to contribute meaningfully to society.
            </p>
          </div>

          <div class="vm-block vm-block-sage">
            <span class="vm-label">Our Mission</span>
            <p class="vm-text">
              To deliver quality undergraduate programmes supported by experienced faculty, practical laboratories, value-based mentorship, and a fair, accessible admission process for every aspiring student.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         E. COURSES OFFERED
         =================================================================== -->
    <section class="courses-section" id="courses">
      <div class="container">
        <div class="section-header-centered">
          <span class="section-eyebrow">Academic Programmes</span>
          <h2 class="section-title">Courses Offered</h2>
          <p class="section-subtitle">
            Explore our core undergraduate programmes for Academic Year 2026–27 and choose the path that matches your goals.
          </p>
        </div>

        <div class="courses-grid">
          <?php foreach ($featuredCourses as $item): ?>
            <article class="course-card">
              <div class="course-card-top">
                <span class="course-code"><?php echo htmlspecialchars($item['code'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="course-duration"><?php echo htmlspecialchars($item['duration'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <h3 class="course-name"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="course-desc"><?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?></p>
              <a href="register.php" class="course-link">
                Apply Now
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                  <polyline points="12 5 19 12 12 19"/>
                </svg>
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         F. HOW IT WORKS (4-STEP PROCESS)
         =================================================================== -->
    <section class="how-section" id="how-it-works">
      <div class="container">
        <div class="section-header-centered">
          <span class="section-eyebrow">Step-by-Step Guide</span>
          <h2 class="section-title">How It Works</h2>
          <p class="section-subtitle">Complete your student registration in four straightforward steps.</p>
        </div>

        <div class="process-grid">
          <div class="process-step-card">
            <span class="process-step-num">01</span>
            <h3>Explore Courses</h3>
            <p>Review the available undergraduate programmes and choose the course aligned with your career goals.</p>
          </div>

          <div class="process-step-card">
            <span class="process-step-num">02</span>
            <h3>Fill Registration Form</h3>
            <p>Open the registration page and carefully enter your personal, contact, and academic information.</p>
          </div>

          <div class="process-step-card">
            <span class="process-step-num">03</span>
            <h3>Submit Application</h3>
            <p>Confirm the declaration checkbox and submit. Both client-side and PHP server-side checks verify your details.</p>
          </div>

          <div class="process-step-card">
            <span class="process-step-num">04</span>
            <h3>Receive Acknowledgement</h3>
            <p>Get your unique application reference number immediately and print a clean receipt for your records.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         G. FAQ SECTION (INTERACTIVE JQUERY ACCORDION)
         =================================================================== -->
    <section class="faq-section" id="faq">
      <div class="container faq-container">
        <div class="section-header-centered">
          <span class="section-eyebrow">Common Questions</span>
          <h2 class="section-title">Frequently Asked Questions</h2>
          <p class="section-subtitle">Quick answers about eligibility, required information, and submitting your application.</p>
        </div>

        <div class="faq-list" role="region" aria-label="Frequently Asked Questions">
          <?php foreach ($faqs as $index => $faq): ?>
            <div class="faq-item<?php echo $index === 0 ? ' is-open' : ''; ?>">
              <button
                type="button"
                class="faq-question"
                aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                aria-controls="faq-answer-<?php echo $index; ?>"
              >
                <span><?php echo htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="faq-toggle" aria-hidden="true"><?php echo $index === 0 ? '−' : '+'; ?></span>
              </button>
              <div
                class="faq-answer"
                id="faq-answer-<?php echo $index; ?>"
                <?php echo $index === 0 ? 'style="display: block;"' : ''; ?>
              >
                <p><?php echo htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8'); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         H. CONTACT SECTION (WITH FRONT-END VALIDATED ENQUIRY FORM)
         =================================================================== -->
    <section class="contact-section" id="contact">
      <div class="container contact-grid">
        <div class="contact-info">
          <span class="section-eyebrow">Get in Touch</span>
          <h2 class="section-title">Contact Admissions Office</h2>
          <p class="contact-lead">
            Have questions about programmes, eligibility, or the registration process? Reach out to our admissions desk using the details below.
          </p>

          <ul class="contact-details">
            <li>
              <span class="contact-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                  <circle cx="12" cy="10" r="3"/>
                </svg>
              </span>
              <div>
                <strong>Campus Address</strong>
                <span>123 Academic Avenue, Knowledge Park, Bengaluru, Karnataka – 560001</span>
              </div>
            </li>
            <li>
              <span class="contact-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="20" height="16" x="2" y="4" rx="2"/>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
              </span>
              <div>
                <strong>Email Address</strong>
                <span>admissions@example-college.edu</span>
              </div>
            </li>
            <li>
              <span class="contact-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
              </span>
              <div>
                <strong>Phone Number</strong>
                <span>+91 80 0000 0000 (Mon–Sat, 9:00 AM – 5:00 PM)</span>
              </div>
            </li>
          </ul>
        </div>

        <div class="contact-form-wrap">
          <h3 class="contact-form-title">Quick Enquiry</h3>
          <p class="contact-form-note">
            This demo enquiry form performs front-end validation only. Enquiries are not sent or stored on a server.
          </p>

          <form id="enquiryForm" class="enquiry-form" novalidate>
            <div class="form-group" data-enquiry-group="enquiry_name">
              <label for="enquiry_name" class="form-label">Your Name <span class="required-star" aria-hidden="true">*</span></label>
              <input type="text" id="enquiry_name" class="form-control" placeholder="Enter your full name" required>
              <span class="error-message" id="enquiry_name_error" role="alert"></span>
            </div>

            <div class="form-group" data-enquiry-group="enquiry_email">
              <label for="enquiry_email" class="form-label">Email Address <span class="required-star" aria-hidden="true">*</span></label>
              <input type="email" id="enquiry_email" class="form-control" placeholder="you@example.com" required>
              <span class="error-message" id="enquiry_email_error" role="alert"></span>
            </div>

            <div class="form-group" data-enquiry-group="enquiry_message">
              <label for="enquiry_message" class="form-label">Message <span class="required-star" aria-hidden="true">*</span></label>
              <textarea id="enquiry_message" class="form-control" rows="3" placeholder="How can we assist you?" required></textarea>
              <span class="error-message" id="enquiry_message_error" role="alert"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-full">Validate Enquiry</button>

            <div class="enquiry-feedback" id="enquiryFeedback" role="status" aria-live="polite"></div>
          </form>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         CALL TO ACTION BANNER
         =================================================================== -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-banner">
          <div class="cta-content">
            <span class="cta-eyebrow">Academic Year 2026–27</span>
            <h2 class="cta-title">Ready to Begin Your Application?</h2>
            <p class="cta-text">
              Complete your student registration online in a few minutes and receive your official acknowledgement receipt instantly.
            </p>
          </div>
          <div class="cta-action">
            <a href="register.php" class="btn btn-coral">Apply Now</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       I. FOOTER
       ===================================================================== -->
  <footer class="site-footer site-footer-rich">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <span class="footer-brand">Student Admission Portal</span>
          <p class="footer-desc">
            Online Student Application and Registration System for Academic Year 2026–27. Built with HTML5, CSS3, JavaScript, jQuery, and PHP 8.
          </p>
        </div>

        <div class="footer-col">
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="register.php">Apply Now</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4 class="footer-heading">Contact</h4>
          <ul class="footer-links footer-contact-list">
            <li>123 Academic Avenue, Bengaluru – 560001</li>
            <li>admissions@example-college.edu</li>
            <li>+91 80 0000 0000</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span class="footer-note">&copy; 2026 Student Admission Portal. All rights reserved.</span>
        <a href="#top" class="back-to-top">Back to Top &uarr;</a>
      </div>
    </div>
  </footer>

  <!-- Official jQuery CDN (for FAQ accordion, smooth scroll, and enquiry form validation) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  <!-- Interactive Scripts -->
  <script src="script.js"></script>
</body>
</html>
