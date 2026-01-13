<?php

namespace App\Http\Controllers;

use App\Services\FakeData;

class WorkflowController extends Controller
{
    public function peminjaman()
    {
        return view('pages.workflow_peminjaman', [
            'canView' => FakeData::can('workflow.peminjaman.view'),
        ]);
    }
}
