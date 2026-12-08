<?php

namespace App\Ai\Tools;

use App\Models\Employee;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class EmployeeCountTool implements Tool
{
    public function description(): Stringable|string
    {
        return 'Returns the total number of employees. Use for "how many employees" questions.';
    }

    public function handle(Request $request): Stringable|string
    {
        return 'Total employees: ' . Employee::count();
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
