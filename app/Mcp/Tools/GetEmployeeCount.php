<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Returns the total number of employees registered in the organization.')]
class GetEmployeeCount extends Tool
{
    public function handle(Request $request): Response
    {
        $count = DB::table('employees')->count();

        return Response::text(
            "There are {$count} employees registered."
        );
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}