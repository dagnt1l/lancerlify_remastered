<div class="card md:flex">
    <img src="<?= htmlspecialchars(BASE_URL . ($offer['img'] != null ? 'public/' . $offer['img'] : $imgPlaceHolder['blank_img'])) ?>" alt="<?= $offer['name'] . '_image'; ?>" class="card-img md:h-full md:w-44" />
    <div class="card-content md:grow">
        <a href="<?= BASE_URL . 'offer-viewer.php?id=' . $offer['offer_id']; ?>" class="card-title hover:text-primary-500"><?= $offer['name'] ?></a>
        <p class="card-text line-clamp-1 mt-3"><?= $offer['description']; ?></p>
        <div class="mt-3 flex items-center gap-2 **:text-xs">
            <span><?= $offer['category']; ?></span>
            <div class="seperator-dot"></div>
            <span><?= $offer['price']; ?></span>
        </div>
        <div class="card-footer mt-7 justify-between flex items-center *:text-sm">
            <a href="<?= BASE_URL . 'profile.php?username=' . $offer['username']; ?>" class="hover:text-primary-500"><?= $offer['username']; ?></a>
            <span class="text-dimmed inline-flex gap-2 items-center justify-center icon:size-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22ZM12.75 7.75C12.75 7.33579 12.4142 7 12 7C11.5858 7 11.25 7.33579 11.25 7.75V12C11.25 12.1989 11.329 12.3897 11.4697 12.5303L14.2197 15.2803C14.5126 15.5732 14.9874 15.5732 15.2803 15.2803C15.5732 14.9874 15.5732 14.5126 15.2803 14.2197L12.75 11.6893V7.75Z" fill="black" />
                </svg>
                <?= $offer['shared_at']; ?>
            </span>
        </div>
    </div>
</div>