<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_user_with_photo()
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('profile.jpg');

        $data = [
            'name' => 'John Doe',
            'nim' => '12345678',
            'email' => 'john@example.com',
            'password' => 'password',
            'role' => 'mahasiswa',
            'profile_photo' => $file
        ];

        $response = $this->postJson('/api/users', $data);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'User created successfully.',
                'data' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com'
                ]
            ]);

        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
        
        // Verify file upload
        // Note: Since we use raw SQL, we need to check the DB to get the path
        $user = DB::select('SELECT * FROM users WHERE email = ?', ['john@example.com'])[0];
        Storage::disk('public')->assertExists($user->profile_photo);
    }

    public function test_validation_unique_email()
    {
        DB::insert('INSERT INTO users (name, nim, email, password, role, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)', 
            ['Jane Doe', '87654321', 'jane@example.com', 'password', 'mahasiswa', now(), now()]);

        $data = [
            'name' => 'John Doe',
            'nim' => '12345678',
            'email' => 'jane@example.com', // Duplicate email
            'password' => 'password',
            'role' => 'mahasiswa'
        ];

        $response = $this->postJson('/api/users', $data);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['email']
            ]);
    }
}
