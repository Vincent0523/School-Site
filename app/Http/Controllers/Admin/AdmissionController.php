<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::latest()->get();
        return view('admin.admissions.index', compact('admissions'));
    }
    
    public function destroy(Admission $admission)
    {
        $admission->delete();
        return back()->with('success', 'Application deleted.');
    }
}