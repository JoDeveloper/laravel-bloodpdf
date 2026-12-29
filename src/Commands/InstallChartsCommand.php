<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Commands;

use Illuminate\Console\Command;
use JoDeveloper\LaravelPdf\Charts\ChartInstaller;

final class InstallChartsCommand extends Command
{
    protected $signature = 'bloodpdf:install-charts';

    protected $description = 'Install the BloodPDF native chart renderer for this platform';

    public function handle(ChartInstaller $installer): int
    {
        if ($installer->install()) {
            $this->info('BloodPDF chart renderer installed.');
        } else {
            $this->line('BloodPDF chart renderer is already installed.');
        }

        return self::SUCCESS;
    }
}
