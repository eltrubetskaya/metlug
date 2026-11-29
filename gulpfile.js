'use strict'

const { src, dest, series, parallel, watch: watchFiles } = require('gulp')
const concat = require('gulp-concat')
const sass = require('gulp-sass')(require('sass'))

const BUILD = './public/build'

// Binary assets (images, fonts) must be read without text encoding in gulp 5,
// otherwise they are corrupted on copy.
const BINARY = { encoding: false }

const SASS_OPTIONS = {
  style: 'compressed',
  loadPaths: ['./node_modules/bootstrap/scss'],
  quietDeps: true,
  // slick-carousel's own SCSS predates Dart Sass 2; these are harmless warnings.
  silenceDeprecations: ['global-builtin', 'slash-div'],
}

// In watch mode a Sass error is logged instead of stopping the watcher;
// in a one-off build it fails the build.
let watching = false

function compileSass (globs) {
  const compiler = sass(SASS_OPTIONS)
  if (watching) compiler.on('error', sass.logError)
  return src(globs, { sourcemaps: true })
    .pipe(compiler)
    .pipe(dest(`${BUILD}/css`, { sourcemaps: true }))
}

// --- CSS ---------------------------------------------------------------

function styles () {
  return compileSass('./assets/scss/main.scss')
}

function css () {
  return src('./assets/css/*.css')
    .pipe(dest(`${BUILD}/css`))
}

function nodeBootstrapCss () {
  return src('./node_modules/startbootstrap-agency/vendor/bootstrap/css/*.css')
    .pipe(dest(`${BUILD}/css`))
}

function slickStyles () {
  return compileSass([
    './node_modules/slick-carousel/slick/slick.scss',
    './node_modules/slick-carousel/slick/slick-theme.scss',
  ])
}

function nodeFontawesomeCss () {
  return src([
    './node_modules/startbootstrap-agency/vendor/fontawesome-free/css/*.css',
    './node_modules/@fortawesome/fontawesome-free/css/all.css',
  ])
    .pipe(dest(`${BUILD}/css`))
}

// --- Fonts -------------------------------------------------------------

function fonts () {
  return src([
    './assets/fonts/*',
    './node_modules/@fortawesome/fontawesome-free/webfonts/*',
    './node_modules/slick-carousel/slick/fonts/*',
  ], { ...BINARY, allowEmpty: true })
    .pipe(dest(`${BUILD}/webfonts`))
}

function slickFonts () {
  return src('./node_modules/slick-carousel/slick/fonts/*', BINARY)
    .pipe(dest(`${BUILD}/css/fonts`))
}

// --- JS ----------------------------------------------------------------

function js () {
  return src('./assets/js/*.js')
    .pipe(dest(`${BUILD}/js`))
}

function slickJs () {
  return src('./node_modules/slick-carousel/slick/slick.min.js')
    .pipe(dest(`${BUILD}/js`))
}

function nodeJs () {
  return src('./node_modules/startbootstrap-agency/js/*.js')
    .pipe(dest(`${BUILD}/js`))
}

function libsJs () {
  return src([
    './node_modules/jquery/dist/jquery.min.js',
    './node_modules/bootstrap/dist/js/bootstrap.min.js',
    './node_modules/bootstrap-validator/dist/validator.js',
    './node_modules/@fortawesome/fontawesome-free/js/all.js',
  ])
    .pipe(concat('libs.js'))
    .pipe(dest(`${BUILD}/js`))
}

function nodeLibsJs () {
  return src([
    './node_modules/startbootstrap-agency/vendor/jquery/jquery.min.js',
    './node_modules/startbootstrap-agency/vendor/bootstrap/js/bootstrap.min.js',
    './node_modules/startbootstrap-agency/vendor/jquery-easing/jquery.easing.min.js',
  ])
    .pipe(concat('node-libs.js'))
    .pipe(dest(`${BUILD}/js`))
}

// --- Images ------------------------------------------------------------

function nodeImages () {
  return src('./node_modules/startbootstrap-agency/img/**/*', BINARY)
    .pipe(dest(`${BUILD}/img`))
}

// Runs after nodeImages so the project's own images win on name clashes.
function images () {
  return src('./assets/images/*', BINARY)
    .pipe(dest(`${BUILD}/img`))
}

// --- Composite tasks ---------------------------------------------------

const build = parallel(
  series(nodeImages, images),
  nodeLibsJs,
  nodeJs,
  nodeFontawesomeCss,
  nodeBootstrapCss,
  libsJs,
  styles,
  css,
  js,
  fonts,
  slickJs,
  slickStyles,
  slickFonts,
)

function startWatching (done) {
  watching = true
  done()
}

function watchSources () {
  watchFiles('./assets/scss/**/*.scss', styles)
  watchFiles('./assets/css/**/*.css', css)
  watchFiles('./assets/js/**/*.js', js)
  watchFiles('./assets/images/*', images)
}

exports.styles = styles
exports.css = css
exports.js = js
exports.images = series(nodeImages, images)
exports.build = build
exports.watch = series(startWatching, build, watchSources)
exports.default = build
