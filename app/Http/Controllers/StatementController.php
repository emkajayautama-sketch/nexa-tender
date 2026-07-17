<?php

namespace App\Http\Controllers;

use App\Models\Statement;
use App\Models\Company;

class StatementController
{
    public function index(): void
    {
        $statements = Statement::all();
        $companies = Company::all();
        renderView('statements.index', compact('statements', 'companies'));
    }

    public function create(): void
    {
        $companies = Company::all();
        renderView('statements.create', compact('companies'));
    }

    public function store(): void
    {
        Statement::create([
            'company_id' => $_POST['company_id'] ?? 0,
            'statement_type' => $_POST['statement_type'] ?? '',
            'statement_date' => $_POST['statement_date'] ?? '',
            'statement_number' => $_POST['statement_number'] ?? '',
            'subject' => $_POST['subject'] ?? '',
            'content' => $_POST['content'] ?? '',
            'signatory_name' => $_POST['signatory_name'] ?? '',
            'signatory_position' => $_POST['signatory_position'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /statements');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $statements = Statement::all();
        $companies = Company::all();
        $statement = null;
        foreach ($statements as $s) {
            if ($s->id == $id) {
                $statement = $s;
                break;
            }
        }
        if (!$statement) {
            header('Location: /statements');
            exit;
        }
        renderView('statements.edit', compact('statement', 'companies'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Statement::update($id, [
            'company_id' => $_POST['company_id'] ?? 0,
            'statement_type' => $_POST['statement_type'] ?? '',
            'statement_date' => $_POST['statement_date'] ?? '',
            'statement_number' => $_POST['statement_number'] ?? '',
            'subject' => $_POST['subject'] ?? '',
            'content' => $_POST['content'] ?? '',
            'signatory_name' => $_POST['signatory_name'] ?? '',
            'signatory_position' => $_POST['signatory_position'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /statements');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Statement::delete($id);
        header('Location: /statements');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $statements = Statement::all();
        $companies = Company::all();
        $statement = null;
        foreach ($statements as $s) {
            if ($s->id == $id) {
                $statement = $s;
                break;
            }
        }
        if (!$statement) {
            header('Location: /statements');
            exit;
        }
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $statement->company_id) {
                $company = $c;
                break;
            }
        }
        renderView('statements.print', compact('statement', 'company'));
    }
}
