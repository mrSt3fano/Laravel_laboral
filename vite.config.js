import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                'resources/js/app.js',
                'resources/css/css_job/main.css',
                'resources/css/css_job/filters.css',
                'resources/css/css_job/profile.css',
                'resources/js/js-job/app.js',
                'resources/js/js-job/cv-upload.js',
                'resources/js/js-job/filters.js',
                'resources/js/js-job/jobs.js',
                'resources/js/js-job/profile.js',
                'resources/js/js-data-job/jobs-sample.js'],
            refresh: true,
        }),
    ],
});
