<?php

namespace App\Http\Controllers;

use App\Models\WorkExperience;
use App\Models\Company;

class WorkExperienceController
{
    public function index(): void
    {
        $experiences = WorkExperience::all();
        $companies = Company::all();
        renderView('work_experiences.index', compact('experiences', 'companies'));
    }

    public function create(): void
    {
        $companies = Company::all();
        renderView('work_experiences.create', compact('companies'));
    }

    public function store(): void
    {
        WorkExperience::create([
            'company_id' => $_POST['company_id'] ?? 0,
            'project_name' => $_POST['project_name'] ?? '',
            'client_name' => $_POST['client_name'] ?? '',
            'project_type' => $_POST['project_type'] ?? '',
            'start_date' => $_POST['start_date'] ?? '',
            'end_date' => $_POST['end_date'] ?? '',
            'value' => $_POST['value'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /work-experiences');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $experiences = WorkExperience::all();
        $companies = Company::all();
        $experience = null;
        foreach ($experiences as $e) {
            if ($e->id == $id) {
                $experience = $e;
                break;
            }
        }
        if (!$experience) {
            header('Location: /work-experiences');
            exit;
        }
        renderView('work_experiences.edit', compact('experience', 'companies'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        WorkExperience::update($id, [
            'company_id' => $_POST['company_id'] ?? 0,
            'project_name' => $_POST['project_name'] ?? '',
            'client_name' => $_POST['client_name'] ?? '',
            'project_type' => $_POST['project_type'] ?? '',
            'start_date' => $_POST['start_date'] ?? '',
            'end_date' => $_POST['end_date'] ?? '',
            'value' => $_POST['value'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /work-experiences');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        WorkExperience::delete($id);
        header('Location: /work-experiences');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $experiences = WorkExperience::all();
        $companies = Company::all();
        $experience = null;
        foreach ($experiences as $e) {
            if ($e->id == $id) {
                $experience = $e;
                break;
            }
        }
        if (!$experience) {
            header('Location: /work-experiences');
            exit;
        }
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $experience->company_id) {
                $company = $c;
                break;
            }
        }
        renderView('work_experiences.print', compact('experience', 'company'));
    }
}
