<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <h1>User details</h1>

    <dl class="row">
        <dt class="col-sm-2">ID</dt>
        <dd class="col-sm-10"><?= htmlspecialchars((string) $user->id, ENT_QUOTES, 'UTF-8') ?></dd>
        <dt class="col-sm-2">Email</dt>
        <dd class="col-sm-10"><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></dd>
    </dl>

    <a class="btn btn-secondary" href="/users">Back to users</a>
    <a class="btn btn-warning" href="/users/edit?id=<?= (int) $user->id ?>">Edit</a>
    <a class="btn btn-danger" href="/users/delete?id=<?= (int) $user->id ?>">Delete</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
