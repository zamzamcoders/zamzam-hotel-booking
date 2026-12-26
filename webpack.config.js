const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const path = require('path');
module.exports = {
    ...defaultConfig,
    entry: {
        dashboard: path.resolve(__dirname, 'resources/js/dashboard/index.jsx'),
        settings:  path.resolve(__dirname, 'resources/js/settings/index.jsx'),
        calendar:  path.resolve(__dirname, 'resources/js/calendar/index.jsx'),
    },
    output: { ...defaultConfig.output, path: path.resolve(__dirname, 'build') },
};