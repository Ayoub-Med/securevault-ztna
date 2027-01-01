<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CloudflareJwtTest extends TestCase
{
    use RefreshDatabase;

    private string $team = 'test-team.cloudflareaccess.com';
    private string $aud = 'aud-tag-123';
    private string $kid = 'test-key-1';
    private string $privateKey = '';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'ztna.require_jwt' => true,
            'ztna.team_domain' => $this->team,
            'ztna.aud' => $this->aud,
            'ztna.admin_emails' => [],
        ]);

        Cache::flush();

        $res = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        openssl_pkey_export($res, $this->privateKey);
        $details = openssl_pkey_get_details($res);

        $b64 = fn (string $bin) => rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');

        Http::fake([
            '*/cdn-cgi/access/certs' => Http::response([
                'keys' => [[
                    'kty' => 'RSA',
                    'alg' => 'RS256',
                    'use' => 'sig',
                    'kid' => $this->kid,
                    'n' => $b64($details['rsa']['n']),
                    'e' => $b64($details['rsa']['e']),
                ]],
            ]),
        ]);
    }

    private function token(array $override = []): string
    {
        $payload = array_merge([
            'iss' => 'https://'.$this->team,
            'aud' => [$this->aud],
            'email' => 'alice@ump.ac.ma',
            'iat' => time(),
            'exp' => time() + 600,
        ], $override);

        return JWT::encode($payload, $this->privateKey, 'RS256', $this->kid);
    }

    private function tokenWithKid(string $kid): string
    {
        return JWT::encode([
            'iss' => 'https://'.$this->team,
            'aud' => [$this->aud],
            'email' => 'alice@ump.ac.ma',
            'iat' => time(),
            'exp' => time() + 600,
        ], $this->privateKey, 'RS256', $kid);
    }

    private function makeUser(string $status): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'alice',
            'email' => 'alice@ump.ac.ma',
            'role' => 'employe',
            'status' => $status,
        ])->save();

        return $user;
    }

    public function test_sans_jwt_acces_refuse(): void
    {
        $this->get('/dashboard')->assertStatus(403);
    }

    public function test_header_email_falsifie_ne_suffit_pas(): void
    {
        $this->withHeaders(['Cf-Access-Authenticated-User-Email' => 'pirate@evil.com'])
            ->get('/dashboard')
            ->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'pirate@evil.com']);
    }

    public function test_jwt_reste_obligatoire_hors_local_meme_si_config_desactivee(): void
    {
        config([
            'app.env' => 'production',
            'ztna.require_jwt' => false,
        ]);

        $this->withHeaders(['Cf-Access-Authenticated-User-Email' => 'pirate@evil.com'])
            ->get('/dashboard')
            ->assertStatus(403);

        $this->assertDatabaseMissing('users', ['email' => 'pirate@evil.com']);
    }

    public function test_routes_dev_absentes_hors_local(): void
    {
        $this->assertFalse(app()->environment('local'));
        $this->assertFalse(app('router')->has('dev.as'));
        $this->assertFalse(app('router')->has('dev.reset'));

        $this->get('/dev/reset')->assertNotFound();
    }

    public function test_jwt_valide_cree_un_compte_en_attente(): void
    {
        // Identité vérifiée, mais un nouveau compte doit être approuvé par un administrateur
        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token()])
            ->get('/dashboard')
            ->assertRedirect(route('pending'));

        $this->assertDatabaseHas('users', ['email' => 'alice@ump.ac.ma', 'role' => 'employe', 'status' => 'pending']);
    }

    public function test_jwt_valide_compte_actif_donne_acces(): void
    {
        $this->makeUser('active');

        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token()])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('alice@ump.ac.ma');
    }

    public function test_compte_desactive_est_refuse(): void
    {
        $this->makeUser('disabled');

        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token()])
            ->get('/dashboard')
            ->assertStatus(403);
    }

    public function test_compte_en_attente_ne_voit_pas_les_documents(): void
    {
        $this->makeUser('pending');

        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token()])
            ->get('/documents')
            ->assertRedirect(route('pending'));
    }

    public function test_jwt_mauvaise_audience_refuse(): void
    {
        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token(['aud' => ['autre-app']])])
            ->get('/dashboard')
            ->assertStatus(403);
    }

    public function test_jwt_expire_refuse(): void
    {
        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token(['exp' => time() - 3600])])
            ->get('/dashboard')
            ->assertStatus(403);
    }

    public function test_jwt_mauvais_issuer_refuse(): void
    {
        $this->withHeaders(['Cf-Access-Jwt-Assertion' => $this->token(['iss' => 'https://autre.cloudflareaccess.com'])])
            ->get('/dashboard')
            ->assertStatus(403);
    }

    public function test_cles_jwks_rechargees_seulement_pour_kid_inconnu_et_au_plus_une_fois_par_minute(): void
    {
        $verifier = app(\App\Services\CloudflareJwtVerifier::class);
        $verifier->verify($this->token());
        $unknownKidToken = $this->tokenWithKid('rotated-key');

        $firstAttemptFailed = false;
        try {
            $verifier->verify($unknownKidToken);
        } catch (\UnexpectedValueException $e) {
            $firstAttemptFailed = true;
        }

        $secondAttemptFailed = false;
        try {
            $verifier->verify($unknownKidToken);
        } catch (\UnexpectedValueException $e) {
            $secondAttemptFailed = true;
        }

        $this->assertTrue($firstAttemptFailed);
        $this->assertTrue($secondAttemptFailed);
        $this->assertCount(2, Http::recorded());
    }

    public function test_un_jwt_expire_avec_un_kid_connu_ne_recharge_pas_les_cles(): void
    {
        $verifier = app(\App\Services\CloudflareJwtVerifier::class);
        $verifier->verify($this->token());

        $expiredTokenFailed = false;
        try {
            $verifier->verify($this->token(['exp' => time() - 3600]));
        } catch (\Firebase\JWT\ExpiredException $e) {
            $expiredTokenFailed = true;
        }

        $this->assertTrue($expiredTokenFailed);
        $this->assertCount(1, Http::recorded());
    }
}
