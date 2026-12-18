<?php
session_start();

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$_SESSION['captcha_a'] = random_int(1, 9);
$_SESSION['captcha_b'] = random_int(1, 9);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title> Student Registration Portal</title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

</head>

<body>

 
<!-- NAVBAR -->

<header class="topbar">

    <a href="#" class="brand">

       <span class="brand-mark brand-logo">
    <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
        <path d="M5 17 L32 7 L59 17 L32 27 Z" fill="#D9AD55"/>
        <path d="M14 21 V31 Q32 43 50 31 V21"
              fill="none" stroke="#D9AD55" stroke-width="3"/>
        <path d="M57 18 V32" stroke="#D9AD55" stroke-width="2.5"/>
        <text x="32" y="48" text-anchor="middle"
              font-size="23" font-weight="800"
              fill="#FFFFFF" font-family="Arial">S</text>
        <path d="M12 53 Q22 49 32 55 Q42 49 52 53"
              fill="none" stroke="#D9AD55" stroke-width="2.5"/>
    </svg>
</span>

        <span>
            STUDENT
            <small>REGISTRATION PORTAL</small>
        </span>

    </a>

    <!-- Hamburger Button -->
    <button class="menu-toggle" id="menuToggle"
        aria-label="Open navigation menu"
        aria-expanded="false"
        type="button">
        ☰
    </button>

    <nav id="navMenu">

        <a href="#about">About</a>

        <a href="#process">Admission Process</a>

        <a href="login.php">Student Login</a>

        <a href="#registration" class="nav-cta">
            Apply Now ↗
        </a>

    </nav>

</header>



<!-- HERO SECTION -->

<section class="hero" id="about">

    <div class="hero-content">

        <div class="eyebrow">
            <span></span>
            ADMISSIONS OPEN · 2026-27
        </div>

          <h1>
        Every student's journey
         starts with <em>one step.</em>
         </h1> 

        <p>
            Take the first step toward a brighter future.
            Complete your application with our simple and
            secure online student registration portal.
        </p>

        <a href="#registration" class="hero-button">
            Start Your Application →
        </a>

        <div class="hero-meta">

            <div>
                <strong>01</strong>
                <span>Complete Form</span>
            </div>

            <i></i>

            <div>
                <strong>02</strong>
                <span>Upload Documents</span>
            </div>

            <i></i>

            <div>
                <strong>03</strong>
                <span>Get Registered</span>
            </div>

        </div>

    </div>


    <div class="hero-art">

        <div class="art-orbit orbit-one"></div>

        <div class="art-orbit orbit-two"></div>

        <div class="art-card">

            <div class="art-top">
                <span>NU</span>
                <span>EST. 1998</span>
            </div>

            <div class="art-symbol">N</div>

            <div class="art-bottom">

                <b>LEARN. LEAD. INSPIRE.</b>

                <span>
                    THE NEXT CHAPTER IS YOURS.
                </span>

            </div>

        </div>

        <div class="float-note">

            <span class="note-icon">✦</span>

            <div>
                <b>Shape Your Future</b>
                <small>One step at a time</small>
            </div>

        </div>

        <div class="float-stamp">
            ADMISSIONS
            <br>
            2026 / 27
        </div>

    </div>

</section>


<!-- ADMISSION PROCESS -->

<section class="process-strip" id="process">

    <div>
        <span class="strip-number">01</span>

        <div>
            <b>Fill In Your Details</b>
            <small>Personal & Academic Profile</small>
        </div>
    </div>

    <div>
        <span class="strip-number">02</span>

        <div>
            <b>Upload Documents</b>
            <small>Attach Required Files</small>
        </div>
    </div>

    <div>
        <span class="strip-number">03</span>

        <div>
            <b>Submit Application</b>
            <small>Review And Send Securely</small>
        </div>
    </div>

</section>


<!-- REGISTRATION SECTION -->

<section class="form-section" id="registration">

    <div class="section-heading">

        <div>

            <div class="eyebrow dark">
                <span></span>
                ONLINE APPLICATION
            </div>

            <h2>Student Registration</h2>

            <p>
                Let's get to know you. Fill out all required
                fields to complete your application.
            </p>

        </div>

        <div class="required-note">
            <span>*</span> Required Fields
        </div>

    </div>


    <div class="form-layout">


        <!-- SIDEBAR -->

        <aside class="form-sidebar">

            <div class="sidebar-label">
                APPLICATION FORM
            </div>

            <div class="side-step active">
                <span>01</span>

                <div>
                    <b>Personal Details</b>
                    <small>Basic Information</small>
                </div>
            </div>

            <div class="side-step">
                <span>02</span>

                <div>
                    <b>Contact Details</b>
                    <small>How To Reach You</small>
                </div>
            </div>

            <div class="side-step">
                <span>03</span>

                <div>
                    <b>Guardian Details</b>
                    <small>Parent Information</small>
                </div>
            </div>

            <div class="side-step">
                <span>04</span>

                <div>
                    <b>Academic Details</b>
                    <small>Your Education</small>
                </div>
            </div>

            <div class="side-step">
                <span>05</span>

                <div>
                    <b>Documents</b>
                    <small>Upload Your Files</small>
                </div>
            </div>

            <div class="side-step">
                <span>06</span>

                <div>
                    <b>Account & Submit</b>
                    <small>Secure Your Account</small>
                </div>
            </div>

            <div class="sidebar-help">

                <span>✳</span>

                <b>Need Assistance?</b>

                <small>
                    Contact the admission office for help
                    with your application.
                </small>

                <a href="mailto:admissions@nova.edu">
                    Get In Touch ↗
                </a>

            </div>

        </aside>


        <!-- REGISTRATION FORM -->

        <form
            class="registration-form"
            action="process.php"
            method="POST"
            enctype="multipart/form-data"
            id="studentForm"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <!-- HONEYPOT -->
            <input
                type="text"
                name="website"
                class="hp-field"
                tabindex="-1"
                autocomplete="off"
            >


            <!-- STEP 1 -->

            <div class="form-panel active-panel" data-panel="0">

                <div class="panel-heading">

                    <span class="panel-icon">01</span>

                    <div>
                        <h3>Personal Information</h3>

                        <p>
                            Tell us a little about yourself.
                        </p>
                    </div>

                </div>


                <div class="field-grid">

                    <label>
                        First Name <span>*</span>

                        <input
                            type="text"
                            name="first_name"
                            placeholder="Enter first name"
                            maxlength="60"
                            required
                        >
                    </label>


                    <label>
                        Last Name <span>*</span>

                        <input
                            type="text"
                            name="last_name"
                            placeholder="Enter last name"
                            maxlength="60"
                            required
                        >
                    </label>


                    <label>
                        Date Of Birth <span>*</span>

                        <input
                            type="date"
                            name="dob"
                            max="<?= date('Y-m-d') ?>"
                            required
                        >
                    </label>


                    <label>
                        Gender <span>*</span>

                        <select name="gender" required>

                            <option value="">Select Gender</option>

                            <option>Male</option>

                            <option>Female</option>

                            <option>Other</option>

                        </select>
                    </label>


                    <label>
                        CNIC / B-Form Number <span>*</span>

                        <input
                            type="text"
                            name="cnic"
                            placeholder="12345-1234567-1"
                            pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
                            required
                        >
                    </label>


                    <label>
                        Nationality

                        <input
                            type="text"
                            name="nationality"
                            placeholder="Pakistani"
                        >
                    </label>


                    <label>
                        Religion

                        <input
                            type="text"
                            name="religion"
                            placeholder="Enter religion"
                        >
                    </label>


                    <label>
                        Profile Picture <span>*</span>

                        <input
                            type="file"
                            name="profile_picture"
                            accept=".jpg,.jpeg,.png"
                            required
                        >
                    </label>

                </div>

            </div>


            <!-- STEP 2 -->

            <div class="form-panel" data-panel="1">

                <div class="panel-heading">

                    <span class="panel-icon">02</span>

                    <div>
                        <h3>Contact Information</h3>

                        <p>
                            Share your active contact details.
                        </p>
                    </div>

                </div>


                <div class="field-grid">

                    <label class="full">
                        Email Address <span>*</span>

                        <input
                            type="email"
                            name="email"
                            placeholder="example@gmail.com"
                            required
                        >
                    </label>


                    <label>
                        Phone Number <span>*</span>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="+92 300 1234567"
                            pattern="[0-9+() -]{7,20}"
                            required
                        >
                    </label>


                    <label>
                        WhatsApp Number

                        <input
                            type="tel"
                            name="whatsapp"
                            placeholder="+92 300 1234567"
                        >
                    </label>


                    <label class="full">
                        Current Address <span>*</span>

                        <textarea
                            name="current_address"
                            placeholder="Enter current address"
                            required
                        ></textarea>
                    </label>


                    <label>
                        City <span>*</span>

                        <input
                            type="text"
                            name="city"
                            placeholder="Enter city"
                            required
                        >
                    </label>


                    <label>
                        Province <span>*</span>

                        <select name="province" required>

                            <option value="">Select Province</option>

                            <option>Punjab</option>

                            <option>Sindh</option>

                            <option>Khyber Pakhtunkhwa</option>

                            <option>Balochistan</option>

                            <option>Islamabad Capital Territory</option>

                            <option>Gilgit-Baltistan</option>

                            <option>Azad Jammu & Kashmir</option>

                            <option>Other</option>

                        </select>
                    </label>


                    <label>
                        Postal Code

                        <input
                            type="text"
                            name="postal_code"
                            placeholder="54000"
                        >
                    </label>


                    <label class="full">
                        Permanent Address <span>*</span>

                        <textarea
                            name="permanent_address"
                            id="permanentAddress"
                            placeholder="Enter permanent address"
                            required
                        ></textarea>
                    </label>

                </div>


                <label class="check-line">

                    <input
                        type="checkbox"
                        id="sameAddress"
                    >

                    Permanent address is same as current address

                </label>

            </div>


            <!-- STEP 3 -->

            <div class="form-panel" data-panel="2">

                <div class="panel-heading">

                    <span class="panel-icon">03</span>

                    <div>
                        <h3>Guardian Information</h3>

                        <p>
                            Provide your parent or guardian details.
                        </p>
                    </div>

                </div>


                <div class="field-grid">

                    <label>
                        Father's / Guardian's Name <span>*</span>

                        <input
                            type="text"
                            name="guardian_name"
                            placeholder="Full name"
                            required
                        >
                    </label>


                    <label>
                        Relationship <span>*</span>

                        <select name="guardian_relation" required>

                            <option value="">Select Relationship</option>

                            <option>Father</option>

                            <option>Mother</option>

                            <option>Guardian</option>

                        </select>
                    </label>


                    <label>
                        Occupation

                        <input
                            type="text"
                            name="guardian_occupation"
                            placeholder="Father's occupation"
                        >
                    </label>


                    <label>
                        Guardian Phone <span>*</span>

                        <input
                            type="tel"
                            name="guardian_phone"
                            placeholder="+92 300 1234567"
                            required
                        >
                    </label>


                    <label class="full">
                        Emergency Contact Number <span>*</span>

                        <input
                            type="tel"
                            name="emergency_phone"
                            placeholder="Emergency contact"
                            required
                        >
                    </label>

                </div>

            </div>


             
<!-- STEP 4: ACADEMIC INFORMATION -->

<div class="form-panel" data-panel="3">

    <div class="panel-heading">
        <span class="panel-icon">04</span>
        <div>
            <h3>Academic Information</h3>
            <p>Tell us about your educational background.</p>
        </div>
    </div>

    <div class="field-grid">

        <label>
            Institute Type <span>*</span>
            <select name="institute_type" required>
                <option value="">Select Institute</option>
                <option>School</option>
                <option>College</option>
                <option>University</option>
                <option>Academy</option>
                <option>Technical Institute</option>
                <option>Other</option>
            </select>
        </label>

        <label>
            Education Level <span>*</span>
            <select name="education_level" required>
                <option value="">Select Level</option>
                <option>Primary</option>
                <option>Middle</option>
                <option>Matric</option>
                <option>Intermediate</option>
                <option>Diploma</option>
                <option>Bachelor's</option>
                <option>Master's</option>
                <option>Other</option>
            </select>
        </label>

        <label class="full">
            Previous Institute Name <span>*</span>
            <input type="text" name="previous_institute"
                   placeholder="Enter previous institute name" required>
        </label>

        <label class="full">
            Current Institute Name
            <input type="text" name="current_institute"
                   placeholder="Enter current institute name">
        </label>

        <label>
            Last Qualification <span>*</span>
            <select name="qualification" required>
                <option value="">Select Qualification</option>
                <option>Primary</option>
                <option>Middle</option>
                <option>Matric</option>
                <option>FA</option>
                <option>FSC</option>
                <option>ICS</option>
                <option>ICOM</option>
                <option>DAE</option>
                <option>Bachelor's</option>
                <option>Master's</option>
                <option>Other</option>
            </select>
        </label>

        <label>
            Marks / Percentage / CGPA <span>*</span>
            <input type="text" name="result"
                   placeholder="e.g. 85% or 3.5 CGPA" required>
        </label>

        <label class="full">
            Class / Course / Program <span>*</span>
            <input type="text" name="program"
                   placeholder="e.g. Class 9, FSC, BSCS, DAE" required>
        </label>

        <label>
            Preferred Shift
            <select name="shift">
                <option value="">Select Shift</option>
                <option>Morning</option>
                <option>Evening</option>
                <option>Night</option>
                <option>Weekend</option>
            </select>
        </label>

        <label>
            Admission Session
            <select name="session">
                <option>2026-2027</option>
                <option>2027-2028</option>
                <option>2028-2029</option>
            </select>
        </label>

    </div>
</div>

            <!-- STEP 5 -->

            <div class="form-panel" data-panel="4">

                <div class="panel-heading">

                    <span class="panel-icon">05</span>

                    <div>
                        <h3>Document Uploads</h3>

                        <p>
                            Upload clear copies of your documents.
                            Maximum 3 MB per file.
                        </p>
                    </div>

                </div>


                <div class="upload-grid">

                    <label class="upload-box">

                        <span class="upload-symbol">↥</span>

                        <b>Previous Result / Degree</b>

                        <small>PDF, JPG or PNG · Required</small>

                        <input
                            type="file"
                            name="academic_document"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >

                    </label>


                    <label class="upload-box">

                        <span class="upload-symbol">▤</span>

                        <b>CNIC / B-Form Copy</b>

                        <small>PDF, JPG or PNG · Required</small>

                        <input
                            type="file"
                            name="cnic_document"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >

                    </label>

                </div>


                <div class="upload-tip">

                    ✦ Make sure all document details are
                    clearly visible before uploading.

                </div>

            </div>


            <!-- STEP 6 -->

            <div class="form-panel" data-panel="5">

                <div class="panel-heading">

                    <span class="panel-icon">06</span>

                    <div>
                        <h3>Account Security & Submission</h3>

                        <p>
                            Create your student portal account.
                        </p>
                    </div>

                </div>


                <div class="field-grid">

                    <label>
                        Username <span>*</span>

                        <input
                            type="text"
                            name="username"
                            minlength="4"
                            maxlength="30"
                            pattern="[A-Za-z0-9_]+"
                            placeholder="Choose username"
                            required
                        >
                    </label>


                    <label>
                        Password <span>*</span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            minlength="8"
                            placeholder="Minimum 8 characters"
                            required
                        >
                    </label>


                    <label class="full">
                        Confirm Password <span>*</span>

                        <input
                            type="password"
                            name="confirm_password"
                            id="confirmPassword"
                            minlength="8"
                            placeholder="Confirm password"
                            required
                        >

                        <small id="passwordMessage"></small>

                    </label>

                </div>


                <div class="security-note">

                    <span>♢</span>

                    <div>
                        <b>Your Information Is Protected</b>

                        <small>
                            Your password will be securely hashed
                            before being saved.
                        </small>
                    </div>

                </div>


                <!-- CAPTCHA -->

                <div class="captcha-card">

                    <label class="check-line">

                        <input
                            type="checkbox"
                            name="robot_check"
                            value="yes"
                            required
                        >

                        I am not a robot *

                    </label>


                    <div class="math-captcha">

                        <span>
                            Security Check:

                            <?= $_SESSION['captcha_a'] ?>

                            +

                            <?= $_SESSION['captcha_b'] ?>

                            = ?
                        </span>

                        <input
                            type="number"
                            name="captcha_answer"
                            placeholder="Answer"
                            required
                        >

                    </div>

                </div>


                <!-- TERMS -->

                <label class="terms-line">

                    <input
                        type="checkbox"
                        name="terms"
                        value="yes"
                        required
                    >

                    I agree to the

                    <a href="terms.php" target="_blank">
                        Terms & Conditions
                    </a>

                    and confirm that my information is correct.

                </label>


                <div class="review-note">

                    Please review all information before submitting
                    your application.

                </div>

            </div>


            <!-- FORM BUTTONS -->

            <div class="form-actions">

                <button
                    type="button"
                    class="btn-back"
                    id="prevBtn"
                    disabled
                >
                    ← Previous
                </button>


                <div class="action-right">

                    <button
                        type="reset"
                        class="btn-reset"
                    >
                        Reset Form
                    </button>


                    <button
                        type="button"
                        class="btn-next"
                        id="nextBtn"
                    >
                        Continue →
                    </button>


                    <button
                        type="submit"
                        class="btn-submit"
                        id="submitBtn"
                        hidden
                    >
                        Submit Application ↗
                    </button>

                </div>

            </div>


            <!-- PROGRESS BAR -->

            <div class="progress-footer">

                <span id="stepText">
                    Step 1 of 6
                </span>

                <div class="progress-track">

                    <span id="progressBar"></span>

                </div>

                <span id="progressPercent">17%</span>

            </div>

        </form>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <a href="#" class="brand footer-brand">

    <span class="brand-mark brand-logo">
    <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
        <path d="M5 17 L32 7 L59 17 L32 27 Z" fill="#D9AD55"/>
        <path d="M14 21 V31 Q32 43 50 31 V21"
              fill="none" stroke="#D9AD55" stroke-width="3"/>
        <path d="M57 18 V32" stroke="#D9AD55" stroke-width="2.5"/>
        <text x="32" y="48" text-anchor="middle"
              font-size="23" font-weight="800"
              fill="#FFFFFF" font-family="Arial">S</text>
        <path d="M12 53 Q22 49 32 55 Q42 49 52 53"
              fill="none" stroke="#D9AD55" stroke-width="2.5"/>
    </svg>
</span>

        <span>
            STUDENT
            <small>REGISTRATION PORTAL</small>
        </span>

    </a>

    <p>
        Building futures through knowledge,
        innovation and opportunity.
    </p>

    <span>
        © 2026 Nova University. All rights reserved.
    </span>

</footer>


<script src="assets/js/script.js"></script>

</body>
</html>
