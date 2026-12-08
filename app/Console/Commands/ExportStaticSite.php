<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ExportStaticSite extends Command
{
    protected $signature = 'site:export {--output=docs : Output directory relative to project root}';

    protected $description = 'Export all Sapi Murah storefront routes and compiled assets into standalone static HTML for GitHub Pages.';

    public function handle(Kernel $kernel): int
    {
        $outputDir = base_path($this->option('output'));

        if (! File::exists(public_path('build/manifest.json'))) {
            $this->error('Vite build manifest not found. Run "npm run build" before exporting.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists($outputDir);
        File::cleanDirectory($outputDir);

        // Copy compiled Vite assets and static cattle illustrations
        File::copyDirectory(public_path('build'), $outputDir . DIRECTORY_SEPARATOR . 'build');
        if (File::isDirectory(public_path('images'))) {
            File::copyDirectory(public_path('images'), $outputDir . DIRECTORY_SEPARATOR . 'images');
        }
        if (File::exists(public_path('favicon.ico'))) {
            File::copy(public_path('favicon.ico'), $outputDir . DIRECTORY_SEPARATOR . 'favicon.ico');
        }

        // Prevent GitHub Pages Jekyll from skipping folders/assets
        File::put($outputDir . DIRECTORY_SEPARATOR . '.nojekyll', '');

        $pages = [
            ['uri' => '/', 'target' => 'index.html', 'prefix' => './'],
            ['uri' => '/syarat-qurban', 'target' => 'syarat-qurban/index.html', 'prefix' => '../'],
        ];

        foreach (config('qurban.cattle', []) as $cow) {
            $pages[] = [
                'uri' => '/sapi/' . $cow['slug'],
                'target' => 'sapi/' . $cow['slug'] . '/index.html',
                'prefix' => '../../',
            ];
        }

        foreach ($pages as $page) {
            $request = Request::create('http://localhost' . $page['uri'], 'GET');
            $response = $kernel->handle($request);
            $status = $response->getStatusCode();
            $kernel->terminate($request, $response);

            if ($status !== 200) {
                $this->error("Failed to render {$page['uri']} (HTTP {$status}).");

                return self::FAILURE;
            }

            $html = $this->rewriteToStaticHtml($response->getContent(), $page['prefix']);
            $targetPath = $outputDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $page['target']);
            File::ensureDirectoryExists(dirname($targetPath));
            File::put($targetPath, $html);

            $this->line("Exported {$page['uri']} -> {$this->option('output')}/{$page['target']}");
        }

        $this->info('Static HTML export completed in: ' . $outputDir);

        return self::SUCCESS;
    }

    /**
     * Convert Laravel absolute/root URLs into depth-aware relative links for GitHub Pages.
     */
    private function rewriteToStaticHtml(string $html, string $prefix): string
    {
        $html = str_replace('<html lang="id">', '<html lang="id" data-static-export="true">', $html);

        // Strip trailing slash from base URL occurrences so replacements stay uniform
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');
        $origins = array_unique([$baseUrl, 'http://localhost', 'http://127.0.0.1']);

        foreach ($origins as $origin) {
            $html = str_replace($origin . '/build/', $prefix . 'build/', $html);
            $html = str_replace($origin . '/images/', $prefix . 'images/', $html);
            $html = str_replace($origin . '/favicon.ico', $prefix . 'favicon.ico', $html);

            $html = preg_replace(
                '#' . preg_quote($origin, '#') . '/sapi/([a-zA-Z0-9\-_]+)#',
                $prefix . 'sapi/$1/index.html',
                $html
            );

            $html = str_replace($origin . '/syarat-qurban', $prefix . 'syarat-qurban/index.html', $html);
            $html = str_replace($origin . '/pesan', '#receipt-container', $html);
            $html = str_replace('href="' . $origin . '/#', 'href="' . $prefix . 'index.html#', $html);
            $html = str_replace('href="' . $origin . '#"', 'href="' . $prefix . 'index.html#"', $html);
            $html = str_replace('href="' . $origin . '#', 'href="' . $prefix . 'index.html#', $html);
            $html = str_replace('href="' . $origin . '/"', 'href="' . $prefix . 'index.html"', $html);
            $html = str_replace('href="' . $origin . '"', 'href="' . $prefix . 'index.html"', $html);
        }

        // Also catch root-relative Vite /build/ or /images/ references if emitted
        $html = str_replace('"/build/', '"' . $prefix . 'build/', $html);
        $html = str_replace('"/images/', '"' . $prefix . 'images/', $html);

        return $html;
    }
}
