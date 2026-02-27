<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../src/UserRegistration.php';

class UserRegistrationTest extends TestCase
{
    public function test_throw_exception_for_invalid_email()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Invalid email!");

        $invalidData = [
            'email' => 'not-email',
            'password'  => 'password',
        ];

        validateUser($invalidData);
    }

    public function test_throw_exception_for_short_password()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Password too short!");

        $invalidData = [
            'email' => 'test@gmail.com',
            'password'  => '11',
        ];

        validateUser($invalidData);
    }

    public function test_passes_validation_with_valid_data()
    {
        $validData = [
            'email' => 'correct@gmail.com',
            'password' => 'securepassword123'
        ];

        $this->assertNull(validateUser($validData));
    }

    public function test_can_register_new_user_with_valid_data()
    {
        $expected = "User registered successfully!";
        $validData = [
            'email' => 'correct@gmail.com',
            'password' => 'securepassword123'
        ];

        $registerResponse = registerUser($validData);
        $this->assertEquals($expected, $registerResponse, 'This registeration fail.');
    }
}