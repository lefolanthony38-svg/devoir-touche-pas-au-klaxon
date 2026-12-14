<?php

use PHPUnit\Framework\TestCase;
use App\Models\Agence;
use App\Models\Database;

class AgenceTest extends TestCase
{
    protected function setUp(): void
    {
        Database::getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        Database::getConnection()->rollBack();
    }

    public function testCreate(): void
    {
        $resultat = Agence::create('Agence Test');

        $this->assertTrue($resultat);
    }
        public function testUpdate(): void
    {
        Agence::create('Agence Test');
        $id = (int) Database::getConnection()->lastInsertId();

        $resultat = Agence::update($id, 'Agence Modifiée');

        $this->assertTrue($resultat);
    }
        public function testDelete(): void
    {
        Agence::create('Agence Test');
        $id = (int) Database::getConnection()->lastInsertId();

        $resultat = Agence::delete($id);

        $this->assertTrue($resultat);
    }
}