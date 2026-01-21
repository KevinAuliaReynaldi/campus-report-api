<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class FakultasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_all_fakultas()
    {
        DB::insert('INSERT INTO fakultas (nama, created_at, updated_at) VALUES (?, ?, ?)', ['Fakultas Teknik', now(), now()]);
        DB::insert('INSERT INTO fakultas (nama, created_at, updated_at) VALUES (?, ?, ?)', ['Fakultas Ekonomi', now(), now()]);

        $response = $this->getJson('/api/fakultas');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'nama', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonCount(2, 'data');
    }

    public function test_can_create_fakultas()
    {
        $data = ['nama' => 'Fakultas Ilmu Komputer'];

        $response = $this->postJson('/api/fakultas', $data);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Fakultas created successfully.',
                'data' => ['nama' => 'Fakultas Ilmu Komputer']
            ]);

        $this->assertDatabaseHas('fakultas', ['nama' => 'Fakultas Ilmu Komputer']);
    }

    public function test_can_show_fakultas()
    {
        DB::insert('INSERT INTO fakultas (nama, created_at, updated_at) VALUES (?, ?, ?)', ['Fakultas Teknik', now(), now()]);
        $id = DB::getPdo()->lastInsertId();

        $response = $this->getJson("/api/fakultas/{$id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => ['nama' => 'Fakultas Teknik']
            ]);
    }

    public function test_can_update_fakultas()
    {
        DB::insert('INSERT INTO fakultas (nama, created_at, updated_at) VALUES (?, ?, ?)', ['Fakultas Teknik', now(), now()]);
        $id = DB::getPdo()->lastInsertId();

        $data = ['nama' => 'Fakultas Teknik Updated'];

        $response = $this->putJson("/api/fakultas/{$id}", $data);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Fakultas updated successfully.',
                'data' => ['nama' => 'Fakultas Teknik Updated']
            ]);

        $this->assertDatabaseHas('fakultas', ['nama' => 'Fakultas Teknik Updated']);
    }

    public function test_can_delete_fakultas()
    {
        DB::insert('INSERT INTO fakultas (nama, created_at, updated_at) VALUES (?, ?, ?)', ['Fakultas Teknik', now(), now()]);
        $id = DB::getPdo()->lastInsertId();

        $response = $this->deleteJson("/api/fakultas/{$id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Fakultas deleted successfully.'
            ]);

        $this->assertDatabaseMissing('fakultas', ['id' => $id]);
    }

    public function test_validation_error()
    {
        $response = $this->postJson('/api/fakultas', []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['nama']
            ]);
    }
}
