/**
 * Fixed structure of pw/checklist-pair (#59): `--no` column, then `--yes`, each an H3 and a
 * core/list with the theme style `check-no` / `check-yes`. render.php wraps them in columns.
 * Pure module (no editor imports) so Vitest can check it.
 */
import { __ } from '@wordpress/i18n';

export const TEMPLATE_LOCK = 'insert';

export const TEMPLATE = [
	[
		'core/heading',
		{ level: 3, content: __( 'Czego unikamy', 'pw-theme' ) },
	],
	[
		'core/list',
		{ className: 'is-style-check-no' },
		[
			[
				'core/list-item',
				{
					placeholder: __(
						'Czego unikamy na zajęciach…',
						'pw-theme'
					),
				},
			],
		],
	],
	[ 'core/heading', { level: 3, content: __( 'Co robimy', 'pw-theme' ) } ],
	[
		'core/list',
		{ className: 'is-style-check-yes' },
		[
			[
				'core/list-item',
				{ placeholder: __( 'Co robimy na zajęciach…', 'pw-theme' ) },
			],
		],
	],
];
