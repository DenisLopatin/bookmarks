import path from "path";
import MiniCssExtractPlugin from "mini-css-extract-plugin";
import RemovePlugin from "remove-files-webpack-plugin";
import { CleanWebpackPlugin } from "clean-webpack-plugin";

const PATH_TO_SCRIPTS = 'frontend/public/scripts/';
const PATH_TO_CSS = 'frontend/public/css/';
const CSS_OUTPUT = '../../css/style';

module.exports = {
    mode: 'production',
    entry: {
        homepage: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/homepage/main.js`),
        catalog: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/catalog/main.js`),
        [CSS_OUTPUT]: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/sass_compile/main.js`),
    },
    output: {
        path: path.resolve(__dirname, `${PATH_TO_SCRIPTS}/app`),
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
            },
            {
                test: /\.s[ac]ss$/i,
                use: [
                    MiniCssExtractPlugin.loader,
                    "css-loader",
                    "sass-loader",
                ],
            },
        ]
    },
    plugins: [
        new CleanWebpackPlugin(),
        new MiniCssExtractPlugin({
            filename: "[name].css",
            chunkFilename: "[id].css",
        }),
        new RemovePlugin({
            after: {
                root: PATH_TO_CSS,
                include: ['style.js'],
                trash: true
            }
        }),
    ],
};
