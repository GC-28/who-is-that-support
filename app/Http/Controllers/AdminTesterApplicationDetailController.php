<?php

namespace App\Http\Controllers;

use App\Models\TesterApplication;

class AdminTesterApplicationDetailController extends Controller
{
    public function show($id)
    {
        $application = TesterApplication::findOrFail($id);

        return view('admin.testers.show', compact('application'));
    }
}