<?php
// route => [Controller, method, allowed HTTP methods, access]
// access: 'guest' | 'auth' (any logged-in user) | list of roles
$staff = ['admin', 'hr'];
return [
    'auth/login'        => ['AuthController', 'login',    ['GET', 'POST'], 'guest'],
    'auth/register'     => ['AuthController', 'register', ['GET', 'POST'], 'guest'],
    'auth/logout'       => ['AuthController', 'logout',   ['POST'],        'auth'],

    'dashboard'         => ['DashboardController', 'index', ['GET'], 'auth'],

    'employees'         => ['EmployeeController', 'index',  ['GET'],         $staff],
    'employees/create'  => ['EmployeeController', 'create', ['GET', 'POST'], $staff],
    'employees/show'    => ['EmployeeController', 'show',   ['GET'],         $staff],
    'employees/edit'    => ['EmployeeController', 'edit',   ['GET', 'POST'], $staff],
    'employees/delete'  => ['EmployeeController', 'delete', ['POST'],        $staff],

    'salaries'          => ['SalaryController', 'index',  ['GET'],         $staff],
    'salaries/create'   => ['SalaryController', 'create', ['GET', 'POST'], $staff],
    'salaries/edit'     => ['SalaryController', 'edit',   ['GET', 'POST'], $staff],
    'salaries/delete'   => ['SalaryController', 'delete', ['POST'],        $staff],

    'payslips'          => ['PayslipController', 'index',    ['GET'],  'auth'],
    'payslips/show'     => ['PayslipController', 'show',     ['GET'],  'auth'],
    'payslips/download' => ['PayslipController', 'download', ['GET'],  'auth'],
    'payslips/generate' => ['PayslipController', 'generate', ['POST'], $staff],
    'payslips/void'     => ['PayslipController', 'void',     ['POST'], $staff],

    'users'             => ['UserController', 'index',  ['GET'],  ['admin']],
    'users/update'      => ['UserController', 'update', ['POST'], ['admin']],

    'api/employees/search' => ['ApiController', 'employeesSearch', ['GET'], $staff],
];
