<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareerPost;
use App\Models\CategoryCareer;
use App\Models\SettingWebsite;

class CareerController extends Controller
{
    public function index()
    {
        $setting = SettingWebsite::first();
        
        $careers = CareerPost::with('categoryCareer')
            ->where('status', 'Active')
            ->where(function($query) {
                $query->whereNull('expired')
                      ->orWhere('expired', '>=', now());
            })
            ->latest()
            ->paginate(10);

        return view('career.index', compact('setting', 'careers'));
    }

    public function show($slug)
    {
        $setting = SettingWebsite::first();
        
        $career = CareerPost::with('categoryCareer')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();

        // Check if expired
        if ($career->expired && $career->expired < now()) {
            abort(404, 'Job position has expired.');
        }

        return view('career.show', compact('setting', 'career'));
    }
}
