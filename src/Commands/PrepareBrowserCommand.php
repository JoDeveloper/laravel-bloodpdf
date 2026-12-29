<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Commands;

use Illuminate\Console\Command;
use JoDeveloper\LaravelPdf\Browser\BrowserRuntime;
use JoDeveloper\LaravelPdf\RenderException;

final class PrepareBrowserCommand extends Command
{
    protected $signature = 'bloodpdf:prepare-browser';

    protected $description = 'Download and verify the private browser for Browser and Exact mode';

    public function handle(BrowserRuntime $runtime): int
    {
        try {
            $path = $runtime->prepare();
        } catch (RenderException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('BloodPDF browser is ready.');
        $this->line($path);

        return self::SUCCESS;
    }
}
