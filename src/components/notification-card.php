<div class="card">
    <div class="card-content flex items-center gap-4">
        <div class="icon-container">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                <path d="M12 2C7.79219 2 4.19827 5.17264 3.75 9.35647L2.98616 14.3328C2.7305 15.9983 4.01927 17.5 5.70432 17.5H18.2957C19.9807 17.5 21.2695 15.9983 21.0138 14.3328L20.25 9.35648C19.8017 5.17264 16.2077 2 12 2Z" fill="black" />
                <path d="M16.5839 19H7.41601C8.18757 20.7659 9.94965 22 12 22C14.0503 22 15.8124 20.7659 16.5839 19Z" fill="black" />
            </svg>
        </div>
        <div>
            <h5 class="card-title"><?= $notification['notification_content']; ?></h5>
            <p class="card-text"><?php echo $notification['notificated_at']; ?></p>
        </div>
        <div class="ms-auto">
            <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" onsubmit="return confirm('هل انت متأكد؟')">
                <button name="delete_notification" value="<?= $notification['id'] ?>" class="button theme-error butified sm p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.86847 5H3.25C2.83579 5 2.5 5.33579 2.5 5.75C2.5 6.16421 2.83579 6.5 3.25 6.5H3.99997C3.99999 6.5174 4.00061 6.53492 4.00184 6.55253L4.90696 19.4426C5.00811 20.8831 6.20617 22 7.6502 22H16.3498C17.7938 22 18.9919 20.8831 19.093 19.4426L19.9982 6.55253C19.9994 6.53492 20 6.5174 20 6.5H20.75C21.1642 6.5 21.5 6.16421 21.5 5.75C21.5 5.33579 21.1642 5 20.75 5H16.1315C15.6816 3.13507 14.003 1.75 12 1.75C9.99701 1.75 8.31844 3.13507 7.86847 5ZM9.43728 5H14.5627C14.1628 3.97583 13.1658 3.25 12 3.25C10.8342 3.25 9.83724 3.97583 9.43728 5Z" fill="black"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>