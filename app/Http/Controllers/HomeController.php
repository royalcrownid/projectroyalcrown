<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SettingWebsite;

use App\Models\Project;
use App\Models\DataProduct;
use App\Models\CountPipe;
use App\Models\SertifikasiPipe;

class HomeController extends Controller
{
    public function index()
    {
        $setting = SettingWebsite::first();
        $projects = Project::where('status', 'Active')
            ->where('is_front', true)
            ->latest()
            ->get();
            
        $products = DataProduct::where('status', 'Active')
            ->where('is_front', true)
            ->latest()
            ->get();

        $plastic_count = CountPipe::sum('total');
        $certifications = SertifikasiPipe::latest()->get();

        return view('welcome', compact('setting', 'projects', 'products', 'plastic_count', 'certifications'));
    }

    public function history()
    {
        $setting = SettingWebsite::first();
        return view('page.history', compact('setting'));
    }

    public function catalogue()
    {
        $setting = SettingWebsite::first();
        $products = DataProduct::where('status', 'Active')->latest()->get();
        return view('page.catalogue', compact('setting', 'products'));
    }

    public function productShow($slug)
    {
        $setting = SettingWebsite::first();
        $product = DataProduct::where('slug', $slug)->where('status', 'Active')->firstOrFail();
        return view('page.product.show', compact('setting', 'product'));
    }

    public function partnership()
    {
        $setting = SettingWebsite::first();
        return view('page.partnership', compact('setting'));
    }

    public function projectConsulting()
    {
        $setting = SettingWebsite::first();
        return view('page.project-consulting', compact('setting'));
    }

    public function portofolio()
    {
        $setting = SettingWebsite::first();
        $projects = Project::where('status', 'Active')->latest()->get();
        return view('page.portofolio', compact('setting', 'projects'));
    }
}
