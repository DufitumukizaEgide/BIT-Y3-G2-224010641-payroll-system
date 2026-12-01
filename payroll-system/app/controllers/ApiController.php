<?php
class ApiController extends Controller
{
    /** GET ?route=api/employees/search&q=term  ->  JSON */
    public function employeesSearch(): void
    {
        $q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
        if (mb_strlen($q) > 50) {
            json_response(['ok' => false, 'error' => 'Search term is too long (max 50 characters).'], 400);
        }
        if ($q === '') {
            json_response(['ok' => true, 'count' => 0, 'data' => []]);
        }
        $rows = Employee::search($q, 20);
        foreach ($rows as &$r) {
            $r['show_url'] = url('employees/show', ['id' => $r['employee_id']]);
            $r['edit_url'] = url('employees/edit', ['id' => $r['employee_id']]);
        }
        unset($r);
        json_response(['ok' => true, 'count' => count($rows), 'data' => $rows]);
    }
}
