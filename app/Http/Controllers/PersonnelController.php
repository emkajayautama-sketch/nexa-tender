<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Company;

class PersonnelController
{
    public function index(): void
    {
        $personnels = Personnel::all();
        $companies = Company::all();
        renderView('personnels.index', compact('personnels', 'companies'));
    }

    public function create(): void
    {
        $companies = Company::all();
        renderView('personnels.create', compact('companies'));
    }

    public function store(): void
    {
        Personnel::create([
            'company_id' => $_POST['company_id'] ?? 0,
            'name' => $_POST['name'] ?? '',
            'position' => $_POST['position'] ?? '',
            'education' => $_POST['education'] ?? '',
            'specialty' => $_POST['specialty'] ?? '',
            'certificate' => $_POST['certificate'] ?? '',
            'experience_years' => $_POST['experience_years'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /personnels');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $personnels = Personnel::all();
        $companies = Company::all();
        $personnel = null;
        foreach ($personnels as $p) {
            if ($p->id == $id) {
                $personnel = $p;
                break;
            }
        }
        if (!$personnel) {
            header('Location: /personnels');
            exit;
        }
        renderView('personnels.edit', compact('personnel', 'companies'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Personnel::update($id, [
            'company_id' => $_POST['company_id'] ?? 0,
            'name' => $_POST['name'] ?? '',
            'position' => $_POST['position'] ?? '',
            'education' => $_POST['education'] ?? '',
            'specialty' => $_POST['specialty'] ?? '',
            'certificate' => $_POST['certificate'] ?? '',
            'experience_years' => $_POST['experience_years'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /personnels');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Personnel::delete($id);
        header('Location: /personnels');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $personnels = Personnel::all();
        $companies = Company::all();
        $personnel = null;
        foreach ($personnels as $p) {
            if ($p->id == $id) {
                $personnel = $p;
                break;
            }
        }
        if (!$personnel) {
            header('Location: /personnels');
            exit;
        }
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $personnel->company_id) {
                $company = $c;
                break;
            }
        }
        renderView('personnels.print', compact('personnel', 'company'));
    }
}
