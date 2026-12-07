<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <h1>Edit user</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/users/edit?id=<?= (int) $user->id ?>">
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">New password (leave blank to keep current password)</label>
            <input class="form-control" type="password" id="password" name="password" autocomplete="new-password">
        </div>

        <button class="btn btn-primary" type="submit">Save changes</button>
        <a class="btn btn-secondary" href="/users">Cancel</a>
    </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
