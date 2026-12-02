# Yii2 Theme Mazer

- <https://zuramai.github.io/mazer/demo/index.html>
- <https://github.com/zuramai/mazer>

### requirements

see `./composer.json`

### installation

this theme has 2 layout options,
`mainx` (horizontal) and `mainy` (vertical).

```php
'layout' => 'mainy', // or 'mainx'
'components' => [
	'assetManager' => [
		'linkAssets' => true,
		'appendTimestamp' => true,
	],
	'view' => [
		'theme' => [
			'pathMap' => [
				'@app/views' => [
					'@app/views',
					'@vendor/anovsiradj/yii2-theme-mazer/views',
				],
			],
		],
	],
],
```

put the built mazer assets into `@webroot/assets/mazer` (default in `MazerAsset`), or override the path via `assetManager` config if your app builds them elsewhere.

by default it is using dark theme, to use light theme only do this:

```php
'assetManager' => [
	'bundles' => [
		\yii2\theme\mazer\MazerAsset::class => [
			'css' => [
				'app.min.css',
			],
		],
	],
],
```

to override views, copy and paste (copas) file from `./vendor/anovsiradj/yii2-theme-mazer/views` to `./views/`.

for example, override `mainy_sidebar.php`.
copas from `./vendor/anovsiradj/yii2-theme-mazer/views/layouts/mainy_sidebar.php` to `./views/layouts/mainy_sidebar.php`.

### developments

assets are built with vite from mazer source, installed as a git devDependency (mazer is not published on the npm registry, npm installs it directly from git):

```sh
cd yii2-theme-mazer

npm install
# npm update --save-dev --dev

npm run prod
```

notes:

- `mazer` comes from `github:zuramai/mazer#main` (see `devDependencies` + `overrides` in `package.json`). if npm refuses git package fetches, enable it first: `npm config set allow-git all`.
- `vite build` (`vite.config.js`) compiles the starter entries in `assets/src/` plus mazer's `auth.scss`, into `assets/dist`:
  - `app.min.css`, `app-dark.min.css`, `auth.min.css`
  - `app.min.js` (bundles bootstrap + perfect-scrollbar + mazer sidebar/dark/initTheme), `horizontal-layout.min.js` (mainx only)
  - `fonts/`, `images/` (logo, svg-loaders, bg, avatar)
- `assets/src/` is a starter: consumers can copy it into their own app and import it directly from their own vite config. it needs the same mazer aliases (`~mazer`, `~bootstrap`, `~bootstrap-icons`, `~perfect-scrollbar`, `~@fontsource`) in their vite config.
- build output is always minified (js via rolldown `oxc`, css via `cssMinify`).
- `./assets/dist` is a build artifact, it is not in git. rebuild it whenever mazer upstream updates.
- consumers put the build output into `@webroot/assets/mazer` (default in `MazerAsset`); customize via `assetManager` config if needed.

```sh
# create fresh yii2-app-basic for debugging
composer create-project --prefer-dist yiisoft/yii2-app-basic

# create a release
git tag 1.0.0
git push origin dev
git push --tags
```

add this to `./config/web.php`:

```php
[
	'controllerMap' => [
		'mazer' => \yii2\theme\mazer\MazerDebugController::class,
	],
]
```

add this to `./composer.json`:

```
"repositories": [
    {
        "type": "path",
        "url": "../yii2-theme-mazer",
        "options": {
            "symlink": true
        }
    }
]
```

then visit `localhost/yii2-app-basic/mazer/index`
