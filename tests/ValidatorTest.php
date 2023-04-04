<?php

use PHPUnit\Framework\TestCase;
use validator\contract\DataValidator;
use Validator\Validator;

class ValidatorTest extends TestCase
{
    private DataValidator $validator;

    public function setUp(): void
    {
        $this->validator = new Validator();
    }

    final public function testRequired(): void
    {
        $this->assertEmpty($this->validator->required(
            ['name' => 'Denis', 'surname' => 'Lopatin', 'age' => 31],
            ['name' => 'имя', 'surname' => 'фамилия'],
        ));
        $this->assertNotEmpty($this->validator->required(
            ['name' => 'Denis', 'surname' => 'Lopatin', 'age' => 31],
            ['country' => 'страна', 'city' => 'город'],
        ));
    }

    final public function testMinLength(): void
    {
        $this->assertTrue($this->validator->minLength('', 0));
        $this->assertTrue($this->validator->minLength('', -5));
        $this->assertTrue($this->validator->minLength('More or equal than 5 symbols', 5));
        $this->assertFalse($this->validator->minLength('Less or equal than 35 symbols', 35));
    }

    final public function testMaxLength(): void
    {
        $this->assertTrue($this->validator->maxLength('', 0));
        $this->assertFalse($this->validator->maxLength('', -5));
        $this->assertTrue($this->validator->maxLength('Less or equal than 35 symbols', 35));
        $this->assertFalse($this->validator->maxLength('More or equal than 15 symbols', 15));
    }

    final public function testEmail(): void
    {
        $this->assertTrue($this->validator->email('www.some@mail.com'));
        $this->assertTrue($this->validator->email('some@mail.com'));
        $this->assertTrue($this->validator->email('some@mail.u'));
        $this->assertTrue($this->validator->email('a@b.x'));
        $this->assertFalse($this->validator->email('a@b'));
        $this->assertFalse($this->validator->email('mail.com'));
        $this->assertFalse($this->validator->email('@mail.com'));
        $this->assertFalse($this->validator->email('mail.com@'));
        $this->assertFalse($this->validator->email('mail.co@m'));
        $this->assertFalse($this->validator->email(''));
    }

    final public function testEquals(): void
    {
        $this->assertTrue($this->validator->equals('', ''));
        $this->assertTrue($this->validator->equals('This is string', 'This is string'));
        $this->assertTrue($this->validator->equals('1', '1'));
        $this->assertTrue($this->validator->equals('1', 1));
        $this->assertFalse($this->validator->equals('', ' '));
    }

    final public function testMatch(): void
    {
        $this->assertTrue($this->validator->match('', '//'));
    }
}
