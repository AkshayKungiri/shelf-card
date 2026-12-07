( function ( blocks, element, blockEditor, components, i18n, apiFetch ) {
	var el = element.createElement;
	var useState = element.useState;
	var useEffect = element.useEffect;
	var __ = i18n.__;

	blocks.registerBlockType( 'shelf-card/product', {
		edit: function ( props ) {
			var productId = props.attributes.productId || 0;
			var productsState = useState( [] );
			var products = productsState[0];
			var setProducts = productsState[1];

			useEffect( function () {
				apiFetch( { path: '/shelf-card/v1/products' } )
					.then( function ( rows ) {
						setProducts( Array.isArray( rows ) ? rows : [] );
					} )
					.catch( function () {
						setProducts( [] );
					} );
			}, [] );

			var options = [
				{ label: __( 'No product', 'shelf-card' ), value: '0' }
			].concat(
				products.map( function ( product ) {
					return {
						label: product.name,
						value: String( product.id )
					};
				} )
			);

			return el(
				'div',
				blockEditor.useBlockProps( { className: 'shelf-card shelf-card--editor' } ),
				el( blockEditor.InspectorControls, {},
					el( components.PanelBody, { title: __( 'Product', 'shelf-card' ) },
						products.length
							? el( components.SelectControl, {
								label: __( 'WooCommerce product', 'shelf-card' ),
								value: String( productId ),
								options: options,
								onChange: function ( value ) {
									props.setAttributes( { productId: parseInt( value, 10 ) || 0 } );
								}
							} )
							: el( 'p', {}, __( 'Activate WooCommerce to pick a product. The card still accepts a heading and summary.', 'shelf-card' ) )
					)
				),
				el( components.TextControl, {
					label: __( 'Heading', 'shelf-card' ),
					value: props.attributes.heading,
					onChange: function ( value ) {
						props.setAttributes( { heading: value } );
					}
				} ),
				el( components.TextareaControl, {
					label: __( 'Summary', 'shelf-card' ),
					value: props.attributes.summary,
					onChange: function ( value ) {
						props.setAttributes( { summary: value } );
					}
				} )
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.apiFetch );
