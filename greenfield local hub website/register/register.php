<?php
session_start();
require_once "../includes/db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $full_name = preg_replace('/\s+/', ' ', $full_name);

    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $full_phone = trim($_POST["full_phone"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");
    $terms = isset($_POST["terms"]);

    $user_role = "customer";
    $username = $email;

    if (
        $full_name === "" ||
        $email === "" ||
        $phone === "" ||
        $full_phone === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $message = "Please fill in all fields.";
        $message_type = "error";
    } elseif (!preg_match("/^[A-Za-z]+(?:[ '-][A-Za-z]+)+$/", $full_name)) {
        $message = "Enter a valid full name using first name and surname.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
        $message_type = "error";
    } elseif (!preg_match('/^\+[1-9]\d{6,14}$/', $full_phone)) {
        $message = "Enter a valid phone number with country code.";
        $message_type = "error";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/', $password)) {
        $message = "Password must be at least 8 characters and include uppercase, lowercase, a number and a symbol.";
        $message_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } elseif (!$terms) {
        $message = "Please agree to the terms of service and privacy policy.";
        $message_type = "error";
    } else {
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");

        if ($check_stmt) {
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $message = "An account with this email already exists.";
                $message_type = "error";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $insert_stmt = $conn->prepare("
                    INSERT INTO users (full_name, username, email, phone_number, password_hash, user_role)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");

                if ($insert_stmt) {
                    $insert_stmt->bind_param("ssssss", $full_name, $username, $email, $full_phone, $password_hash, $user_role);

                    if ($insert_stmt->execute()) {
                        header("Location: ../login/login.php");
                        exit;
                    } else {
                        $message = "Account could not be created. Please try again.";
                        $message_type = "error";
                    }

                    $insert_stmt->close();
                } else {
                    $message = "Database error. Please try again.";
                    $message_type = "error";
                }
            }

            $check_stmt->close();
        } else {
            $message = "Database error. Please try again.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Greenfield Local Hub | Register</title>
  <link rel="stylesheet" href="register.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.21/css/intlTelInput.css" />
  <style>
    .form-message {
      margin-top: 14px;
      margin-bottom: 14px;
      padding: 14px 16px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 15px;
      line-height: 1.5;
    }

    .form-message.error {
      background: #ffe0e0;
      color: #a40000;
      border: 2px solid #ff4d4d;
      box-shadow: 0 0 10px rgba(255, 77, 77, 0.30);
    }

    .iti {
      width: 100%;
      flex: 1;
    }

    .iti input {
      width: 100%;
      height: 54px;
      border: none;
      outline: none;
      background: transparent;
      font-size: 1rem;
      color: #222222;
      padding-right: 14px;
    }

    .iti input::placeholder {
      color: #8b8b8b;
    }

    .iti__country-list {
      color: #222222;
      border-radius: 12px;
      border: 1px solid #d8d8d4;
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar">
      <div class="logo">
        <img src="../images/logo.png" alt="Greenfield Local Hub logo" />
        <span class="logo-text">Greenfield Local Hub</span>
      </div>

      <ul class="nav-links">
        <li><a href="../home/index.html">Home</a></li>
        <li><a href="../produce/produce.html">Produce</a></li>
        <li><a href="../about/about.html">About</a></li>
        <li><a href="../contact/contact.html">Contact</a></li>
        <li><a href="../faq/faq.html">FAQ</a></li>
      </ul>

      <div class="nav-actions">
        <a href="../login/login.php" class="login-nav-btn">Log in</a>
      </div>
    </nav>
  </header>

  <main class="register-main">
    <section class="register-card">
      <div class="register-image-panel">
        <img src="../images/register-produce.jpg" alt="Local farm goods" />
      </div>

      <div class="register-form-panel">
        <div class="form-wrapper">
          <h1>Create an Account</h1>
          <p class="intro-text">
            Register to browse produce and place orders through Greenfield Local Hub.
          </p>

          <?php if ($message !== ""): ?>
            <p class="form-message <?php echo htmlspecialchars($message_type); ?>">
              <?php echo htmlspecialchars($message); ?>
            </p>
          <?php endif; ?>

          <form id="registerForm" method="POST" action="">
            <input type="hidden" name="full_phone" id="full_phone" value="<?php echo htmlspecialchars($_POST["full_phone"] ?? ""); ?>">

            <div class="form-grid">
              <div class="input-group">
                <label for="fullName">Full Name</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-regular fa-user"></i></span>
                  <input
                    type="text"
                    id="fullName"
                    name="full_name"
                    placeholder="Enter full name"
                    value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="email">Email Address</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-regular fa-envelope"></i></span>
                  <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter email address"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="phone">Phone Number</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter phone number"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                  />
                </div>
              </div>

              <div class="input-group">
                <label for="password">Password</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create password"
                  />
                  <button type="button" id="togglePassword" class="toggle-password">Show</button>
                </div>
              </div>

              <div class="input-group">
                <label for="confirmPassword">Confirm Password</label>
                <div class="input-box">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input
                    type="password"
                    id="confirmPassword"
                    name="confirm_password"
                    placeholder="Confirm password"
                  />
                  <button type="button" id="toggleConfirmPassword" class="toggle-password">Show</button>
                </div>
              </div>
            </div>

            <label class="checkbox-row">
              <input type="checkbox" id="termsCheck" name="terms" <?php echo isset($_POST["terms"]) ? "checked" : ""; ?> />
              <span>I agree to the terms of service and privacy policy.</span>
            </label>

            <button type="submit" class="register-btn">Create Account</button>

            <p class="bottom-link">
              Already have an account? <a href="../login/login.php">Log in here</a>
            </p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-top-links">
      <a href="../contact/contact.html">Contact us</a>
      <a href="../privacy/privacy.html">Privacy policy</a>
      <a href="../terms/terms.html">Terms of service</a>
      <a href="../faq/faq.html">FAQ</a>
    </div>

    <div class="footer-bottom">
      <div class="footer-item">
        <i class="fa-solid fa-phone"></i>
        <span>1223 455 7890</span>
      </div>
      <div class="footer-item">
        <i class="fa-solid fa-location-dot"></i>
        <span>19 Greenfield Lane, Countryside CF12 4JA</span>
      </div>
      <div class="footer-item">
        <i class="fa-regular fa-envelope"></i>
        <span>support@glhmail.com</span>
      </div>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.21/js/intlTelInput.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.21/js/utils.js"></script>

  <script>
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirmPassword");
    const togglePassword = document.getElementById("togglePassword");
    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
    const fullNameInput = document.getElementById("fullName");
    const phoneInput = document.getElementById("phone");
    const fullPhoneInput = document.getElementById("full_phone");
    const registerForm = document.getElementById("registerForm");

    const iti = window.intlTelInput(phoneInput, {
      initialCountry: "gb",
      preferredCountries: ["gb", "ng", "us"],
      separateDialCode: true,
      nationalMode: true,
      autoPlaceholder: "polite",
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.21/js/utils.js"
    });

    togglePassword.addEventListener("click", function () {
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        togglePassword.textContent = "Hide";
      } else {
        passwordInput.type = "password";
        togglePassword.textContent = "Show";
      }
    });

    toggleConfirmPassword.addEventListener("click", function () {
      if (confirmPasswordInput.type === "password") {
        confirmPasswordInput.type = "text";
        toggleConfirmPassword.textContent = "Hide";
      } else {
        confirmPasswordInput.type = "password";
        toggleConfirmPassword.textContent = "Show";
      }
    });

    fullNameInput.addEventListener("input", function () {
      this.value = this.value.replace(/\s{2,}/g, " ");
    });

    phoneInput.addEventListener("input", function () {
      this.value = this.value.replace(/[^\d\s()-]/g, "");
    });

    registerForm.addEventListener("submit", function () {
      fullPhoneInput.value = iti.getNumber();
    });

    window.addEventListener("load", function () {
      if (fullPhoneInput.value.trim() !== "") {
        phoneInput.value = "<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>";
      }
    });
  </script>
</body>
</html>