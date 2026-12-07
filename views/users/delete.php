<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <h1>Delete user</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <a class="btn btn-secondary" href="/users">Back to users</a>
    <?php else: ?>
        <p>Are you sure you want to delete <?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>?</p>
        <form method="POST" action="/users/delete?id=<?= (int) $user->id ?>">
            <button class="btn btn-danger" type="submit">Confirm delete</button>
            <a class="btn btn-secondary" href="/users">Cancel</a>
        </form>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
