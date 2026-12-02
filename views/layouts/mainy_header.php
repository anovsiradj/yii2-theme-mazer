<?php

use yii2\theme\mazer\MazerAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 */

$themeMazer = MazerAsset::register($this);
?>

<header class='mb-3'>
	<nav class="navbar navbar-expand navbar-light navbar-top">
		<div class="container-fluid">
			<a href="#" class="burger-btn d-block" title="Toggle sidebar" aria-label="Toggle sidebar">
				<i class="bi bi-justify fs-3"></i>
			</a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav ms-auto mb-lg-0">
					<li class="nav-item dropdown ms-auto me-3">
						<a class="nav-link active dropdown-toggle text-gray-600" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" title="Notifications" aria-label="Notifications">
							<i class='bi bi-bell bi-sub fs-4'></i>
						</a>
						<ul class="dropdown-menu dropdown-menu-end notification-dropdown shadow-lg" aria-labelledby="dropdownMenuButton">
							<li class="dropdown-header">
								<h6>Notifications</h6>
							</li>
							<li class="dropdown-item notification-item">
								<a class="d-flex align-items-center" href="#">
									<div class="notification-icon bg-primary">
										<i class="bi bi-cart-check"></i>
									</div>
									<div class="notification-text ms-4">
										<p class="notification-title font-bold">Successfully check out</p>
										<p class="notification-subtitle font-thin text-sm">Order ID #256</p>
									</div>
								</a>
							</li>
							<li class="dropdown-item notification-item">
								<a class="d-flex align-items-center" href="#">
									<div class="notification-icon bg-success">
										<i class="bi bi-file-earmark-check"></i>
									</div>
									<div class="notification-text ms-4">
										<p class="notification-title font-bold">Homework submitted</p>
										<p class="notification-subtitle font-thin text-sm">Algebra math homework</p>
									</div>
								</a>
							</li>
							<li>
								<p class="text-center py-2 mb-0"><a href="#">See all notification</a></p>
							</li>
						</ul>
					</li>
				</ul>

				<div class="dropdown">
					<a href="#" data-bs-toggle="dropdown" aria-expanded="false">
						<div class="user-menu d-flex">
							<div class="user-name text-end me-3">
								<h6 class="mb-0 text-gray-600">Anov Siradj</h6>
								<p class="mb-0 text-sm text-gray-600">Administrator</p>
							</div>
							<div class="user-img d-flex align-items-center">
								<div class="avatar avatar-md">

									<img src="<?= "{$themeMazer->baseUrl}/images/avatar.png" ?>" alt="Avatar">
								</div>
							</div>
						</div>
					</a>

					<ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="dropdownMenuButton" style="min-width: 11rem;">
						<li>
							<a class="dropdown-item" href="<?= Url::current(['render' => '/user/profile']) ?>">
								<i class="icon-mid bi bi-person me-2"></i> My Profile
							</a>
						</li>
						<li>
							<a class="dropdown-item" href="<?= Url::current(['render' => '/user/password']) ?>">
								<i class="icon-mid bi bi-gear me-2"></i> Change Password
							</a>
						</li>
						<li>
							<hr class="dropdown-divider">
						</li>
						<li>
							<a class="dropdown-item" href="<?= Url::toRoute(['/site/logout']) ?>">
								<i class="icon-mid bi bi-box-arrow-left me-2"></i>
								Logout
							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</nav>
</header>