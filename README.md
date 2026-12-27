# Online Student Application and Registration System

A premium, responsive **College Admission Portal** built with **HTML5**, **CSS3**, **Vanilla JavaScript**, **jQuery**, and **PHP 8** (no frontend frameworks and no database required).

It includes a dedicated **Home page** (`index.php`), a separate **Registration page** (`register.php`), authoritative **PHP POST processing** (`process.php`), and a printable **Application Acknowledgement page** (`result.php`).

---

## Technologies Used

- **HTML5** — Semantic markup, accessible labels, input types, and inline SVG academic graphics.
- **CSS3** — CSS custom properties, Flexbox/Grid layouts, responsive media queries, smooth scrolling, and clean print styles.
- **Vanilla JavaScript** — Date handling, regex helpers, and `window.print()`.
- **jQuery 3.7.1 (Official CDN)** — Interactive FAQ accordion, contact enquiry front-end validation, real-time registration validation, progress tracking, and smooth anchor scrolling.
- **PHP 8** — HTTP POST processing, strict server-side validation, `filter_var()`, regex validation, `random_bytes()` reference number generation, PHP sessions, PRG redirection, and `htmlspecialchars()` output escaping.
- **Google Fonts** — *Playfair Display* (headings) and *Poppins* (body text and controls).

---

## Key Features

### Home Page (`index.php`)
- Consistent navigation bar: **Home**, **About**, **Courses**, **FAQ**, **Contact**, and **Apply Now**.
- Split hero section with headline *"Your Future Begins With the Right Education."*, inline SVG academic illustration, **Apply Now** (`register.php`), and **Explore Courses** (`#courses`).
- **Admission Highlights** (Simple Process, Multiple Courses, Easy Registration, Acknowledgement).
- **About Section** introducing the institution along with **Vision** and **Mission**.
- **Courses Offered** showcasing **B.E.**, **BCA**, **BBA**, and **B.Com** with short descriptions and **Apply Now** links.
- **How It Works** 4-step process guide.
- **Interactive FAQ Accordion** powered by jQuery.
- **Contact Section** with placeholder address, email, phone, and a demo enquiry form with front-end validation (explicitly notes that no enquiry is sent or stored).
- Multi-column **Footer** with quick links, contact details, copyright, and **Back to Top** link.

### Registration Page (`register.php`)
- Separate page containing the complete **13-field** student application form organized into 4 sections (`01 Personal`, `02 Contact`, `03 Academics`, `04 Declaration`).
- Visual progress indicator tracking section completion live.
- Real-time jQuery inline validation (no browser `alert()` popups) plus **Back to Home** link.
- Submits via `method="POST" action="process.php"`.

### Server-Side Processing (`process.php`)
- Verifies HTTP `POST` (redirects non-POST requests to `register.php`).
- Authoritative PHP 8 validation for all 13 fields (including whitelists for gender, state, and course).
- Styled error page (`HTTP 422`) listing any validation errors with a **Back to Registration** link.
- Generates unique reference number (`APP-2026-XXXXXXXX`), stores validated data in `$_SESSION`, regenerates session ID, and redirects to `result.php` (POST/Redirect/GET).

### Acknowledgement Page (`result.php`)
- Session-protected (direct access without a valid submission shows a friendly message and **Back to Registration** link).
- Displays unique reference number, `SUBMITTED` status, selected course, all submitted student details, and declaration confirmation.
- Escapes all user-submitted output via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Includes **PRINT APPLICATION** (`window.print()`), **BACK TO HOME** (`index.php`), and **BACK TO REGISTRATION** (`register.php`) buttons.
- Print CSS automatically hides header navigation, footer, and action buttons.

---

## Project Structure

```text
Assignment2_OnlineApplication/
│
├── index.php      # Dedicated College Admission Portal Home page
├── register.php   # Separate 4-section, 13-field student registration form
├── process.php    # Server-side PHP POST validation, reference ID & PRG redirect
├── result.php     # Printable application acknowledgement receipt
├── style.css      # Shared theme stylesheet, Home styles, responsive & print CSS
├── script.js      # jQuery FAQ accordion, enquiry demo & registration validation
└── README.md      # Setup instructions and testing guide
```

---

## Running Locally with XAMPP

1. Copy the `Assignment2_OnlineApplication` folder to:
   ```text
   C:\xampp\htdocs\Assignment2_OnlineApplication\
   ```
2. Open the **XAMPP Control Panel** and start **Apache**. *(MySQL is not required.)*
3. Visit:
   ```text
   http://localhost/Assignment2_OnlineApplication/
   ```

> **Note:** PHP scripts cannot run via VS Code Live Server or GitHub Pages. A PHP-enabled server such as XAMPP (Apache + PHP 8+) is required.

---

## Testing Checklist

1. **Home Page:** Confirm hero, SVG illustration, highlights, About (Vision & Mission), Courses (`B.E.`, `BCA`, `BBA`, `B.Com`), How It Works, FAQ accordion, Contact section, and Footer render correctly.
2. **FAQ & Enquiry Demo:** Click FAQ items to verify smooth jQuery slide open/close. Submit the Contact enquiry form empty (shows inline errors) and filled (shows honest front-end-only validation notice).
3. **Navigation:** Test **Home** (`index.php`), **About** / **Courses** / **FAQ** / **Contact** anchor scrolling, and **Apply Now** (`register.php`).
4. **Registration Validation (`register.php`):** Verify all 13 fields exist; test empty submit, short name, future DOB, invalid email, mobile starting with `5`, percentages outside `0–100`, and unchecked declaration.
5. **Server-Side Validation (`process.php`):** Disable JavaScript in DevTools and submit invalid data to confirm `process.php` displays clear server-side errors. Open `process.php` directly via GET to confirm redirect to `register.php`.
6. **Valid Submission & Receipt (`result.php`):** Submit valid details, confirm redirect to `result.php`, verify `APP-2026-XXXXXXXX` reference number, all submitted details, **Print Application** preview, **Back to Home**, and **Back to Registration**.
7. **Direct-Access Guard:** Open `result.php` in a new incognito window and confirm it handles direct access safely.
8. **Responsive Layout:** Resize browser or use mobile DevTools view on both `index.php` and `register.php`.
