<?php

namespace TheCodingMachine\GraphQLite\Laravel\Console\Commands;


use Orchestra\Testbench\TestCase;
use TheCodingMachine\GraphQLite\Laravel\Providers\GraphQLiteServiceProvider;
use TheCodingMachine\GraphQLite\Schema;


class GraphqliteExportSchemaTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [GraphQLiteServiceProvider::class];
    }

    public function testOtherCommandsDoNotBuildSchema(): void
    {
        $this->artisan('list')->assertExitCode(0);

        $this->assertFalse($this->app->resolved(Schema::class));
    }

    public function testCommandFailsWhenFileCannotBeWritten(): void
    {
        $this->artisan('graphqlite:export-schema -O /nonexistent-dir/test.graphql')
            ->assertExitCode(1);
    }

    public function testCommand(): void
    {
        $this->artisan('graphqlite:export-schema -O test.graphql')
            ->assertExitCode(0);

        $this->assertFileExists('test.graphql');
        $content = file_get_contents('test.graphql');
        $this->assertStringContainsString('type Query {', $content);
        unlink('test.graphql');
    }
}
