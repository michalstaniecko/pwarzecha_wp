/**
 * Editor of pw/news-grid (#73): mode, number of cards, minimum and the footer link in the
 * panel; the canvas shows the server render (empty below the minimum, so a hint replaces it).
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

const TRYBY = [
	{ label: __( 'Najnowsze', 'pw-theme' ), value: 'najnowsze' },
	{ label: __( 'Inne (bez bieżącego wpisu)', 'pw-theme' ), value: 'inne' },
];

function Empty() {
	return (
		<p className="pw-news-grid-empty">
			{ __(
				'Za mało Aktualności – blok nie pokaże się na stronie, dopóki wpisów nie będzie co najmniej tyle, ile wynosi minimum.',
				'pw-theme'
			) }
		</p>
	);
}

/**
 * @param {Object}                  props
 * @param {Object}                  props.attributes    Block attributes.
 * @param {(attrs: Object) => void} props.setAttributes Attribute setter.
 * @param {{postId?: number}}       props.context       Block context (current post).
 */
export default function Edit( { attributes, setAttributes, context } ) {
	const { tryb, liczba, minimum, linkPokaz } = attributes;

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Aktualności', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tryb', 'pw-theme' ) }
						value={ tryb }
						options={ TRYBY }
						onChange={ ( value ) =>
							setAttributes( { tryb: value } )
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Liczba kart', 'pw-theme' ) }
						value={ liczba }
						min={ 1 }
						max={ 9 }
						onChange={ ( value ) =>
							setAttributes( { liczba: value ?? 3 } )
						}
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Minimum wpisów', 'pw-theme' ) }
						help={ __(
							'Mniej wpisów → blok się nie pokazuje.',
							'pw-theme'
						) }
						value={ minimum }
						min={ 1 }
						max={ 9 }
						onChange={ ( value ) =>
							setAttributes( { minimum: value ?? 2 } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Link „Wszystkie Aktualności”',
							'pw-theme'
						) }
						checked={ linkPokaz }
						onChange={ ( value ) =>
							setAttributes( { linkPokaz: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block="pw/news-grid"
				attributes={ attributes }
				urlQueryArgs={
					context.postId ? { post_id: context.postId } : undefined
				}
				EmptyResponsePlaceholder={ Empty }
			/>
		</div>
	);
}
