'use strict';

var babel = require('gulp-babel'),
    browserSync = require('browser-sync'),
    cleanCSS = require('gulp-clean-css'),
    gulp = require('gulp'),
    gutil = require('gulp-util'),
    image = require('gulp-image'),
    prefixer = require('gulp-autoprefixer'),
    rigger = require('gulp-rigger'),
    rimraf = require('rimraf'),
    sass = require('gulp-sass'),
    sourcemaps = require('gulp-sourcemaps'),
    strip = require('gulp-strip-comments'),
    //uglify = require('gulp-uglify'),
    watch = require('gulp-watch');

function swallowError(error) {

    // If you want details of the error in the console
    console.log(error.toString());

    this.emit('end');
}

var folders = {
    src: '.src/',
    dst: 'assets/'
}

var path = {
    build: {
        js: folders.dst + 'js/',
        css: folders.dst + 'css/',
    },
    src: {
        js: folders.src + 'js/*.js',
        css: folders.src + 'sass/main.scss',
    },
    watch: {
        js: folders.src + 'js/**/*.js',
        css: folders.src + 'sass/**/*.scss'
    },
    clean: ['js', 'css'],
    node: 'node_modules'
};

// gulp.task('js:build', async function () {
//     gulp.src(path.src.js)
//         .pipe(babel({
//             presets: ['env']
//         }))
//         .on('error', swallowError)
//         .pipe(rigger())
//         .pipe(strip())
//         .pipe(sourcemaps.init())
//         //.pipe(uglify())
//         .on('error', gutil.log)
//         .pipe(sourcemaps.write('/'))
//         .pipe(gulp.dest(path.build.js))
//         .pipe(browserSync.reload({
//             stream: true
//         }));
// });

gulp.task('styles:build', async function () {
    gulp.src(path.src.css)
        .pipe(sourcemaps.init())
        .pipe(sass({
            includePaths: [path.src.css],
            outputStyle: 'compressed',
            sourceMap: true,
            errLogToConsole: true
        }))
        .on('error', swallowError)
        .pipe(prefixer())
        .pipe(cleanCSS({ level: { 1: { specialComments: 0 } } }))
        .pipe(sourcemaps.write('/'))
        .pipe(gulp.dest(path.build.css))
        .pipe(browserSync.reload({
            stream: true
        }));
});

gulp.task('clean', function (cb) {
    for (var i = 0; i < path.clean.length; i++) {
        rimraf(path.clean[i], cb);
    }
});

gulp.task('build', gulp.parallel(
    // 'js:build',
    'styles:build'
));

const watchTask = function() {
    watch(path.watch.css, gulp.series('styles:build'), function() { browserSync.reload(); })
    // watch(path.watch.js, gulp.series('js:build'), function() { browserSync.reload(); }),
};

gulp.task('default', gulp.series(gulp.series('build'), function() {
    watchTask();
}));
