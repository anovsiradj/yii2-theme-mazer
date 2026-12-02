<?php

use yii2\theme\mazer\MazerAsset;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var string $content
 */

$themeMazer = MazerAsset::register($this);

$this->registerCss(".user-menu .user-dropdown-status, .user-name h6, .user-name p, .text-body-secondary, .footer.text-muted { color: #5c6770 !important; } code { color: #b02a6f !important; }");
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
</head>

<body>
	<?php $this->beginBody() ?>
	<div id="app">
		<?= $this->render('/layouts/mainy_sidebar') ?>

		<div id="main" class='layout-navbar navbar-fixed'>
			<?= $this->render('/layouts/mainy_header') ?>

			<div id="main-content">
				<?= $this->render('/layouts/mainy_content', compact('content')) ?>

				<?= $this->render('/layouts/mainy_footer') ?>
			</div>
		</div>
	</div>

	<?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>