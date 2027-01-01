<div class="user dropdown" data-target="#user-dropdown">
    <img src="<?= htmlspecialchars(BASE_URL . ($userInformations['avatar'] != null ? 'public/' . $userInformations['avatar'] : $imgPlaceHolder['user_avatar'])) ?>" alt="<?= "$userInformations[username]_avatar"; ?>" class="avatar" />
    <span><?= $userInformations['username']; ?></span>
    <div id="user-dropdown" class="dropdown-menu rtl:-right-full">
        <a href="<?= BASE_URL . 'profile.php?username=' . $userInformations['username'] ?>" class="dropdown-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                <path d="M12 2C6.47656 2 2 6.47717 2 12C2 14.897 3.23047 17.5063 5.19922 19.3326C6.98438 20.9879 9.375 22 12 22C14.625 22 17.0156 20.9879 18.8008 19.3326C20.7695 17.5063 22 14.897 22 12C22 6.47717 17.5234 2 12 2ZM5.97656 17.9968C7.30078 16.174 9.41016 15 12 15C14.5898 15 16.6992 16.174 18.0234 17.9968C16.4844 19.543 14.3555 20.5 12 20.5C9.64453 20.5 7.51562 19.543 5.97656 17.9968ZM12 6.75C10.2031 6.75 8.75 8.20508 8.75 10C8.75 11.7949 10.2031 13.25 12 13.25C13.7969 13.25 15.25 11.7949 15.25 10C15.25 8.20508 13.7969 6.75 12 6.75Z" fill-rule="evenodd" clip-rule="evenodd" fill="black" />
            </svg>
            الملف الشخصي
        </a>
        <a href="<?= BASE_URL ?>settings.php" class="dropdown-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10.6279 2.6744C11.4773 2.18536 12.5227 2.18536 13.3721 2.6744L19.6222 6.27285C20.4746 6.76365 21 7.67241 21 8.65606V15.3435C21 16.3271 20.4746 17.2359 19.6221 17.7267L13.3721 21.3251C12.5227 21.8141 11.4773 21.8142 10.6279 21.3252L4.37793 17.727C3.52542 17.2362 3 16.3274 3 15.3437V8.65604C3 7.67238 3.5254 6.76363 4.37786 6.27282L10.6279 2.6744ZM8.37503 12C8.37503 9.99797 9.998 8.375 12 8.375C14.0021 8.375 15.625 9.99797 15.625 12C15.625 14.002 14.0021 15.625 12 15.625C9.998 15.625 8.37503 14.002 8.37503 12Z" fill="black" />
            </svg>
            الإعدادات
        </a>
        <a href="<?= BASE_URL ?>notifications.php" class="dropdown-item">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                <path d="M12 2C7.79219 2 4.19827 5.17264 3.75 9.35647L2.98616 14.3328C2.7305 15.9983 4.01927 17.5 5.70432 17.5H18.2957C19.9807 17.5 21.2695 15.9983 21.0138 14.3328L20.25 9.35648C19.8017 5.17264 16.2077 2 12 2Z" fill="black" />
                <path d="M16.5839 19H7.41601C8.18757 20.7659 9.94965 22 12 22C14.0503 22 15.8124 20.7659 16.5839 19Z" fill="black" />
            </svg>
            التنبيهات
            <?php if (count($result)) { ?>
                <div class="seperator-dot ms-4 bg-primary-500 inset-shadow-light-50/10 animate-ping size-2"></div>
            <?php } ?>
        </a>
        <hr class="my-2" />
        <a href="<?= BASE_URL ?>logout.php" class="dropdown-item theme-error">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.75 4.5C5.05964 4.5 4.5 5.05964 4.5 5.75L4.5 18.25C4.5 18.9404 5.05964 19.5 5.75 19.5H11.25C11.6642 19.5 12 19.8358 12 20.25C12 20.6642 11.6642 21 11.25 21H5.75C4.23122 21 3 19.7688 3 18.25L3 5.75C3 4.23122 4.23122 3 5.75 3L11.25 3C11.6642 3 12 3.33579 12 3.75C12 4.16421 11.6642 4.5 11.25 4.5L5.75 4.5ZM15.2197 6.96967C15.5126 6.67678 15.9874 6.67678 16.2803 6.96967L20.7803 11.4697C21.0732 11.7626 21.0732 12.2374 20.7803 12.5303L16.2803 17.0303C15.9874 17.3232 15.5126 17.3232 15.2197 17.0303C14.9268 16.7374 14.9268 16.2626 15.2197 15.9697L18.4393 12.75L9 12.75C8.58579 12.75 8.25 12.4142 8.25 12C8.25 11.5858 8.58579 11.25 9 11.25L18.4393 11.25L15.2197 8.03033C14.9268 7.73744 14.9268 7.26256 15.2197 6.96967Z" fill="black" />
            </svg>
            تسجيل الخروج
        </a>
    </div>
</div>