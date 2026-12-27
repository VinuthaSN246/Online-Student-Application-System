<?php
/**
 * =========================================================================
 * ONLINE STUDENT APPLICATION AND REGISTRATION SYSTEM
 * File: result.php (Application Acknowledgement & Receipt Page)
 * =========================================================================
 * Retrieves validated application data safely from $_SESSION.
 * Handles direct access gracefully if no valid submission exists.
 * Escapes all user-submitted output using htmlspecialchars(..., ENT_QUOTES, 'UTF-8').
 */

session_start();

// Safe output escaping helper to prevent Cross-Site Scripting (XSS).
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Retrieve submitted application data from the session.
$application = null;
if (
    isset($_SESSION['application_data']) &&
    is_array($_SESSION['application_data']) &&
    !empty($_SESSION['application_data']['reference_no'])
) {
    $application = $_SESSION['application_data'];
}

// Format Date of Birth cleanly for display (e.g., 15 August 2005).
$formattedDob = '';
if ($application !== null && !empty($application['dob'])) {
    $dobObj = DateTime::createFromFormat('Y-m-d', (string) $application['dob']);
    $formattedDob = $dobObj ? $dobObj->format('d F Y') : (string) $application['dob'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Acknowledgement | Student Admission Portal</title>

  <!-- Google Fonts: Playfair Display & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Shared Theme Stylesheet (includes clean print styles) -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header (hidden automatically when printing) -->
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
    <section class="result-section">
      <div class="container">

        <?php if ($application === null): ?>
          <!-- =============================================================
               DIRECT ACCESS GUARD (NO VALID SUBMISSION IN SESSION)
               ============================================================= -->
          <div class="status-card">
            <div class="status-icon-circle" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="9" y1="15" x2="15" y2="15"/>
              </svg>
            </div>
            <h1>No Application Found</h1>
            <p class="lead">
              It looks like you accessed this acknowledgement page directly without submitting a valid student application. Please complete the registration form first.
            </p>
            <div class="status-card-actions">
              <a href="register.php" class="btn btn-primary">BACK TO REGISTRATION</a>
            </div>
          </div>

        <?php else: ?>
          <!-- =============================================================
               PREMIUM APPLICATION ACKNOWLEDGEMENT / RECEIPT
               ============================================================= -->
          <article class="receipt-card" aria-label="Application Acknowledgement Receipt">

            <!-- Receipt Top Bar -->
            <div class="receipt-top-bar">
              <div class="receipt-brand">
                <span class="receipt-brand-mark" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                    <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/>
                    <path d="M22 10v6"/>
                  </svg>
                </span>
                <span class="receipt-brand-name">STUDENT ADMISSION PORTAL</span>
              </div>
              <span class="receipt-label">APPLICATION ACKNOWLEDGEMENT</span>
            </div>

            <!-- Success Banner -->
            <div class="success-banner">
              <div class="success-icon" aria-hidden="true">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
              </div>
              <h1 class="success-title">Application Submitted Successfully!</h1>
              <p class="success-subtitle">Thank you for completing your student application.</p>

              <!-- Reference Number & Status Indicator -->
              <div class="reference-strip">
                <div class="ref-item">
                  <span class="ref-label">Application Reference Number</span>
                  <span class="ref-value"><?php echo e($application['reference_no']); ?></span>
                </div>
                <span class="ref-divider" aria-hidden="true"></span>
                <div class="ref-item">
                  <span class="ref-label">Application Status</span>
                  <span class="status-badge"><?php echo e($application['status']); ?></span>
                </div>
              </div>

              <p class="receipt-meta">
                Submitted on <?php echo e($application['submitted_at']); ?> &middot; Academic Year 2026–27
              </p>
            </div>

            <!-- Application Summary Sections -->
            <div class="receipt-body">

              <!-- 01 Personal Information -->
              <section class="summary-section">
                <div class="summary-heading">
                  <span class="block-number">01</span>
                  <h3>Personal Information</h3>
                </div>
                <div class="detail-grid">
                  <div class="detail-item full-width">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value"><?php echo e($application['full_name']); ?></div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">Date of Birth</div>
                    <div class="detail-value"><?php echo e($formattedDob); ?></div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value"><?php echo e($application['gender']); ?></div>
                  </div>
                </div>
              </section>

              <!-- 02 Contact Information -->
              <section class="summary-section">
                <div class="summary-heading">
                  <span class="block-number">02</span>
                  <h3>Contact Information</h3>
                </div>
                <div class="detail-grid">
                  <div class="detail-item">
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value"><?php echo e($application['email']); ?></div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">Mobile Number</div>
                    <div class="detail-value"><?php echo e($application['mobile']); ?></div>
                  </div>
                  <div class="detail-item full-width">
                    <div class="detail-label">Address</div>
                    <div class="detail-value"><?php echo nl2br(e($application['address']), false); ?></div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">State</div>
                    <div class="detail-value"><?php echo e($application['state']); ?></div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">District</div>
                    <div class="detail-value"><?php echo e($application['district']); ?></div>
                  </div>
                </div>
              </section>

              <!-- 03 Academic Information -->
              <section class="summary-section">
                <div class="summary-heading">
                  <span class="block-number">03</span>
                  <h3>Academic Information</h3>
                </div>
                <div class="detail-grid">
                  <div class="detail-item">
                    <div class="detail-label">10th Standard Percentage</div>
                    <div class="detail-value"><?php echo e($application['tenth_percentage']); ?>%</div>
                  </div>
                  <div class="detail-item">
                    <div class="detail-label">12th Standard Percentage</div>
                    <div class="detail-value"><?php echo e($application['twelfth_percentage']); ?>%</div>
                  </div>
                  <div class="detail-item full-width">
                    <div class="detail-label">College Name</div>
                    <div class="detail-value"><?php echo e($application['college_name']); ?></div>
                  </div>
                  <div class="detail-item full-width">
                    <div class="detail-label">Course Applied For</div>
                    <div class="detail-value"><?php echo e($application['course']); ?></div>
                  </div>
                </div>
              </section>

              <!-- 04 Declaration -->
              <section class="summary-section">
                <div class="summary-heading">
                  <span class="block-number">04</span>
                  <h3>Declaration</h3>
                </div>
                <div class="declaration-confirmed">
                  <p><?php echo e($application['declaration_text']); ?></p>
                  <span class="confirmed-tag">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    Confirmed and accepted by the applicant
                  </span>
                </div>
              </section>

            </div>

            <!-- Action Buttons (hidden automatically when printing) -->
            <div class="receipt-actions no-print">
              <button type="button" class="btn btn-primary" onclick="window.print()">
                PRINT APPLICATION
              </button>
              <a href="index.php" class="btn btn-secondary">
                BACK TO HOME
              </a>
              <a href="register.php" class="btn btn-secondary">
                BACK TO REGISTRATION
              </a>
            </div>

          </article>
        <?php endif; ?>

      </div>
    </section>
  </main>

  <!-- Footer (hidden automatically when printing) -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <span class="footer-brand">Student Admission Portal</span>
      <span class="footer-note">Academic Year 2026–27 &middot; Online Student Application &amp; Registration System</span>
    </div>
  </footer>

</body>
</html>
