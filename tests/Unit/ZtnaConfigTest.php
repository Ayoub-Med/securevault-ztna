<?php

namespace Tests\Unit;

use Tests\TestCase;

class ZtnaConfigTest extends TestCase
{
    public function test_admin_emails_sont_normalises_en_minuscules(): void
    {
        $previous = $_SERVER['ZTNA_ADMIN_EMAILS'] ?? null;
        $_SERVER['ZTNA_ADMIN_EMAILS'] = ' Admin@Example.com, SECOND@Example.com ';

        try {
            $config = require config_path('ztna.php');
        } finally {
            if ($previous === null) {
                unset($_SERVER['ZTNA_ADMIN_EMAILS']);
            } else {
                $_SERVER['ZTNA_ADMIN_EMAILS'] = $previous;
            }
        }

        $this->assertSame(['admin@example.com', 'second@example.com'], $config['admin_emails']);
    }

}
