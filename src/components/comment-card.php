    <div class="card">
        <div class="card-content text-center">
            <img src="<?= htmlspecialchars(BASE_URL . ($comment['avatar'] != null ? 'public/' . $comment['avatar'] : $imgPlaceHolder['user_avatar'])) ?>" alt="<?= $comment['username'] . '_avatar'; ?>" class="avatar w-8 mb-4 mx-auto" />
            <a href="<?= BASE_URL ?>profile.php?username=<?= $comment['username']; ?>" class="card-title hoevr:text-primary-500 active:text-primary-600"><?= $comment['username']; ?></a>
            <p class="card-text line-clamp-2"><?= $comment['content']; ?></p>
            <a href="<?= BASE_URL . 'offer-viewer.php?id=' . $comment['offer_id'] ?>" class="text-primary-500 block hover:text-primary-400 active:text-primary-600 text-sm mt-4">انظر العرض</a>
        </div>
    </div>