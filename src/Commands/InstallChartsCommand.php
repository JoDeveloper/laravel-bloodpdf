<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Commands;

use Illuminate\Console\Command;
use JoDeveloper\LaravelPdf\Charts\ChartInstaller;

final class InstallChartsCommand extends Command
{
    protected $signature = 'bloodpdf:install-charts';

    protected $description = 'Verify the bundled BloodPDF chart renderer for this platform';

    public function handle(ChartInstaller $installer): int
    {
        $installer->verify();
        $this->info('BloodPDF chart renderer is ready.');

        return self::SUCCESS;
    }
}
