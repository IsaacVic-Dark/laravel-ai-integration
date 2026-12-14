<?php

use App\Mcp\Servers\EmployeeServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/employees', EmployeeServer::class);