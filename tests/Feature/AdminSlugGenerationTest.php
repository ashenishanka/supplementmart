<?php

namespace Tests\Feature;

use App\Filament\Resources\Brands\Pages\CreateBrand;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Products\Pages\CreateProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminSlugGenerationTest extends TestCase
{
    use RefreshDatabase;

    public static function createPages(): array
    {
        return [
            'brand' => [CreateBrand::class],
            'category' => [CreateCategory::class],
            'product' => [CreateProduct::class],
        ];
    }

    #[DataProvider('createPages')]
    public function test_slug_follows_name_and_clearing_name_does_not_error(string $page): void
    {
        $this->withoutExceptionHandling();

        Livewire::test($page)
            ->set('data.name', 'Hello World')
            ->assertSet('data.slug', 'hello-world')
            ->set('data.name', null)
            ->assertSet('data.slug', '');
    }
}
