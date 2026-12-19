<?php

namespace Tests\Feature;

use App\Models\Resep;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiJwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_bearer_token_for_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type'])
            ->assertJsonPath('token_type', 'bearer');

        $this->withToken($response->json('access_token'))
            ->getJson('/api/programs')
            ->assertOk();
    }

    public function test_login_rejects_unknown_users_and_incorrect_passwords(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        foreach ([
            ['email' => 'user@example.com', 'password' => 'incorrect'],
            ['email' => 'missing@example.com', 'password' => 'password'],
        ] as $credentials) {
            $this->postJson('/api/login', $credentials)
                ->assertUnauthorized()
                ->assertJson(['message' => 'Invalid credentials.']);
        }
    }

    public function test_program_api_rejects_requests_without_a_token(): void
    {
        $payload = [
            'judul' => 'Nasi Goreng',
            'kategori' => 'Makan Siang',
            'bahan' => 'Nasi',
            'langkah' => 'Masak nasi.',
        ];

        $this->getJson('/api/programs')->assertUnauthorized();
        $this->postJson('/api/programs', $payload)->assertUnauthorized();
        $this->putJson('/api/programs/1', $payload)->assertUnauthorized();
        $this->deleteJson('/api/programs/1')->assertUnauthorized();
        $this->getJson('/api/resep')->assertUnauthorized();
    }

    public function test_program_api_rejects_an_invalid_token(): void
    {
        $this->withToken('invalid-token')
            ->getJson('/api/programs')
            ->assertUnauthorized()
            ->assertJson(['message' => 'Token is invalid.']);
    }

    public function test_valid_token_can_access_program_crud_endpoints(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $token = app(JwtTokenService::class)->issue($user);
        $resep = Resep::create([
            'judul' => 'Nasi Goreng',
            'kategori' => 'Makan Siang',
            'bahan' => 'Nasi',
            'langkah' => 'Masak nasi.',
        ]);
        $payload = [
            'judul' => 'Nasi Goreng Spesial',
            'kategori' => 'Makan Siang',
            'bahan' => 'Nasi dan telur',
            'langkah' => 'Masak nasi dan telur.',
        ];

        $this->withToken($token)->getJson('/api/programs')->assertOk();
        $created = $this->withToken($token)->post('/api/programs', $payload + [
            'image' => $this->fakePng('resep.png'),
        ], ['Accept' => 'application/json'])->assertCreated();
        $this->withToken($token)->putJson('/api/programs/'.$resep->id, $payload)->assertOk();

        $createdId = $created->json('data.id');
        $imagePath = $created->json('data.image');
        Storage::disk('public')->assertExists($imagePath);

        $this->withToken($token)->deleteJson('/api/programs/'.$createdId)->assertOk();
        Storage::disk('public')->assertMissing($imagePath);
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pngContent());
    }

    private function pngContent(): string
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lqAAAAAASUVORK5CYII=',
            true
        );

        if ($content === false) {
            throw new \RuntimeException('The test PNG fixture could not be decoded.');
        }

        return $content;
    }
}
