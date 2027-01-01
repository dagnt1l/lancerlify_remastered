<?php

// Page title
$pageTitle = 'كلمة المرور الجديدة';

$token = $_GET['token'];

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();

// Get user informations from token
$result1 = getQuery('SELECT id, email, token FROM passwords_reset WHERE token = ? LIMIT 1;', 'assoc', true, $token);


// If there's not token in database
if (!isset($token) || empty($token) || !isset($result1)) {
    // Redirect the user to not found page
    header('location:' . BASE_URL . 'not-found.php');
    // Kill next process
    die();
}

// Reset password
if (isset($_POST['reset_password'])) {
    // User fields
    $newPassword = stringSanitizer($_POST['new_password']);
    $newPasswordConfirmation = stringSanitizer($_POST['new_password_confirmation']);

    // Check if important fields is empty
    $fieldsCleaner->isEmpty($newPassword, $newPasswordConfirmation);

    // Set minimum length
    $fieldsCleaner->minimumLength($newPassword, 8);

    // If there's errors
    if (isset($errors)) {
        // Set user fields values in user fields session
        $userFields['new_password'] = $newPassword;
        $userFields['new_password_confirmation'] = $newPasswordConfirmation;
    }

    // If the new password doesn't match with new password confirmations
    if ($newPassword != $newPasswordConfirmation) {
        // Push the value in array
        array_push($errors, 'كلمة المرور لا تطابق تأكيد كلمة المرور');
    }

    // If there's not errors
    if (!count($errors)) {
        // Clear the inpts from user fields session
        unset($userFields);

        // Get user informations
        $result2 = getQuery('SELECT id, email FROM users WHERE email = ? LIMIT 1;', 'assoc', true, $result1['email']);

        // Hash the password
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Update user password in database
        postQuery('UPDATE users SET password = ? WHERE id = ?;', true, $hashedPassword, (int) $result2['id']);

        // Delete the token from database
        postQuery('DELETE FROM passwords_reset WHERE id = ?;', true, (int) $result1['id']);

        // Push the value in array
        array_push($successes, 'تم تحديث كلمة المرور');
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- New password -->
<section class="container">
    <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) . '?token=' . $token; ?>" class="login" method="POST">
        <div class="form-heading">
            <img src="<?= BASE_URL ?>public/images/logo.svg" alt="logo" class="mx-auto mb-4 size-10" />
            <h1 class="form-title">عيّن كلمة مرور جديدة</h1>
        </div>
        <div class="form-content">
            <div class="grid gap-6">
                <div class="form-field">
                    <label for="new-password">كلمة المرور الجديدة</label>
                    <input type="password" name="new_password" id="new-password" class="form-input" required min="8" />
                </div>
                <div class="form-field">
                    <label for="new-password-confirmation">تأكيد كلمة المرور الجديدة</label>
                    <input type="password" name="new_password_confirmation" id="new-password-confirmation" class="form-input" required min="8" />
                </div>
            </div>
            <div class="*:hover:text-dimmed flex items-center justify-between *:text-sm">
                <a href="<?= BASE_URL ?>request-reset-password.php">نسيت كلمة المرور؟</a>
                <a href="<?= BASE_URL ?>register.php">إنشاء حساب</a>
            </div>
            <button name="reset_password" class="theme-primary butified">حفظ كلمة المرور</button>
        </div>
    </form>
</section>
<!-- New password -->



<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>