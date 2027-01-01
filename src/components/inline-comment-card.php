    <div class="card">
        <div class="card-content flex items-start gap-4">
            <img src="<?= htmlspecialchars(BASE_URL . ($comment['avatar'] != null ? 'public/' . $comment['avatar'] : $imgPlaceHolder['user_avatar'])) ?>" alt="<?= $comment['username'] . '_avatar'; ?>" class="avatar w-12" />
            <div>
                <a href="<?= BASE_URL ?>profile.php?username=<?php echo $comment['username']; ?>" class="card-title hoevr:text-primary-500 active:text-primary-600"><?php echo $comment['username']; ?></a>
                <p class="card-text mt-3 text-base"><?php echo $comment['content']; ?></p>
            </div>
            <?php if ($comment['commenter'] == $offer['publisher']) { ?>
                <span class="badge theme-primary ms-auto">صاحب العرض</span>
            <?php } ?>
        </div>
        <?php if (isset($userInformations) && $comment['commenter'] == $userInformations['id']) { ?>
            <div class="card-footer flex gap-4">
                <form method="POST" onsubmit="return confirm('هل انت متأكد؟')">
                    <button name="delete_comment" value="<?= $comment['comment_id'] ?>" class="theme-error sm p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.86847 5H3.25C2.83579 5 2.5 5.33579 2.5 5.75C2.5 6.16421 2.83579 6.5 3.25 6.5H3.99997C3.99999 6.5174 4.00061 6.53492 4.00184 6.55253L4.90696 19.4426C5.00811 20.8831 6.20617 22 7.6502 22H16.3498C17.7938 22 18.9919 20.8831 19.093 19.4426L19.9982 6.55253C19.9994 6.53492 20 6.5174 20 6.5H20.75C21.1642 6.5 21.5 6.16421 21.5 5.75C21.5 5.33579 21.1642 5 20.75 5H16.1315C15.6816 3.13507 14.003 1.75 12 1.75C9.99701 1.75 8.31844 3.13507 7.86847 5ZM9.43728 5H14.5627C14.1628 3.97583 13.1658 3.25 12 3.25C10.8342 3.25 9.83724 3.97583 9.43728 5Z" fill="black" />
                        </svg>
                    </button>
                </form>
            </div>
        <?php } ?>
    </div>