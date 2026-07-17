<?php

namespace App\Http\Controllers;

use App\Models\TenderPackage;

class TenderPackageController
{
    public function index(): void
    {
        $packages = TenderPackage::all();
        renderView('tender_packages.index', compact('packages'));
    }

    public function create(): void
    {
        renderView('tender_packages.create');
    }

    public function store(): void
    {
        TenderPackage::create([
            'company_id' => (int)($_POST['company_id'] ?? 0),
            'package_name' => $_POST['package_name'] ?? '',
            'institution' => $_POST['institution'] ?? '',
            'category' => $_POST['category'] ?? '',
            'program_name' => $_POST['program_name'] ?? '',
            'activity_name' => $_POST['activity_name'] ?? '',
            'work_name' => $_POST['work_name'] ?? '',
            'location' => $_POST['location'] ?? '',
            'fiscal_year' => $_POST['fiscal_year'] ?? '',
            'package_value' => (float)($_POST['package_value'] ?? 0),
            'opening_date' => $_POST['opening_date'] ?? '',
            'submission_deadline' => $_POST['submission_deadline'] ?? '',
            'minimum_requirement' => $_POST['minimum_requirement'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
        ]);

        header('Location: /tender-packages');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $packages = TenderPackage::all();
        $package = null;
        foreach ($packages as $p) {
            if ($p->id == $id) {
                $package = $p;
                break;
            }
        }
        if (!$package) {
            header('Location: /tender-packages');
            exit;
        }
        renderView('tender_packages.edit', compact('package'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        TenderPackage::update($id, [
            'company_id' => (int)($_POST['company_id'] ?? 0),
            'package_name' => $_POST['package_name'] ?? '',
            'institution' => $_POST['institution'] ?? '',
            'category' => $_POST['category'] ?? '',
            'program_name' => $_POST['program_name'] ?? '',
            'activity_name' => $_POST['activity_name'] ?? '',
            'work_name' => $_POST['work_name'] ?? '',
            'location' => $_POST['location'] ?? '',
            'fiscal_year' => $_POST['fiscal_year'] ?? '',
            'package_value' => (float)($_POST['package_value'] ?? 0),
            'opening_date' => $_POST['opening_date'] ?? '',
            'submission_deadline' => $_POST['submission_deadline'] ?? '',
            'minimum_requirement' => $_POST['minimum_requirement'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
        ]);

        header('Location: /tender-packages');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        TenderPackage::delete($id);
        header('Location: /tender-packages');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $packages = TenderPackage::all();
        $package = null;
        foreach ($packages as $p) {
            if ($p->id == $id) {
                $package = $p;
                break;
            }
        }
        if (!$package) {
            header('Location: /tender-packages');
            exit;
        }
        renderView('tender_packages.print', compact('package'));
    }
}
