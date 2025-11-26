<?php
require 'functions.php';
$config = require 'config.php';
$key = $config['master_key'];

if (!isset($_GET['id'])) {
		header('Location: index.php');
		exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		delete_user($id);
		header('Location: index.php');
		exit;
}

$user = fetch_user($id);
$dec_name = $user ? stream_xor_decrypt($user['name'], $key) : '';
$dec_email = $user ? stream_xor_decrypt($user['email'], $key) : '';

require 'header.php';
?>

<div class="row justify-content-center">
	<div class="col-md-8">
		<div class="card border-danger">
			<div class="card-body">
				<h4 class="card-title text-danger">Confirm Deletion</h4>
				<p>Are you sure you want to delete the following user?</p>
				<ul>
					<li><strong>Name:</strong> <?= htmlspecialchars($dec_name) ?></li>
					<li><strong>Email:</strong> <?= htmlspecialchars($dec_email) ?></li>
				</ul>
				<form method="post">
					<button class="btn btn-danger">Yes, delete</button>
					<a class="btn btn-secondary ms-2" href="index.php">Cancel</a>
				</form>
			</div>
		</div>
	</div>
</div>

<?php require 'footer.php'; ?>