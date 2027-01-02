    <footer>
        <span class="block text-3xl font-medium"> لانسرلايفي </span>
        <p class="text-dimmed mt-3 text-sm">انشر خدماتك بسهولة، مجانًا وبدون عمولة.</p>
        <div class="*:hover:text-dimmed mt-8 flex flex-col gap-3 *:text-sm md:flex-row md:items-center md:justify-center">
            <a href="<?= BASE_URL ?>index.php">الرئيسية</a>
            <a href="<?= BASE_URL ?>offers.php">العروض</a>
            <a href="<?= BASE_URL ?>terms-of-use.php">الشروط و الاحكام</a>
            <?php if (!isset($userInformations)) { ?>
                <a href="<?= BASE_URL ?>login.php">تسجيل الدخول / إنشاء حساب</a>
            <?php } ?>
        </div>
        <div class="mt-12">
            <span>صنع بحب بواسطة سعد الجهني 💜</span>
        </div>
    </footer>


    <script src="<?= BASE_URL ?>src/js/navbar.js"></script>
    <script src="<?= BASE_URL ?>src/js/dark-mode.js"></script>
    <script src="<?= BASE_URL ?>src/js/dropdown.js"></script>
    <script src="<?= BASE_URL ?>src/js/close-button.js"></script>

    </body>
    </html>

    <?php $mysqli->close() ?>