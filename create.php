<?php
require 'functions.php';
$config = require 'config.php';
$key = $config['master_key'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name_enc  = stream_xor_encrypt($_POST['name'], $key);
    $email_enc = stream_xor_encrypt($_POST['email'], $key);
    insert_user($name_enc, $email_enc);

    header("Location: index.php");
}
?>
<?php require 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-3">Create User</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a class="btn btn-secondary" href="index.php">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>