<?php

use yii2\theme\mazer\MazerAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 */

$themeMazer = MazerAsset::register($this);

$this->title = 'Change Password';
?>

<section class="section">
	<div class="card">
		<div class="card-body">
			<form action="#" method="post">
				<div class="form-group">
					<label for="current-password" class="form-label">Current Password</label>
					<input type="password" name="current-password" id="current-password" class="form-control" placeholder="Current Password" autocomplete="current-password">
				</div>
				<div class="form-group">
					<label for="new-password" class="form-label">New Password</label>
					<input type="password" name="new-password" id="new-password" class="form-control" placeholder="New Password" autocomplete="new-password">
				</div>
				<div class="form-group">
					<label for="confirm-password" class="form-label">Confirm New Password</label>
					<input type="password" name="confirm-password" id="confirm-password" class="form-control" placeholder="Confirm New Password" autocomplete="new-password">
				</div>
				<div class="form-group">
					<button type="submit" class="btn btn-primary">Change Password</button>
				</div>
			</form>
		</div>
	</div>
</section>