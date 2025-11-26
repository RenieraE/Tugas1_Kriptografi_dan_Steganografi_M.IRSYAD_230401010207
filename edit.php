<?php
require 'functions.php';
$config = require 'config.php';
$key = $config['master_key'];

$user = fetch_user($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name_enc = stream_xor_encrypt($_POST['name'], $key);
    $email_enc = stream_xor_encrypt($_POST['email'], $key);
    update_user($_GET['id'], $name_enc, $email_enc);
    header("Location: index.php");
    exit;
}

$dec_name = stream_xor_decrypt($user['name'], $key);
$dec_email = stream_xor_decrypt($user['email'], $key);

?>
<?php require 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-3">Edit User</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control" value="<?= htmlspecialchars($dec_name) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($dec_email) ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a class="btn btn-secondary" href="index.php">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>