<?php

namespace App\Providers;

use App\Services\Prometheus\PrometheusService;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void{

        $this->app->singleton( PrometheusService::class, PrometheusService::class );
    
        $this->app->bind(
            \App\Interfaces\ClientRepositoryInterface::class,
            \App\Repositories\ClientRepository::class,
        );
        $this->app->bind(
            \App\Interfaces\AuditInterface::class,
            \App\Repositories\AuditRepository::class,
        );
        $this->app->bind(
            \App\Interfaces\StorageInterface::class,
            \App\Services\StorageService::class
        );
        $this->app->bind(
            \App\Interfaces\AuthsInterface::class,
            \App\Repositories\AuthsRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ExternalProcedurePort::class,
            \App\Repositories\ExternalProceduresRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ProfesionalSenderPort::class,
            \App\Repositories\ProfesionalSenderRepository::class
        );
        $this->app->bind(
            \App\Kafka\Ports\QueuePort::class,
            \App\Services\QueueService::class
        );
        $this->app->bind(
            \App\Interfaces\TarifePort::class,
            \App\Repositories\TarifeRepository::class
        );
        $this->app->bind(
            \App\Interfaces\AuthsDocumentsPort::class,
            \App\Repositories\AuthsDocumentsRepository::class
        );
        $this->app->bind(
            \App\Interfaces\UserPort::class,
            \App\Repositories\UserRepository::class
        );
        $this->app->bind(
            \App\Interfaces\CapacitacionMediaPort::class,
            \App\Repositories\CapacitacionMediaRepository::class
        );
        $this->app->bind(
            \App\Interfaces\AgreementsPort::class,
            \App\Repositories\AgreementsRepository::class
        );
        $this->app->bind(
            \App\Interfaces\EpsPort::class,
            \App\Repositories\EpsRepository::class
        );
        $this->app->bind(
            \App\Interfaces\ClientPort::class,
            \App\Repositories\ClientRepo::class
        );
        $this->app->bind(
            \App\Interfaces\DocumentPort::class,
            \App\Repositories\DocumentRepository::class
        );
        $this->app->bind(
            \App\Interfaces\RegimenPort::class,
            \App\Repositories\RegimenRepository::class
        );
        $this->app->bind(
            \App\Persistence\Ports\DatabasePort::class,
            \App\Persistence\Services\Repository::class
        );
        $this->app->bind(
            \App\Persistence\Ports\MetricsPort::class,
            \App\Persistence\Services\PrometheusMetricsAdapter::class
        );
        $this->app->bind(
            \App\Interfaces\PoliciesAgreePort::class,
            \App\Repositories\PoliciesAgreeRepository::class
        );
        $this->app->bind(
            \App\Interfaces\StorageInterface::class,
            \App\Services\StorageService::class
        );
        $this->app->bind(
            \App\Files\Ports\PdfJoinerPort::class,
            \App\Files\Services\PdfJoinerService::class

        );
        $this->app->bind(
            \App\Interfaces\ClientDocumentPort::class,
            \App\Repositories\ClientDocumentRepository::class
        );
        $this->app->bind(
            \App\Whatsapp\Ports\WhatsappPort::class,
            \App\Whatsapp\Services\WhatsappService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
