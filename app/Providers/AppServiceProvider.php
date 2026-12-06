<?php

namespace App\Providers;

use App\Contracts\InvoicePdfGeneratorInterface;
use App\Services\SimplePdfInvoiceGenerator;
use App\Tenancy\TenantContext;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra las dependencias principales en el Service Container de Laravel.
     */
    public function register(): void
    {
        $this->app->scoped(TenantContext::class, fn () => new TenantContext);
        $this->app->bind(InvoicePdfGeneratorInterface::class, SimplePdfInvoiceGenerator::class);
    }

    public function boot(): void
    {
        //
    }
}
