/**
 * Shared DS stylesheet (#41) → build/styles/index.css, enqueued by inc/styles.php on the
 * front end and in the editor canvas. Values come only from theme.json tokens (ADR 0003).
 * Per-block files in `blocks/` are separate entries (webpack.config.js), loaded with their block.
 */
import './context.css';
import './utilities.css';
import './layout.css';
import './typography.css';
import './buttons.css';
import './components.css';
import './prose.css';
import './blocks.css';
import './icons.css';
import './checklist.css';
import './footer.css';
