<?php

use yii2\theme\mazer\MazerAsset;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var string $content
 */

$themeMazer = MazerAsset::register($this);
$themeMazer->js[] = 'horizontal-layout.min.js';

$this->registerCss(".user-dropdown-status, .user-name h6, .user-menu h6, .text-body-secondary, .footer.text-muted { color: #5c6770 !important; } code { color: #b02a6f !important; }");
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Mazer admin dashboard theme for Yii2.">

	<title><?= Html::encode($this->title) ?></title>
	<?php $this->head() ?>

	<link rel="shortcut icon" href="<?= "{$themeMazer->baseUrl}/images/logo/favicon.svg" ?>" type="image/svg+xml">
	<link rel="shortcut icon" href="<?= "{$themeMazer->baseUrl}/images/logo/favicon.png" ?>" type="image/png">
</head>

<body>
	<?php $this->beginBody() ?>
	<div id="app">
		<div id="main" class="layout-horizontal">
			<?= $this->render('/layouts/mainx_header') ?>

			<main class="content-wrapper container">
				<?= $this->render('/layouts/mainy_content', compact('content')) ?>
			</main>

			<?= $this->render('/layouts/mainy_footer') ?>
		</div>
	</div>

	<?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>