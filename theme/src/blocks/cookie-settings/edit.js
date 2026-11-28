/**
 * Editor of pw/cookie-settings (#76): the label is edited inline (plain text, no formats); the
 * button itself is inactive in the editor (preview only).
 */
import { RichText, useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

/**
 * @param {Object}                  props
 * @param {{tekst?: string}}        props.attributes    Block attributes.
 * @param {(attrs: Object) => void} props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	return (
		<span { ...useBlockProps( { className: 'sp-cookie-settings' } ) }>
			<RichText
				tagName="span"
				value={ attributes.tekst ?? '' }
				onChange={ ( tekst ) => setAttributes( { tekst } ) }
				allowedFormats={ [] }
				withoutInteractiveFormatting
				disableLineBreaks
				placeholder={ __( 'Zmień ustawienia cookies', 'pw-theme' ) }
				aria-label={ __( 'Etykieta przycisku', 'pw-theme' ) }
			/>
		</span>
	);
}
