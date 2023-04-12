import path from "path";
import { CleanWebpackPlugin } from "clean-webpack-plugin";

const PATH_TO_SCRIPTS = 'frontend/public/scripts/';

module.exports = {
    mode: 'production',
    entry: {
        homepage: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/homepage/main.js`),
        catalog: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/catalog/main.js`),
    },
    output: {
        path: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/__build`),
        filename: '[name].js',
    },
    module: {
        rules: [
            {
                test: /\.(?:js|mjs|cjs)$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                        presets: [
                            ['@babel/preset-env', { targets: "defaults" }]
                        ]
                    }
                }
            }
        ]
    },
    plugins: [
        new CleanWebpackPlugin(),
    ],
};
