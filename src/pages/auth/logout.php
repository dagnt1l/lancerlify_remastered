<?php

// Page title
$pageTitle = 'تسجيل الخروج';

// Require other files
require_once __DIR__ . '/../../templates/header.php';

// Remove user informations session
unset($_SESSION['user_informations']);

// Redirect the user to main page
header('location: index.php');
// Kill next proccess
die();
?>

<h1 class="font-medium text-3xl h-screen grid place-content-center">جاري اعادة توجيهك...</h1>

<?php // Require other files

require_once __DIR__ . '/../../templates/footer.php';

?>