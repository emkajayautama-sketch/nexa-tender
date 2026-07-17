<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyController
{
    public function index(): void
    {
        $companies = Company::all();
        renderView('companies.index', compact('companies'));
    }

    public function create(): void
    {
        renderView('companies.create');
    }

    public function store(): void
    {
        Company::create([
            'name' => $_POST['name'] ?? '',
            'company_type' => $_POST['company_type'] ?? 'PT',
            'address' => $_POST['address'] ?? '',
            'npwp' => $_POST['npwp'] ?? '',
            'nib' => $_POST['nib'] ?? '',
            'director_name' => $_POST['director_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /companies');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $companies = Company::all();
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $id) {
                $company = $c;
                break;
            }
        }
        if (!$company) {
            header('Location: /companies');
            exit;
        }
        renderView('companies.edit', compact('company'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $data = [
            'name' => $_POST['name'] ?? '',
            'company_type' => $_POST['company_type'] ?? 'PT',
            'address' => $_POST['address'] ?? '',
            'npwp' => $_POST['npwp'] ?? '',
            'nib' => $_POST['nib'] ?? '',
            'director_name' => $_POST['director_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'status' => $_POST['status'] ?? 'active',
            'header_position' => $_POST['header_position'] ?? 'full',
        ];

        if (isset($_FILES['header_image']) && $_FILES['header_image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = time() . '_' . basename($_FILES['header_image']['name']);
            $uploadFile = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['header_image']['tmp_name'], $uploadFile)) {
                $data['header_image'] = '/assets/uploads/' . $fileName;
            }
        }

        Company::update($id, $data);

        header('Location: /companies');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Company::delete($id);
        header('Location: /companies');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $companies = Company::all();
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $id) {
                $company = $c;
                break;
            }
        }
        if (!$company) {
            header('Location: /companies');
            exit;
        }
        renderView('companies.print', compact('company'));
    }
}
