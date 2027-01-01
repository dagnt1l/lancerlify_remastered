<?php

// Page title
$pageTitle = 'تسجيل';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

// If the user is signed in
if (isset($userInformations)) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();

// Register
if (isset($_POST['register'])) {
    // User's fields
    $username = stringSanitizer($_POST['username']);
    $email = stringSanitizer($_POST['email']);
    $password = stringSanitizer($_POST['password']);
    $passwordConfirmation = stringSanitizer($_POST['password_confirmation']);

    // Get user's informations from database
    $result = getQuery('SELECT id, username, email FROM users WHERE username = ? OR email = ? LIMIT 1;', 'assoc', true, $username, $email);

    // Check if the important field is empty
    $fieldsCleaner->isEmpty($username, $email, $password, $passwordConfirmation);

    // Set minimum length
    $fieldsCleaner->minimumLength($username, 4);
    $fieldsCleaner->minimumLength($password, 8);

    // Set maximum length
    $fieldsCleaner->maximumLength($username, 50);
    $fieldsCleaner->maximumLength($email, 50);

    // If there's errors
    if (isset($errors)) {
        // Set the informations in user fields session
        $userFields['username'] = $username;
        $userFields['email'] = $email;
        $userFields['password'] = $password;
        $userFields['password_confirmation'] = $passwordConfirmation;
    }

    // If the email is not correct type
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Push the value in array
        array_push($errors, 'البريد الالكتروني ليس بالصيغة الصحيحة');
    }

    // If there's user with same email or username
    if (isset($result)) {
        // Push the value in array
        array_push($errors, 'اسم المستخدم او البريد الالكتروني مستخدم بالفعل');
    }

    // If the password doesn't match with password confirmation
    if ($password != $passwordConfirmation) {
        // Push the value in array
        array_push($errors, 'كلمة المرور و تحققها غير متطابقين');
    }

    // If there's not errors
    if (!count($errors)) {
        // Set user fields session empty
        unset($userFields);

        // Start hashing the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Send user's informations in database
        postQuery('INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, ?)', true, $username, $email, $hashedPassword, $currentDate);

        // Get user informations from database
        $result = getQuery('SELECT id, full_name, username, email, bio, avatar, role FROM users WHERE username = ? OR email = ? LIMIT 1;', 'assoc', true, $username, $email);

        // Set user's infromations inside user informations session
        $_SESSION['user_informations']['id'] = $result['id'];
        $_SESSION['user_informations']['full_name'] = $result['full_name'];
        $_SESSION['user_informations']['username'] = $result['username'];
        $_SESSION['user_informations']['email'] = $result['email'];
        $_SESSION['user_informations']['bio'] = $result['bio'];
        $_SESSION['user_informations']['avatar'] = $result['avatar'];
        $_SESSION['user_informations']['role'] = $result['role'];

        // Redirect the user to main page
        header('location: index.php');
        // Kill next proccess
        die();
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Register -->
<section class="container">
    <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" class="login" method="POST">
        <div class="form-heading">
            <img src="<?php echo BASE_URL; ?>public/images/logo.svg" alt="logo" class="mx-auto mb-4 size-10" />
            <h1 class="form-title">أنشئ حسابك مجانًا</h1>
        </div>
        <div class="form-content">
            <div class="grid gap-6">
                <div class="form-field">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" name="username" id="username" class="form-input" required min="4" />
                </div>
                <div class="form-field">
                    <label for="email">البريد الالكتروني</label>
                    <input type="email" name="email" id="email" class="form-input" required />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-field">
                        <label for="password">كلمة المرور</label>
                        <input type="password" name="password" id="password" class="form-input" required min="8" />
                        <button class="password-toggler" data-target="#password"></button>
                    </div>
                    <div class="form-field">
                        <label for="password-confirmation">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" id="password-confirmation" class="form-input" required min="8" />
                        <button class="password-toggler" data-target="#password-confirmation"></button>
                    </div>
                </div>
            </div>
            <div class="*:hover:text-dimmed flex items-center justify-between *:text-sm">
                <a href="<?= BASE_URL ?>terms-of-use.php">الشروط و الاحكام<a>
                <a href="<?= BASE_URL ?>auth/login.php">تسجيل الدخول</a>
            </div>
            <button name="register" class="theme-primary butified">انشاء الحساب</button>
        </div>
    </form>
</section>
<!-- Register -->


<!-- Current page scripts -->
 <script src="<?= BASE_URL ?>src/js/password-toggler.js"></script>
<!-- Current page scripts -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>