<?php

namespace Tests\Unit;

use App\Models\User;
use App\Support\Permissions;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    private function user(string $role, ?array $extras = null): User
    {
        $u = new User();
        $u->role = $role;
        $u->permissions = $extras === null ? null : json_encode($extras);

        return $u;
    }

    public function test_employe_n_a_aucun_droit_par_defaut(): void
    {
        $u = $this->user('employe');

        $this->assertFalse(Permissions::has($u, 'documents.upload'));
        $this->assertFalse(Permissions::has($u, 'security.view'));
        $this->assertFalse(Permissions::has($u, 'audit.view'));
    }

    public function test_un_droit_accorde_a_la_main_est_pris_en_compte(): void
    {
        $u = $this->user('employe', ['documents.upload']);

        $this->assertTrue(Permissions::has($u, 'documents.upload'));
        $this->assertFalse(Permissions::has($u, 'documents.delete'));
    }

    public function test_manager_voit_la_securite_mais_pas_l_audit(): void
    {
        $u = $this->user('manager');

        $this->assertTrue(Permissions::has($u, 'security.view'));
        $this->assertFalse(Permissions::has($u, 'audit.view'));
    }

    public function test_admin_a_tous_les_droits(): void
    {
        $u = $this->user('admin');

        foreach (array_keys(Permissions::LABELS) as $key) {
            $this->assertTrue(Permissions::has($u, $key));
        }
    }

    public function test_droit_inconnu_dans_le_json_est_ignore(): void
    {
        $u = $this->user('employe', ['n.importe.quoi']);

        $this->assertSame([], Permissions::extras($u));
    }
}
