<?php if (!$posts) { ?><p>No published posts yet.</p><?php } ?>
<?php foreach ($posts as $post) { ?>
    <a href="?action=view_post&amp;id=<?= (int) $post['id'] ?>" class="post-card">
        <?php if (!empty($post['post_image'])) { ?>
            <img class="post-card-img" src="storage/<?= rawurlencode($post['post_image']) ?>" alt="">
        <?php } ?>
        <div class="post-card-body">
            <div>
                <span class="tag"># <?= htmlspecialchars($post['category_name']) ?></span>
                <h2 class="post-card-title"><?= htmlspecialchars($post['post_title']) ?></h2>
                <p class="post-card-text"><?= htmlspecialchars($post['post_content']) ?></p>
            </div>
            <div class="post-card-footer">
                <span class="post-card-author"><?= htmlspecialchars($author['display_name']) ?></span>
                <span><?= htmlspecialchars($post['published_at'] ?? '') ?></span>
            </div>
        </div>
    </a>
<?php } ?>
