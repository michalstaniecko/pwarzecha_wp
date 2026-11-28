import { describe, expect, it } from 'vitest';
import { restrictBlockSettings } from './block-settings.js';

const heading = {
	name: 'core/heading',
	attributes: {
		level: { type: 'number', default: 2 },
		levelOptions: { type: 'array' },
	},
};

const embed = {
	name: 'core/embed',
	variations: [
		{ name: 'twitter', title: 'Twitter' },
		{ name: 'youtube', title: 'YouTube' },
		{ name: 'vimeo', title: 'Vimeo' },
	],
};

const gallery = {
	name: 'core/gallery',
	description: 'Display multiple images in a rich gallery.',
	attributes: {
		columns: { type: 'number' },
		linkTo: { type: 'string' },
	},
	supports: {
		anchor: true,
		align: true,
		__experimentalBorder: { radius: true },
		color: { background: true },
		spacing: { blockGap: true, margin: true },
		layout: { allowEditing: false },
	},
};

describe( 'restrictBlockSettings', () => {
	it( 'limits heading levels to H2 and H3 in a post (#21)', () => {
		const settings = restrictBlockSettings(
			heading,
			'core/heading',
			'post'
		);

		expect( settings.attributes.levelOptions.default ).toEqual( [ 2, 3 ] );
		expect( settings.attributes.level.default ).toBe( 2 );
	} );

	it.each( [
		[ 'a page', 'page' ],
		[ 'the Site Editor', '' ],
		[ 'an unknown screen', undefined ],
	] )( 'leaves heading levels unrestricted in %s', ( _, postType ) => {
		expect(
			restrictBlockSettings( heading, 'core/heading', postType )
		).toBe( heading );
	} );

	it( 'removes the YouTube embed variation and keeps the others', () => {
		const settings = restrictBlockSettings( embed, 'core/embed' );

		expect( settings.variations.map( ( { name } ) => name ) ).toEqual( [
			'twitter',
			'vimeo',
		] );
	} );

	it( 'drops gallery settings that break the DS grid (#65)', () => {
		const { supports } = restrictBlockSettings( gallery, 'core/gallery' );

		expect( supports ).toEqual( {
			anchor: true,
			align: [ 'wide' ],
			layout: { allowEditing: false },
		} );
	} );

	it( 'does not link gallery photos by default and notes parental consent', () => {
		const settings = restrictBlockSettings( gallery, 'core/gallery' );

		expect( settings.attributes.linkTo.default ).toBe( 'none' );
		expect( settings.attributes.columns ).toEqual( { type: 'number' } );
		expect( settings.description ).toContain( 'za zgodą rodziców' );
	} );

	it( 'leaves other blocks untouched', () => {
		const paragraph = { name: 'core/paragraph', attributes: {} };

		expect( restrictBlockSettings( paragraph, 'core/paragraph' ) ).toBe(
			paragraph
		);
	} );

	it( 'does not mutate the settings it receives', () => {
		restrictBlockSettings( heading, 'core/heading', 'post' );
		restrictBlockSettings( embed, 'core/embed', 'post' );
		restrictBlockSettings( gallery, 'core/gallery', 'post' );

		expect( heading.attributes.levelOptions.default ).toBeUndefined();
		expect( embed.variations ).toHaveLength( 3 );
		expect( gallery.supports.spacing ).toBeDefined();
		expect( gallery.attributes.linkTo.default ).toBeUndefined();
	} );
} );
