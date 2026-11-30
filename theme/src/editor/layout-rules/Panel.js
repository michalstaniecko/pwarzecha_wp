/**
 * Panel „Reguły układu” (#92): warnings of the layout rules (rules.js) in the document settings
 * and in the pre-publish check. A warning is a button that selects its block. Nothing is locked:
 * saving and publishing work with warnings (ADR 0013).
 *
 * The checkbox writes page meta `pw_reguly_uklad` (inc/data/page-meta.php): Polityka prywatności
 * turns the rhythm rules off; the Kontakt page has them off through its schema type.
 */
import { store as blockEditorStore } from '@wordpress/block-editor';
import { Button, CheckboxControl, Flex, Notice } from '@wordpress/components';
import { useEntityProp } from '@wordpress/core-data';
import { useDispatch, useSelect } from '@wordpress/data';
import {
	PluginDocumentSettingPanel,
	PluginPrePublishPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useMemo } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import {
	REGULY_KEY,
	REGULY_WYLACZONE,
	rytmWylaczony,
	sprawdzUklad,
} from './rules.js';

function Ostrzezenia( { warnings } ) {
	const { selectBlock } = useDispatch( blockEditorStore );

	if ( warnings.length === 0 ) {
		return (
			<p className="pw-layout-rules__ok">
				{ __( 'Układ strony spełnia reguły.', 'pw-theme' ) }
			</p>
		);
	}
	return (
		<ul className="pw-layout-rules__list">
			{ warnings.map( ( warning ) => (
				<li key={ `${ warning.regula }-${ warning.clientId }` }>
					<Notice status="warning" isDismissible={ false }>
						{ warning.komunikat }{ ' ' }
						<Button
							variant="link"
							onClick={ () => selectBlock( warning.clientId ) }
						>
							{ __( 'Pokaż blok', 'pw-theme' ) }
						</Button>
					</Notice>
				</li>
			) ) }
		</ul>
	);
}

function Reguly() {
	const blocks = useSelect(
		( select ) => select( blockEditorStore ).getBlocks(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', 'page', 'meta' );
	const warnings = useMemo(
		() =>
			sprawdzUklad( blocks, {
				meta: meta ?? {},
				kontakt: window.pwDaneStrony,
			} ),
		[ blocks, meta ]
	);
	const kontakt = meta?.pw_schema_typ === 'kontakt';

	return (
		<>
			<PluginDocumentSettingPanel
				name="pw-reguly-ukladu"
				title={ __( 'Reguły układu', 'pw-theme' ) }
			>
				<Flex direction="column" gap={ 4 } align="stretch">
					<Ostrzezenia warnings={ warnings } />
					<CheckboxControl
						__nextHasNoMarginBottom
						label={ __(
							'Wyłącz reguły punktów kontaktu',
							'pw-theme'
						) }
						help={
							kontakt
								? __(
										'Strona Kontakt (typ w schemie): reguły punktów kontaktu są wyłączone.',
										'pw-theme'
									)
								: __(
										'Dla stron bez paska CTA, np. Polityka prywatności. Pozostałe reguły działają dalej.',
										'pw-theme'
									)
						}
						checked={ rytmWylaczony( meta ?? {} ) }
						disabled={ kontakt }
						onChange={ ( checked ) =>
							setMeta( {
								...meta,
								[ REGULY_KEY ]: checked ? REGULY_WYLACZONE : '',
							} )
						}
					/>
				</Flex>
			</PluginDocumentSettingPanel>
			<PluginPrePublishPanel
				title={ __( 'Reguły układu', 'pw-theme' ) }
				initialOpen={ warnings.length > 0 }
			>
				<Ostrzezenia warnings={ warnings } />
			</PluginPrePublishPanel>
		</>
	);
}

export default function Panel() {
	const postType = useSelect(
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);
	return postType === 'page' ? <Reguly /> : null;
}
