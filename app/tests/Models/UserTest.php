<?php

namespace Tests\Models;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    private User $user;

    // Guardamos el id del usuario de prueba para poder borrarlo después
    private ?int $testUserId = null;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    // Después de cada test, borramos lo que se haya creado
    protected function tearDown(): void
    {
        if ($this->testUserId !== null) {
            $this->user->delete($this->testUserId);
            $this->testUserId = null;
        }
    }

    public function testCreateAndGetById(): void
    {
        // Email único para no chocar con datos reales ni con otras corridas
        $email = 'test_' . uniqid() . '@example.com';

        $created = $this->user->create('Test User', $email, 30);
        $this->assertTrue($created);

        $all = $this->user->getAll();
        $found = null;

        foreach ($all as $row) {
            if ($row['email'] === $email) {
                $found = $row;
                break;
            }
        }

        $this->assertNotNull($found, 'El usuario recién creado debería aparecer en getAll()');
        $this->testUserId = (int) $found['id'];

        $byId = $this->user->getById($this->testUserId);

        $this->assertSame('Test User', $byId['name']);
        $this->assertSame($email, $byId['email']);
        $this->assertSame(30, (int) $byId['age']);
    }

    public function testUpdate(): void
    {
        $email = 'test_' . uniqid() . '@example.com';

        $this->user->create('Original Name', $email, 20);

        $all = $this->user->getAll();
        $this->testUserId = (int) $all[0]['id'];

        $updated = $this->user->update($this->testUserId, 'Updated Name', $email, 25);
        $this->assertTrue($updated);

        $byId = $this->user->getById($this->testUserId);
        $this->assertSame('Updated Name', $byId['name']);
        $this->assertSame(25, (int) $byId['age']);
    }

    public function testDelete(): void
    {
        $email = 'test_' . uniqid() . '@example.com';

        $this->user->create('To Delete', $email, 40);

        $all = $this->user->getAll();
        $id = (int) $all[0]['id'];

        $deleted = $this->user->delete($id);
        $this->assertTrue($deleted);

        $byId = $this->user->getById($id);
        $this->assertNull($byId);
    }

    public function testGetByIdReturnsNullWhenUserDoesNotExist(): void
    {
        $byId = $this->user->getById(999999);
        $this->assertNull($byId);
    }
}