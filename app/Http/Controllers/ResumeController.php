<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    /**
     * Download the uploaded PDF resume safely from the public storage disk.
     */
    public function download(): StreamedResponse
    {
        $setting = SiteSetting::current();

        if (! $setting->hasResume()) {
            abort(404, 'Resume is not available yet.');
        }

        $downloadName = Str::slug($setting->brand_name ?: 'portfolio') . '-resume.pdf';

        return Storage::disk('public')->download($setting->resume_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
