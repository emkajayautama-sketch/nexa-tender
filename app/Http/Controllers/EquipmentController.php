<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Company;

class EquipmentController
{
    public function index(): void
    {
        $equipments = Equipment::all();
        $companies = Company::all();
        renderView('equipments.index', compact('equipments', 'companies'));
    }

    public function create(): void
    {
        $companies = Company::all();
        renderView('equipments.create', compact('companies'));
    }

    public function store(): void
    {
        Equipment::create([
            'company_id' => $_POST['company_id'] ?? 0,
            'equipment_name' => $_POST['equipment_name'] ?? '',
            'equipment_type' => $_POST['equipment_type'] ?? '',
            'quantity' => $_POST['quantity'] ?? '',
            'unit' => $_POST['unit'] ?? '',
            'year_acquired' => $_POST['year_acquired'] ?? '',
            'condition' => $_POST['condition'] ?? '',
            'owner_type' => $_POST['owner_type'] ?? '',
            'certificate_number' => $_POST['certificate_number'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /equipments');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $equipments = Equipment::all();
        $companies = Company::all();
        $equipment = null;
        foreach ($equipments as $e) {
            if ($e->id == $id) {
                $equipment = $e;
                break;
            }
        }
        if (!$equipment) {
            header('Location: /equipments');
            exit;
        }
        renderView('equipments.edit', compact('equipment', 'companies'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Equipment::update($id, [
            'company_id' => $_POST['company_id'] ?? 0,
            'equipment_name' => $_POST['equipment_name'] ?? '',
            'equipment_type' => $_POST['equipment_type'] ?? '',
            'quantity' => $_POST['quantity'] ?? '',
            'unit' => $_POST['unit'] ?? '',
            'year_acquired' => $_POST['year_acquired'] ?? '',
            'condition' => $_POST['condition'] ?? '',
            'owner_type' => $_POST['owner_type'] ?? '',
            'certificate_number' => $_POST['certificate_number'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /equipments');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Equipment::delete($id);
        header('Location: /equipments');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $equipments = Equipment::all();
        $companies = Company::all();
        $equipment = null;
        foreach ($equipments as $e) {
            if ($e->id == $id) {
                $equipment = $e;
                break;
            }
        }
        if (!$equipment) {
            header('Location: /equipments');
            exit;
        }
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $equipment->company_id) {
                $company = $c;
                break;
            }
        }
        renderView('equipments.print', compact('equipment', 'company'));
    }
}
