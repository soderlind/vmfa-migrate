/**
 * ESLint flat config: wp-scripts defaults, plus .jsx files (not matched by default).
 */
const config = require('@wordpress/scripts/config/eslint.config.cjs');

module.exports = [...config, { files: ['**/*.jsx'] }];
