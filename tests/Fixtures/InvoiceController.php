<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Tests\Fixtures;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class InvoiceController
{
    public function __construct(private readonly Request $request) {}

    public function __invoke(string $number): View
    {
        return view('invoice', ['number' => $number.' '.$this->request->query('period')]);
    }
}
