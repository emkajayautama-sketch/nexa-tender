<?php

namespace App\Http\Controllers;

use App\Models\Financial;
use App\Models\Company;

class FinancialController
{
    public function index(): void
    {
        $financials = Financial::all();
        $companies = Company::all();
        renderView('financials.index', compact('financials', 'companies'));
    }

    public function create(): void
    {
        $companies = Company::all();
        renderView('financials.create', compact('companies'));
    }

    public function store(): void
    {
        Financial::create([
            'company_id' => $_POST['company_id'] ?? 0,
            'financial_year' => $_POST['financial_year'] ?? '',
            'revenue' => $_POST['revenue'] ?? '',
            'cost' => $_POST['cost'] ?? '',
            'profit' => $_POST['profit'] ?? '',
            'assets' => $_POST['assets'] ?? '',
            'liabilities' => $_POST['liabilities'] ?? '',
            'equity' => $_POST['equity'] ?? '',
            'working_capital' => $_POST['working_capital'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /financials');
        exit;
    }

    public function edit(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $financials = Financial::all();
        $companies = Company::all();
        $financial = null;
        foreach ($financials as $f) {
            if ($f->id == $id) {
                $financial = $f;
                break;
            }
        }
        if (!$financial) {
            header('Location: /financials');
            exit;
        }
        renderView('financials.edit', compact('financial', 'companies'));
    }

    public function update(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Financial::update($id, [
            'company_id' => $_POST['company_id'] ?? 0,
            'financial_year' => $_POST['financial_year'] ?? '',
            'revenue' => $_POST['revenue'] ?? '',
            'cost' => $_POST['cost'] ?? '',
            'profit' => $_POST['profit'] ?? '',
            'assets' => $_POST['assets'] ?? '',
            'liabilities' => $_POST['liabilities'] ?? '',
            'equity' => $_POST['equity'] ?? '',
            'working_capital' => $_POST['working_capital'] ?? '',
            'status' => $_POST['status'] ?? 'active',
        ]);

        header('Location: /financials');
        exit;
    }

    public function delete(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        Financial::delete($id);
        header('Location: /financials');
        exit;
    }

    public function print(): void
    {
        $id = $GLOBALS['params']['id'] ?? null;
        $financials = Financial::all();
        $companies = Company::all();
        $financial = null;
        foreach ($financials as $f) {
            if ($f->id == $id) {
                $financial = $f;
                break;
            }
        }
        if (!$financial) {
            header('Location: /financials');
            exit;
        }
        $company = null;
        foreach ($companies as $c) {
            if ($c->id == $financial->company_id) {
                $company = $c;
                break;
            }
        }
        renderView('financials.print', compact('financial', 'company'));
    }
}
