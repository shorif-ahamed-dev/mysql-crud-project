<?php require('partials/head.php') ?>
<?php require('partials/nav.php') ?>
<?php require('partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Your content -->
        This is Home page



        <?php foreach ($users as $user) : ?>
            <li>
                <?php echo $user['name']; ?> - <?php echo $user['email']; ?>
            </li>
        <?php endforeach; ?>
    </div>
</main>
<?php require('partials/footer.php') ?>