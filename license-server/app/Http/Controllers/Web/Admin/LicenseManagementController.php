<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use Illuminate\Http\Request;

class LicenseManagementController extends Controller
{
    public function index()
    {
        $licenses = License::with(['subscription.company', 'device'])->latest()->paginate(15);
        return view('admin.licenses.index', compact('licenses'));
    }
}
