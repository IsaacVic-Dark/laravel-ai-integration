<?php

namespace App\Ai\Tools;

use App\Models\Employee;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class EmployeeListTool implements Tool
{
    public function description(): Stringable|string
    {
        return 'Lists employees (first name, position, department). Returns up to 50 per page.';
    }

    public function handle(Request $request): Stringable|string
    {
        $page = (int) ($request['page'] ?? 1);

        $employees = Employee::orderBy('first_name')
            ->forPage($page, 50)
            ->get(['first_name', 'position', 'department']);

        if ($employees->isEmpty()) {
            return 'No employees found.';
        }

        return $employees->toJson();
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'page' => $schema->integer()->description('Page number, starting at 1.'),
        ];
    }
}
