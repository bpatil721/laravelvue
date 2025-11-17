const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js/app.js')   // Compile Vue entry file
   .vue({ version: 3 })                      // Enable Vue 3 support
   .postCss('resources/css/app.css', 'public/css') // Compile CSS (optional)

   // Copy static assets
   .copyDirectory('Modules/Backend/resources/assets/backend', 'public/assets/backend')
   
   .copyDirectory('resources/assets/css', 'public/assets/css')
   .copyDirectory('resources/assets/lib', 'public/assets/lib')
   .copyDirectory('resources/assets/js', 'public/assets/js')
//    .copyDirectory('resources/assets/plugins','public/assets/plugins')
//    .copyDirectory('resources/assets/vendor','public/assets/vendor')
   .override(config => {
    config.resolve.extensions = ['.*', '.wasm', '.mjs', '.js', '.jsx', '.json', '.vue'];
});
