<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentPortalController extends Controller
{
    public function index()
    {
        // Get the children linked to the logged-in parent
        $children = auth()->user()->children()->with('classRoom')->get();
        
        return view('portal.index', compact('children'));
    }
}