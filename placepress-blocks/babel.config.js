// wp-scripts uses this file instead of its built-in Babel config.
//
// The default preset compiles JSX with the automatic runtime, which imports
// react/jsx-runtime and so needs WordPress 6.6+'s `react-jsx-runtime` script.
// The classic runtime with the wp.element pragma (what cgb-scripts used) keeps
// the bundle on the `wp-element` global and the dependency list in init.php.
module.exports = ( api ) => {
	api.cache( true );
	return {
		presets: [ '@wordpress/babel-preset-default' ],
		plugins: [
			[
				'@babel/plugin-transform-react-jsx',
				{
					runtime: 'classic',
					pragma: 'wp.element.createElement',
					pragmaFrag: 'wp.element.Fragment',
				},
			],
		],
	};
};
