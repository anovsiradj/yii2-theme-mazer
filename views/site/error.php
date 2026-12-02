<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var string $name
 * @var string $message
 */

$this->title = $name;
?>

<div class="error-page">
	<h1 class="error-title"><?= Html::encode($name) ?></h1>
	<p class="fs-5 text-gray-600">
		<?= nl2br(Html::encode($message)) ?>
	</p>
</div>