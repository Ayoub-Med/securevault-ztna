<?php

namespace Tests\Feature;

use App\Http\Middleware\CloudflareAccess;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class UserPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_utilisateurs_est_paginee_et_garde_les_compteurs_globaux(): void
    {
        $admin = new User();
        $admin->forceFill([
            'name' => 'Administrateur',
            'email' => 'admin@example.test',
            'role' => 'admin',
            'status' => 'active',
        ])->save();

        for ($i = 1; $i <= 25; $i++) {
            $user = new User();
            $user->forceFill([
                'name' => sprintf('User %02d', $i),
                'email' => sprintf('user%02d@example.test', $i),
                'role' => 'employe',
                'status' => 'pending',
            ])->save();
        }

        $viewUsers = null;
        View::composer('users.index', function ($view) use (&$viewUsers): void {
            $viewUsers = $view->getData()['users'];
        });

        $this->actingAs($admin)
            ->withoutMiddleware(CloudflareAccess::class)
            ->get('/users')
            ->assertOk();

        $this->assertInstanceOf(LengthAwarePaginator::class, $viewUsers);
        $this->assertCount(20, $viewUsers->items());
        $this->assertSame(26, $viewUsers->total());
        $this->assertSame('User 01', $viewUsers->first()->name);
        $this->assertSame('User 20', $viewUsers->last()->name);

        $this->get('/users?page=2')->assertOk();

        $this->assertInstanceOf(LengthAwarePaginator::class, $viewUsers);
        $this->assertCount(6, $viewUsers->items());
        $this->assertSame(
            ['User 21', 'User 22', 'User 23', 'User 24', 'User 25', 'Administrateur'],
            $viewUsers->getCollection()->pluck('name')->all(),
        );
    }
}
