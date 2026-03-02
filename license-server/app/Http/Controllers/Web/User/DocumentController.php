<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $documents = Document::where('company_id', $user->company_id)->latest()->get();
        
        $activeSubscription = Subscription::with('plan')
            ->where('company_id', $user->company_id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        $storageLimitMb = $activeSubscription ? $activeSubscription->plan->storage_limit_mb : 10;
        $usedSizeBytes = Document::where('company_id', $user->company_id)->sum('size_bytes');
        $usedMb = round($usedSizeBytes / (1024 * 1024), 2);
        
        $usagePercentage = min(100, round(($usedMb / $storageLimitMb) * 100));

        return view('user.documents.index', compact('documents', 'storageLimitMb', 'usedMb', 'usagePercentage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document' => 'required|file|max:10240', // Max 10MB per file for safety
            'type' => 'required|string|in:rc,insurance,invoice,other',
        ]);

        $user = Auth::user();
        $file = $request->file('document');
        $fileSize = $file->getSize();

        // Check storage limit
        $activeSubscription = Subscription::with('plan')
            ->where('company_id', $user->company_id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->first();

        $storageLimitMb = $activeSubscription ? $activeSubscription->plan->storage_limit_mb : 10;
        $storageLimitBytes = $storageLimitMb * 1024 * 1024;
        
        $usedSizeBytes = Document::where('company_id', $user->company_id)->sum('size_bytes');

        if (($usedSizeBytes + $fileSize) > $storageLimitBytes) {
            return back()->withErrors(['msg' => "Storage limit reached ($storageLimitMb MB). Please upgrade your plan."]);
        }

        $path = $file->store('documents/' . $user->company_id, 'public');

        Document::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $fileSize,
            'type' => $request->type,
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function destroy(Document $document)
    {
        if ($document->company_id !== Auth::user()->company_id) {
            abort(403);
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
