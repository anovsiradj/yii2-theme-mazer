<?php

namespace yii2\theme\mazer;

class MazerAsset extends \yii\web\AssetBundle
{
	public $basePath = '@webroot/assets/mazer';
	public $baseUrl = '@web/assets/mazer';

	public $css = [
		'app.min.css',
		'app-dark.min.css',
	];

	public $js = [
		'app.min.js',
	];

	public $publishOptions = [
		'linkAssets' => true,
	];

	public $depends = [
		\yii\web\JqueryAsset::class,
	];
}