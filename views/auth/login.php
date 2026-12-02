<?php

use yii2\theme\mazer\MazerAsset;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var string $content
 */

$themeMazer = MazerAsset::register($this);

$this->title = 'Login';
?>

<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">
            <div class="auth-logo">
                <a href="<?= Url::base() ?>">
                    <img src="<?= "{$themeMazer->baseUrl}/images/logo/logo.svg" ?>" alt="Logo" />
                </a>
            </div>

            <h1 class="auth-title">Login.</h1>
            <p class="auth-subtitle mb-5">Login with your data that you entered during registration.</p>

            <form action="<?= Url::current() ?>">
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="text" class="form-control form-control-xl" placeholder="Username" autocomplete="username">
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" class="form-control form-control-xl" placeholder="Password" autocomplete="current-password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                </div>
                <div class="form-check form-check-lg d-flex align-items-end">
                    <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault">
                    <label class="form-check-label text-gray-600" for="flexCheckDefault">
                        Keep me logged in
                    </label>
                </div>
                <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Login</button>
            </form>
            <div class="text-center mt-5 text-lg fs-4">
                <p class="text-gray-600">
                    Don't have an account?
                    <a href="<?= Url::toRoute(['/mazer/index', 'layout' => 'auth', 'render' => '/auth/signup']) ?>" class="font-bold">
                        Signup
                    </a>.
                </p>
                <p>
                    <a class="font-bold" href="<?= Url::toRoute(['/mazer/index', 'layout' => 'auth', 'render' => '/auth/forgot_password']) ?>">
                        Forgot password
                    </a>
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right">

        </div>
    </div>
</div>