<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    private Client $http;
    private string $baseUrl;
    private string $fallbackFile;

    public function __construct()
    {
        $this->http = new Client([
            'timeout' => 6,
            'headers' => [
                'Accept' => 'application/json',
                'User-Agent' => 'LumenCrudClient/1.0',
            ],
        ]);
        $this->baseUrl = rtrim((string) env('EXTERNAL_API_BASE', 'https://dummy.restapiexample.com/api/v1'), '/');
        $this->fallbackFile = storage_path('app/employees_fallback.json');
    }

    public function index()
    {
        [$employees, $source] = $this->fetchAllEmployees();
        usort($employees, fn($a, $b) => (int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0));

        return view('employees.index', [
            'employees' => $employees,
            'source' => $source,
        ]);
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $payload = [
            'name' => trim((string) $request->input('employee_name')),
            'salary' => (string) $request->input('employee_salary'),
            'age' => (string) $request->input('employee_age'),
        ];

        try {
            $res = $this->http->post("{$this->baseUrl}/create", ['json' => $payload]);
            $body = json_decode((string) $res->getBody(), true);
            $created = $body['data'] ?? $payload;
            $created['id'] = $created['id'] ?? (string) time();
            $this->upsertFallback($created);
        } catch (GuzzleException $e) {
            $payload['id'] = $this->nextId();
            $this->upsertFallback($payload);
        }

        return redirect('/employees');
    }

    public function show($id)
    {
        $employee = $this->findEmployee((string) $id);
        if (!$employee) {
            return redirect('/employees');
        }

        return view('employees.show', ['employee' => $employee]);
    }

    public function edit($id)
    {
        $employee = $this->findEmployee((string) $id);
        if (!$employee) {
            return redirect('/employees');
        }

        return view('employees.edit', ['employee' => $employee]);
    }

    public function update(Request $request, $id)
    {
        $payload = [
            'id' => (string) $id,
            'employee_name' => trim((string) $request->input('employee_name')),
            'employee_salary' => (string) $request->input('employee_salary'),
            'employee_age' => (string) $request->input('employee_age'),
        ];

        try {
            $this->http->put("{$this->baseUrl}/update/{$id}", ['json' => $payload]);
        } catch (GuzzleException $e) {
            // lanjut update cache lokal agar perubahan tetap terlihat
        }

        $this->upsertFallback($payload);

        return redirect('/employees');
    }

    public function destroy($id)
    {
        try {
            $this->http->delete("{$this->baseUrl}/delete/{$id}");
        } catch (GuzzleException $e) {
            // lanjut hapus dari cache lokal
        }

        $this->deleteFallback((string) $id);

        return redirect('/employees');
    }

    private function fetchAllEmployees(): array
    {
        $local = $this->readFallback();

        try {
            $res = $this->http->get("{$this->baseUrl}/employees");
            $json = json_decode((string) $res->getBody(), true);
            $rows = $json['data'] ?? [];

            if (is_array($rows) && count($rows) > 0) {
                $normalized = array_map(fn($r) => [
                    'id' => (string) ($r['id'] ?? ''),
                    'employee_name' => (string) ($r['employee_name'] ?? $r['name'] ?? ''),
                    'employee_salary' => (string) ($r['employee_salary'] ?? $r['salary'] ?? '0'),
                    'employee_age' => (string) ($r['employee_age'] ?? $r['age'] ?? '0'),
                ], $rows);

                return [$this->mergeWithLocal($normalized, $local), 'dummy.restapiexample.com'];
            }
        } catch (GuzzleException $e) {
            // fallback ke JSONPlaceholder / cache lokal
        }

        if (count($local) > 0) {
            return [$local, 'local-fallback'];
        }

        try {
            $res = $this->http->get('https://jsonplaceholder.typicode.com/users');
            $users = json_decode((string) $res->getBody(), true) ?? [];
            $mapped = array_map(fn($u) => [
                'id' => (string) $u['id'],
                'employee_name' => (string) $u['name'],
                'employee_salary' => (string) ($u['id'] * 15000),
                'employee_age' => (string) (24 + (int) $u['id']),
            ], $users);

            $this->writeFallback($mapped);
            return [$mapped, 'jsonplaceholder-fallback'];
        } catch (GuzzleException $e) {
            return [[], 'empty'];
        }
    }

    private function findEmployee(string $id): ?array
    {
        [$employees] = $this->fetchAllEmployees();
        foreach ($employees as $emp) {
            if ((string) $emp['id'] === $id) {
                return $emp;
            }
        }

        try {
            $res = $this->http->get("{$this->baseUrl}/employee/{$id}");
            $json = json_decode((string) $res->getBody(), true);
            $r = $json['data'] ?? null;
            if ($r) {
                return [
                    'id' => (string) ($r['id'] ?? $id),
                    'employee_name' => (string) ($r['employee_name'] ?? $r['name'] ?? ''),
                    'employee_salary' => (string) ($r['employee_salary'] ?? $r['salary'] ?? '0'),
                    'employee_age' => (string) ($r['employee_age'] ?? $r['age'] ?? '0'),
                ];
            }
        } catch (GuzzleException $e) {
            return null;
        }

        return null;
    }

    private function readFallback(): array
    {
        if (!file_exists($this->fallbackFile)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($this->fallbackFile), true);
        return is_array($data) ? $data : [];
    }

    private function writeFallback(array $rows): void
    {
        if (!is_dir(dirname($this->fallbackFile))) {
            mkdir(dirname($this->fallbackFile), 0777, true);
        }
        file_put_contents($this->fallbackFile, json_encode(array_values($rows), JSON_PRETTY_PRINT));
    }

    private function upsertFallback(array $item): void
    {
        $rows = $this->readFallback();
        $normalized = [
            'id' => (string) $item['id'],
            'employee_name' => (string) ($item['employee_name'] ?? $item['name'] ?? ''),
            'employee_salary' => (string) ($item['employee_salary'] ?? $item['salary'] ?? '0'),
            'employee_age' => (string) ($item['employee_age'] ?? $item['age'] ?? '0'),
        ];

        $found = false;
        foreach ($rows as $i => $row) {
            if ((string) $row['id'] === $normalized['id']) {
                $rows[$i] = $normalized;
                $found = true;
                break;
            }
        }
        if (!$found) {
            array_unshift($rows, $normalized);
        }
        $this->writeFallback($rows);
    }

    private function deleteFallback(string $id): void
    {
        $rows = array_filter($this->readFallback(), fn($r) => (string) $r['id'] !== $id);
        $this->writeFallback($rows);
    }

    private function mergeWithLocal(array $remote, array $local): array
    {
        $byId = [];
        foreach ($remote as $r) {
            $byId[(string) $r['id']] = $r;
        }
        foreach ($local as $l) {
            $byId[(string) $l['id']] = $l;
        }
        return array_values($byId);
    }

    private function nextId(): string
    {
        [$rows] = $this->fetchAllEmployees();
        $maxId = 0;

        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id > $maxId) {
                $maxId = $id;
            }
        }

        return (string) ($maxId + 1);
    }
}
