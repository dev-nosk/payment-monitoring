<?php

namespace App\Providers;

use App\Services\Contracts\PaymentRepositoryInterface;
use App\Services\Contracts\PaymentServiceInterface;
use App\Services\PaymentRepository;
use App\Services\PaymentService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        PaymentRepositoryInterface::class => PaymentRepository::class,
        PaymentServiceInterface::class    => PaymentService::class,
    ];
}
