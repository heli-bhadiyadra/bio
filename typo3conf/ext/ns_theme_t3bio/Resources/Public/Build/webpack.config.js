const Encore = require('@symfony/webpack-encore');
require('dotenv').config();
const BrowserSyncPlugin = require('browser-sync-webpack-plugin');

if (!Encore.isRuntimeEnvironmentConfigured()) {
	Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
	.setOutputPath('./dist')
	.setPublicPath('/dist/')
	// .addStyleEntry('Css/app', './source/scss/style.scss')
	.addStyleEntry('css/app', './scss/style.scss')
	.disableSingleRuntimeChunk()
	.cleanupOutputBeforeBuild()
	.enableSourceMaps(!Encore.isProduction())
	.enableSassLoader()
	.enablePostCssLoader()
	.addPlugin(new BrowserSyncPlugin(
		{
			host: 't3-bio-12.ddev.site',
			proxy: 't3-bio-12.ddev.site',
			files: [
				{
					match: ['**/*.html'],
				},
				{
					match: ['assets/*.js'],
				},
				{
					match: ['assets/*.scss'],
				},
			],
		},
		{
			reload: true,
		}
	))

// Encore.setManifestKeyPrefix('../dist/');
Encore.setManifestKeyPrefix('./dist/');
module.exports = Encore.getWebpackConfig();
