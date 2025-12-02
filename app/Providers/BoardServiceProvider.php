<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kanban\Domain\Boards\BoardRepository;
use Kanban\Infrastructure\Boards\EloquentBoardRepository;
use Kanban\Domain\Boards\ColumnRepository;
use Kanban\Infrastructure\Boards\EloquentColumnRepository;

class BoardServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            BoardRepository::class,
            EloquentBoardRepository::class
        );

        $this->app->bind(
            ColumnRepository::class,
            EloquentColumnRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}