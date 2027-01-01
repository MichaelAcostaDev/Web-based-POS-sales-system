const { src, dest, series, parallel, watch } = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const terser = require("gulp-terser");

const paths = {
  scss: "src/scss/**/*.scss",
  js: "src/js/**/*.js"
};

function styles() {
  return src(paths.scss)
    .pipe(sass({ outputStyle: "compressed" }).on("error", sass.logError))
    .pipe(dest("public/build/css"));
}

function scripts() {
  return src(paths.js)
    .pipe(terser())
    .pipe(dest("public/build/js"));
}

function adminDist() {
  return src("node_modules/admin-lte/dist/**/*")
    .pipe(dest("public/dist"));
}

function adminPlugins() {
  return src("node_modules/admin-lte/plugins/**/*")
    .pipe(dest("public/plugins"));
}

function fontAwesome() {
  return src([
    "node_modules/@fortawesome/fontawesome-free/css/**/*",
    "node_modules/@fortawesome/fontawesome-free/webfonts/**/*"
  ], { base: "node_modules/@fortawesome/fontawesome-free" })
    .pipe(dest("public/plugins/fontawesome-free"));
}

const assets = parallel(adminDist, adminPlugins, fontAwesome);

function development() {
  watch(paths.scss, styles);
  watch(paths.js, scripts);
}

exports.styles = styles;
exports.scripts = scripts;
exports.assets = assets;
exports.build = series(parallel(styles, scripts), assets);
exports.default = series(exports.build, development);
