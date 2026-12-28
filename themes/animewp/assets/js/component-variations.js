/* global wp */
( function () {
	const { parse, registerBlockVariation } = wp.blocks;

	const isEditable = ( block ) =>
		block.isValid && block.name.startsWith( 'core/' ) &&
		block.name !== 'core/freeform' && block.name !== 'core/missing' &&
		block.innerBlocks.every( isEditable );

	const toTemplate = ( { name, attributes, innerBlocks } ) =>
		[ name, attributes, innerBlocks.map( toTemplate ) ];

	wp.domReady( () => {
		for ( const part of window.animewpComponentVariations ) {
			const roots = parse( part.content );
			if ( roots.length !== 1 || ! isEditable( roots[ 0 ] ) ) {
				continue;
			}
			const { name, attributes, innerBlocks } = roots[ 0 ];
			registerBlockVariation( name, {
				name: part.name,
				title: part.title,
				description: part.description,
				category: 'animewp-parts',
				keywords: part.keywords,
				scope: [ 'inserter' ],
				attributes: { ...attributes, metadata: { ...attributes.metadata, name: part.title } },
				innerBlocks: innerBlocks.map( toTemplate ),
				example: { attributes, innerBlocks, viewportWidth: part.viewportWidth },
			} );
		}
	} );
}() );
