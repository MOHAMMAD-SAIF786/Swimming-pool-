<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::whereNull('parent_id')->with('children')->get();
        return view('services.index', compact('services'));
    }

    public function show($slug)
{
    $service = Service::where('slug', $slug)->with(['children', 'parent'])->firstOrFail();

    if ($service->children->count() > 0) {
        return view('services.show', compact('service'));
    }

    return view('services.details', compact('service'));
}
}