<?php

namespace App\Types;

use TheCodingMachine\GraphQLite\Annotations\Field;
use TheCodingMachine\GraphQLite\Annotations\Type;

// Outside App\Http\Controllers, so only the "types" namespace ('App\\') can find it.
#[Type]
class TestType
{
    #[Field]
    public function getName(): string
    {
        return 'bar';
    }
}
