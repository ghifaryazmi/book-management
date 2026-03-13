<?php

namespace App\Providers;

use App\Repositories\AuthorRepository;
use App\Repositories\BookRepository;
use App\Repositories\Interfaces\AuthorRepositoryInterface;
use App\Repositories\Interfaces\BookRepositoryInterface;
use App\Repositories\Interfaces\PublisherRepositoryInterface;
use App\Repositories\PublisherRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PublisherRepositoryInterface::class , PublisherRepository::class);
        $this->app->bind(AuthorRepositoryInterface::class , AuthorRepository::class);
        $this->app->bind(BookRepositoryInterface::class , BookRepository::class);
    }

    public function boot(): void
    {
    //
    }
}