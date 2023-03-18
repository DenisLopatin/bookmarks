<?php

use PHPUnit\Framework\TestCase;
use Sessions\Sessions;

class SessionsTest extends TestCase
{
    private \Sessions\ISessions $sessions;

    public function setUp(): void
    {
        $this->sessions = new Sessions();
        $this->sessions->set('name', 'Denis');
        $this->sessions->set('surname', 'Lopatin');
        $this->sessions->set('age', '31');
    }

    final public function testGetSessionValue(): void
    {
        $this->assertSame('Denis', $this->sessions->get('name'));
        $this->assertSame('Lopatin', $this->sessions->get('surname'));
        $this->assertSame('31', $this->sessions->get('age'));
        $this->assertSame('', $this->sessions->get('country'));
    }

    final public function testRemoveSessionValue(): void
    {
        $this->assertTrue($this->sessions->remove('name'));
        $this->assertTrue($this->sessions->remove('surname'));
        $this->assertTrue($this->sessions->remove('age'));
        $this->assertTrue($this->sessions->remove('country'));
    }
}
