<?php include __DIR__ . '/../partials/header.php'; ?>
<main class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Users</h1>
        <a class="btn btn-primary" href="/register">Register user</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $user->id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="btn-group" role="group" aria-label="User actions">
                            <a class="btn btn-info" href="/users/view?id=<?= (int) $user->id ?>">View</a>
                            <a class="btn btn-warning" href="/users/edit?id=<?= (int) $user->id ?>">Edit</a>
                            <a class="btn btn-danger" href="/users/delete?id=<?= (int) $user->id ?>">Delete</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
