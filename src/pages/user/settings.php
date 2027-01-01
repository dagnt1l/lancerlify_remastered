<?php

// Page title
$pageTitle = 'الاعدادات';

// Require other files
require_once __DIR__ . '/../../templates/header.php';
require_once __DIR__ . '/../../Classes/FieldsCleaner.php';
require_once __DIR__ . '/../../Classes/FileCleaner.php';

// If the user is not signed in
if (!isset($userInformations)) {
    // Redirect the user to not found page
    header('location: not-found.php');
    // Kill next process
    die();
}

// Fields cleaner
$fieldsCleaner = new FieldsCleaner();
$fileCleaner = new FileCleaner();

// Get user informations from database
$result = getQuery('SELECT full_name, username, email, password, bio, avatar, back_img FROM users WHERE id = ? LIMIT 1;', 'assoc', true, (int) $userInformations['id']);

// User fields session
$userFields['password'] = '';

// Update back image
if (isset($_POST['update_back_img'])) {
    // User fields
    $backImg = $_FILES['back_img'];

    // Check if important fields is empty
    $fieldsCleaner->isEmpty($backImg['tmp_name']);

    // If there's not errors
    if (!count($errors)) {
        // If back image not default back image
        $filePath = dirname(__DIR__, 3) . '/public/' . $result['back_img'];

        if (is_file($filePath)) {
            unlink($filePath);
        }

        $fileCleaner->checkDir(BASE_URL . 'public/uploads/back_imgs');
        $fileCleaner->checkFileType($backImg);
        $fileCleaner->checkFileSize($backImg);
        $fileCleaner->uploadFile($backImg, 'back_imgs', $result['username'] . '_back_img' . preg_replace('/image\//i', '.', $backImg['type']));
        $backImgDir = $fileCleaner->returnFileDir();

        // Update back image in database
        postQuery('UPDATE users SET back_img = ? WHERE id = ?;', true, $backImgDir, (int) $userInformations['id']);

        // Push the value in array
        array_push($successes, 'تم تحديث الصورة الخلفية بنجاح');
    }
}

// Update back image
if (isset($_POST['update_avatar'])) {
    // User fields
    $avatar = $_FILES['avatar'];

    // Check if important fields is empty
    $fieldsCleaner->isEmpty($avatar['tmp_name']);

    // If there's not errors
    if (!count($errors)) {
        // If avatar not default avatar
        if ($result['avatar'] != basename('avatar_default.png')) {
            // Delete user's avatar
            unlink(dirname(__DIR__, 3) . '/public/' . $result['avatar']);
        }

        $fileCleaner->checkDir('uploads/avatars');
        $fileCleaner->checkFileType($avatar);
        $fileCleaner->checkFileSize($avatar);
        $fileCleaner->uploadFile($avatar, 'avatars', "$result[username]_avatar" . preg_replace('/image\//i', '.', $avatar['type']));
        $avatarDir = $fileCleaner->returnFileDir();

        // Update avatar in database
        postQuery('UPDATE users SET avatar = ? WHERE id = ?;', true, $avatarDir, (int) $userInformations['id']);

        // Update avatar in user informations session
        $_SESSION['user_informations']['avatar'] = $avatarDir;

        // Push the value in array
        array_push($successes, 'تم تحديث صورة العرض بنجاح');
    }
}

// Update user informations
if (isset($_POST['update_user_informations'])) {
    // User fields
    $fullName = stringSanitizer($_POST['full_name']);
    $username = stringSanitizer($_POST['username']);
    $email = stringSanitizer($_POST['email']);
    $bio = stringSanitizer($_POST['bio']);

    // Check important fields is empty or not
    $fieldsCleaner->isEmpty($username, $email);

    // Set minimum length
    $fieldsCleaner->minimumLength($username, 4);

    // Set maximum length
    $fieldsCleaner->maximumLength($username, 50);
    $fieldsCleaner->maximumLength($fullName, 50);
    $fieldsCleaner->maximumLength($email, 50);
    $fieldsCleaner->maximumLength($bio, 150);

    // Get other user with same username
    $result2 = getQuery('SELECT id, username FROM users WHERE id != ? AND username = ?;', 'assoc', true, (int) $userInformations['id'], $username);

    // If there's user with same username
    if (isset($result2)) {
        // Push the value in array
        array_push($errors, 'اسم المستخدم مستخدم بالفعل');
    }

    // Get other user with same username
    $result2 = getQuery('SELECT id, email FROM users WHERE id != ? AND email = ?;', 'assoc', true, (int) $userInformations['id'], $email);

    // If there's user with same username
    if (isset($result2)) {
        // Push the value in array
        array_push($errors, 'البريد الالكتروني مستخدم بالفعل');
    }

    // If full name is empty
    if (empty($fullName)) {
        // Set null value in full name
        $fullName = null;
    }

    // If bio is empty
    if (empty($bio)) {
        // Set null value in bio
        $bio = null;
    }

    // If there's not errors
    if (!count($errors)) {
        // Update user informations in database
        postQuery('UPDATE users SET full_name = ?, username = ?, email = ?, bio = ? WHERE id = ?;', true, (string) $fullName, $username, $email, (string) $bio, $userInformations['id']);

        // Update user informations session
        $_SESSION['user_informations']['full_name'] = $fullName;
        $_SESSION['user_informations']['username'] = $username;
        $_SESSION['user_informations']['email'] = $email;
        $_SESSION['user_informations']['bio'] = $bio;

        // Push the value in array
        array_push($successes, 'تم تحديث المعلومات بنجاح');
    }
}

// Delete user account
if (isset($_POST['delete_user_account'])) {
    // User fields
    $password = stringSanitizer($_POST['password']);

    // Check important fields is empty or not
    $fieldsCleaner->isEmpty($password);

    // If there's errors
    if (isset($errors)) {
        // Set the values in user feilds session
        $userFields['password'] = $password;
    }

    // If the password doesn't correct
    if (!password_verify($password, $result['password'])) {
        // Push the value in array
        array_push($errors, 'كلمة المرور غير صحيحة');
    }

    // If there's not errors
    if (!count($errors)) {
        // Delete user in database
        postQuery('DELETE FROM users WHERE id = ?;', true, (int) $userInformations['id']);

        // Delete user informations session
        unset($_SESSION['user_informations']);

        // Redirect the user to main page
        header('location: index.php');
        // Kill next proccess
        die();
    }
}
?>

<?php require_once __DIR__ . '/../../components/alerts.php'; ?>

<!-- Settings -->
<section class="container py-12">
    <h1 class="page-container-title mb-4">الإعدادات</h1>
    <div class="dark:[&_.form-input]:bg-midnight-800 grid grid-cols-1 gap-8 lg:grid-cols-2 [&_.card]:h-fit dark:[&_.form-input]:focus:bg-transparent">
        <!-- Avatar & background -->
        <div class="card">
            <p class="card-heading">صور ملفك</p>
            <div class="card-content py-8">
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" enctype="multipart/form-data">
                    <label for="back-img" class="upload-space"> صورة الغلاف - اضغط لإختيار صورة </label>
                    <input type="file" name="back_img" id="back-img" accept=".png, .jpg, .gif, .svg, .bmp" hidden />
                    <p class="text-dimmed mt-6 text-xs">PNG أو JPG أو GIF أو BMP أو SVG، بحجم أقصاه 5 ميجابايت</p>
                    <button name="update_back_img" class="theme-primary butified sm mt-8">تحديث صورة الحساب</button>
                </form>
                <hr class="my-6" />
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" class="flex items-start gap-4" enctype="multipart/form-data">
                    <img src="<?= htmlspecialchars(BASE_URL . ($result['avatar'] != null ? 'public/' . $result['avatar'] : $imgPlaceHolder['user_avatar'])) ?>" alt="avatar" class="avatar w-16" />
                    <div>
                        <label for="avatar" class="button theme-primary butified">اختيار صورة للحساب</label>
                        <input type="file" name="avatar" id="avatar" accept=".png, .jpg, .gif, .svg, .bmp" hidden />
                        <p class="text-dimmed mt-6 text-xs">PNG أو JPG أو GIF أو BMP أو SVG، بحجم أقصاه 5 ميجابايت</p>
                        <button name="update_avatar" class="theme-primary butified sm mt-8">تحديث صورة الحساب</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Avatar & background -->
        <!-- Personal informations -->
        <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" class="card md:row-span-2">
            <p class="card-heading">المعلومات الشخصية</p>
            <div class="card-content py-8 grid gap-4">
                <div class="form-field">
                    <label for="full-name">الإسم الكامل (اختياري)</label>
                    <input type="text" name="full_name" id="full-name" class="form-input" value="<?php echo $result['full_name'] != null ? $result['full_name'] : '' ?>" />
                </div>
                <div class="form-field">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" name="username" id="username" class="form-input" value="<?php echo $result['username'] ?>" required />
                </div>
                <div class="form-field">
                    <label for="email">البريد الالكتروني</label>
                    <input type="text" name="email" id="email" class="form-input" value="<?php echo $result['email'] ?>" required />
                </div>
                <div class="form-field">
                    <label for="bio">نبذة عنك (اختياري)</label>
                    <textarea data-label="#bio-length-label" name="bio" name="bio" id="bio" class="form-input length-counter-input" placeholder="عرف العملاء بخبرتك و خدماتك" maxlength="150"><?php echo $result['bio'] != null ? $result['bio'] : '' ?></textarea>
                    <p id="bio-length-label"></p>
                </div>
                <button name="update_user_informations" class="theme-primary butified me-auto">حفظ التغييرات</button>
            </div>
        </form>
        <!-- Personal informations -->
        <!-- Delete account -->
        <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="POST" class="card">
            <p class="card-heading bg-red-500">حذف الحساب</p>
            <div class="card-content py-8 grid gap-4">
                <div class="form-field">
                    <label for="password">اكتب كلمة مرورك للتأكيد</label>
                    <input type="password" name="password" id="password" class="form-input" required />
                    <button class="password-toggler" data-target="#password"></button>
                </div>
                <button name="delete_user_account" class="theme-error butified me-auto">حذف حسابي نهائيًا</button>
            </div>
        </form>
        <!-- Delete account -->
    </div>
</section>
<!-- Settings -->


<!-- Current page scripts -->
<script src="<?= BASE_URL ?>src/js/length-counter.js"></script>
<script src="<?= BASE_URL ?>/src/js/password-toggler.js"></script>
<!-- Current page scripts -->

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>