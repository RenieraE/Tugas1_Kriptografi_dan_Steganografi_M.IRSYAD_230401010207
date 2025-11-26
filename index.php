<?php
require 'functions.php';
$config = require 'config.php';
$key = $config['master_key'];
$users = fetch_all_users();
require 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="m-0">XOR Stream Encryption — Users</h2>
        <a class="btn btn-success" href="create.php">Create</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['user_id'] ?></td>
                        <td><?= htmlspecialchars(stream_xor_decrypt($u['name'], $key)) ?></td>
                        <td><?= htmlspecialchars(stream_xor_decrypt($u['email'], $key)) ?></td>
                        <td><?= $u['created_at'] ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= $u['user_id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger ms-2" href="delete.php?id=<?= $u['user_id'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>