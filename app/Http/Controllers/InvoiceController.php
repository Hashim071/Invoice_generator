<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function create($template)
    {
        // Change the path here by removing ".templates"
        if (!view()->exists("invoices.{$template}")) {
            abort(404);
        }

        return view('invoices.create', ['templateName' => $template]);
    }
}
