<?php

namespace App\Registers;

use InvalidArgumentException;

/** All registers listed in config/registers.php, by key. */
class RegisterRepository
{
    /** @var array<string, Register>|null */
    private ?array $registers = null;

    /** @return array<string, Register> */
    public function all(): array
    {
        if ($this->registers === null) {
            $this->registers = [];
            foreach (config('registers', []) as $class) {
                $register = app($class);
                if ($register instanceof Register) {
                    $this->registers[$register->key()] = $register;
                }
            }
        }

        return $this->registers;
    }

    public function get(string $key): Register
    {
        return $this->all()[$key] ?? throw new InvalidArgumentException("Unknown register [{$key}]");
    }
}
