<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Types\TestType;
use Illuminate\Pagination\LengthAwarePaginator;
use TheCodingMachine\GraphQLite\Annotations\Logged;
use TheCodingMachine\GraphQLite\Annotations\Query;
use TheCodingMachine\GraphQLite\Laravel\Annotations\Validate;
use TheCodingMachine\GraphQLite\Undefined;

class TestController
{
    #[Query]
    public function test(): string
    {
        return 'foo';
    }

    #[Query]
    public function testType(): TestType
    {
        return new TestType();
    }

    #[Query]
    #[Logged]
    public function testLogged(): string
    {
        return 'foo';
    }

    /**
     * @return int[]
     */
    #[Query]
    public function testPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator([1,2,3,4], 42, 4, 2);
    }

    /**
     * @return int[]
     */
    #[Query]
    public function testEmptyPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, 4, 1);
    }

    #[Query]
    public function testValidator(
        #[Validate('email')]
        string $foo,
        #[Validate('gt:42')]
        int $bar
    ): string {
        return 'success';
    }

    #[Query]
    public function testValidatorMultiple(
        #[Validate('starts_with:192')]
        #[Validate('ipv4')]
        string $foo
    ): string {
        return 'success';
    }

    #[Query]
    public function testValidatorRegex(
        #[Validate('required')]
        #[Validate('regex:/^(foo|bar)$/')]
        string $foo
    ): string {
        return 'success';
    }

    #[Query]
    public function testValidatorOptional(
        #[Validate('sometimes|email')]
        string|Undefined|null $email = Undefined::VALUE,
    ): string {
        return 'success';
    }
}
