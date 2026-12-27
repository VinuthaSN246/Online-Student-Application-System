<?php
/**
 * =========================================================================
 * ONLINE STUDENT APPLICATION AND REGISTRATION SYSTEM
 * File: process.php (Server-Side Form Processing & Validation)
 * =========================================================================
 * Responsibilities:
 *  1. Verify that the request method is HTTP POST.
 *  2. Safely read and trim all submitted form fields.
 *  3. Validate every field on the server (authoritative validation).
 *  4. Display clear errors if validation fails.
 *  5. Generate a unique application reference number on success.
 *  6. Store validated data in $_SESSION and redirect to result.php (PRG).
 */

session_start();

// Helper function to safely escape text output using UTF-8 encoding.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// -------------------------------------------------------------------------
// 1. VERIFY REQUEST METHOD IS POST
// -------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// -------------------------------------------------------------------------
// 2. ALLOWED VALUES (WHITELISTS FOR SERVER-SIDE VALIDATION)
// -------------------------------------------------------------------------
$allowedGenders = ['Male', 'Female', 'Other'];

$allowedStates = [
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

$allowedCourses = [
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

$declarationText = 'I hereby declare that the information provided above is true and correct to the best of my knowledge.';

// -------------------------------------------------------------------------
// 3. SAFELY READ AND TRIM POST VALUES
// -------------------------------------------------------------------------
$fullName = isset($_POST['full_name']) ? trim((string) $_POST['full_name']) : '';
$dob = isset($_POST['dob']) ? trim((string) $_POST['dob']) : '';
$gender = isset($_POST['gender']) ? trim((string) $_POST['gender']) : '';
$email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
$mobile = isset($_POST['mobile']) ? trim((string) $_POST['mobile']) : '';
$address = isset($_POST['address']) ? trim((string) $_POST['address']) : '';
$state = isset($_POST['state']) ? trim((string) $_POST['state']) : '';
$district = isset($_POST['district']) ? trim((string) $_POST['district']) : '';
$tenthRaw = isset($_POST['tenth_percentage']) ? trim((string) $_POST['tenth_percentage']) : '';
$twelfthRaw = isset($_POST['twelfth_percentage']) ? trim((string) $_POST['twelfth_percentage']) : '';
$collegeName = isset($_POST['college_name']) ? trim((string) $_POST['college_name']) : '';
$course = isset($_POST['course']) ? trim((string) $_POST['course']) : '';
$declarationAccepted = isset($_POST['declaration']) && $_POST['declaration'] === 'yes';

// -------------------------------------------------------------------------
// 4. SERVER-SIDE VALIDATION
// -------------------------------------------------------------------------
$errors = [];

// 4.1 Full Name
if ($fullName === '') {
    $errors[] = 'Full Name is required.';
} elseif (mb_strlen($fullName) < 3) {
    $errors[] = 'Full Name must be at least 3 characters long.';
} elseif (!preg_match("/^[A-Za-z\s.'-]+$/", $fullName)) {
    $errors[] = 'Full Name may only contain letters, spaces, dots, hyphens, and apostrophes.';
}

// 4.2 Date of Birth (must be valid YYYY-MM-DD and not a future date)
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    $dobObject = DateTime::createFromFormat('Y-m-d', $dob);
    $dateErrors = DateTime::getLastErrors();
    $isValidDate = $dobObject !== false
        && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
        && $dobObject->format('Y-m-d') === $dob;

    if (!$isValidDate) {
        $errors[] = 'Please provide a valid Date of Birth.';
    } else {
        $today = new DateTime('today');
        $dobObject->setTime(0, 0, 0);
        if ($dobObject > $today) {
            $errors[] = 'Date of Birth cannot be a future date.';
        }
    }
}

// 4.3 Gender (strict whitelist check)
if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid Gender option.';
}

// 4.4 Email Address (PHP built-in filter_var)
if ($email === '') {
    $errors[] = 'Email Address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid Email Address.';
}

// 4.5 Mobile Number (10-digit Indian mobile number starting with 6, 7, 8, or 9)
if ($mobile === '') {
    $errors[] = 'Mobile Number is required.';
} elseif (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
    $errors[] = 'Mobile Number must be a valid 10-digit Indian number starting with 6, 7, 8, or 9.';
}

// 4.6 Address
if ($address === '') {
    $errors[] = 'Address is required.';
}

// 4.7 State
if ($state === '' || !in_array($state, $allowedStates, true)) {
    $errors[] = 'Please select a valid State.';
}

// 4.8 District
if ($district === '') {
    $errors[] = 'District is required.';
}

// 4.9 10th Standard Percentage
$tenthPercentage = null;
if ($tenthRaw === '') {
    $errors[] = '10th Standard Percentage is required.';
} elseif (!is_numeric($tenthRaw)) {
    $errors[] = '10th Standard Percentage must be a valid number.';
} else {
    $tenthPercentage = (float) $tenthRaw;
    if ($tenthPercentage < 0 || $tenthPercentage > 100) {
        $errors[] = '10th Standard Percentage must be between 0 and 100.';
    }
}

// 4.10 12th Standard Percentage
$twelfthPercentage = null;
if ($twelfthRaw === '') {
    $errors[] = '12th Standard Percentage is required.';
} elseif (!is_numeric($twelfthRaw)) {
    $errors[] = '12th Standard Percentage must be a valid number.';
} else {
    $twelfthPercentage = (float) $twelfthRaw;
    if ($twelfthPercentage < 0 || $twelfthPercentage > 100) {
        $errors[] = '12th Standard Percentage must be between 0 and 100.';
    }
}

// 4.11 College Name
if ($collegeName === '') {
    $errors[] = 'College Name is required.';
}

// 4.12 Course Applied For (strict whitelist check)
if ($course === '' || !in_array($course, $allowedCourses, true)) {
    $errors[] = 'Please select a valid Course.';
}

// 4.13 Declaration Checkbox
if (!$declarationAccepted) {
    $errors[] = 'You must confirm the declaration before submitting your application.';
}

// -------------------------------------------------------------------------
// 5. HANDLE VALIDATION FAILURE (DISPLAY CLEAR ERRORS)
// -------------------------------------------------------------------------
if (!empty($errors)) {
    http_response_code(422);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Validation Errors | Student Admission Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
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
        <div class="status-card text-left">
          <div class="status-icon-circle" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8" x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
          </div>
          <h1 style="text-align:center;">Please Review Your Application</h1>
          <p class="lead" style="text-align:center;">
            We could not process your submission because the following validation error(s) occurred:
          </p>

          <div class="alert-error" role="alert">
            <h3>Validation Issues Found (<?php echo count($errors); ?>)</h3>
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="status-card-actions">
            <a href="register.php" class="btn btn-primary">BACK TO REGISTRATION</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span class="footer-brand">Student Admission Portal</span>
      <span class="footer-note">Academic Year 2026–27 &middot; Online Student Application &amp; Registration System</span>
    </div>
  </footer>
</body>
</html>
    <?php
    exit;
}

// -------------------------------------------------------------------------
// 6. GENERATE UNIQUE APPLICATION REFERENCE NUMBER & STORE IN SESSION
// -------------------------------------------------------------------------
// Format: APP-2026-XXXXXXXX (8 random uppercase hexadecimal characters)
$referenceNumber = 'APP-2026-' . strtoupper(bin2hex(random_bytes(4)));

// Format the submitted values cleanly and save them inside PHP session.
// Note: No database, email, or file storage is used.
$_SESSION['application_data'] = [
    'reference_no' => $referenceNumber,
    'status' => 'SUBMITTED',
    'submitted_at' => date('d M Y, h:i A'),
    'full_name' => $fullName,
    'dob' => $dob,
    'gender' => $gender,
    'email' => $email,
    'mobile' => $mobile,
    'address' => $address,
    'state' => $state,
    'district' => $district,
    'tenth_percentage' => number_format($tenthPercentage, 2, '.', ''),
    'twelfth_percentage' => number_format($twelfthPercentage, 2, '.', ''),
    'college_name' => $collegeName,
    'course' => $course,
    'declaration_text' => $declarationText,
    'declaration_confirmed' => true,
];

// Regenerate session ID to reduce session fixation risk.
session_regenerate_id(true);

// -------------------------------------------------------------------------
// 7. POST / REDIRECT / GET (PRG) PATTERN
// -------------------------------------------------------------------------
header('Location: result.php');
exit;
