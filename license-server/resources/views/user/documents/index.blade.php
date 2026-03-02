@extends('layouts.user')

@section('content')
    <div style="margin-bottom: 3rem;">
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 2.5rem; margin-bottom: 0.5rem;">Document Center</h1>
        <p style="color: var(--text-dim);">Securely store and manage your fleet documents.</p>
    </div>

    <!-- Storage Usage -->
    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem; margin-bottom: 3rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <div>
                <p style="color: var(--text-dim); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Storage Usage</p>
                <div style="display: flex; align-items: baseline; gap: 0.5rem;">
                    <h3 style="font-size: 1.5rem; margin: 0;">{{ $usedMb }} MB</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">of {{ $storageLimitMb }} MB</p>
                </div>
            </div>
            <div style="text-align: right;">
                <span style="font-weight: 700; color: {{ $usagePercentage > 90 ? '#ef4444' : 'var(--primary)' }};">{{ $usagePercentage }}% Full</span>
            </div>
        </div>
        <div style="width: 100%; height: 8px; background: rgba(255,255,255,0.05); border-radius: 4px; overflow: hidden;">
            <div style="width: {{ $usagePercentage }}%; height: 100%; background: {{ $usagePercentage > 90 ? '#ef4444' : 'var(--primary)' }}; transition: width 0.3s;"></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
        <!-- Upload Form -->
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem;">
            <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">Upload Document</h2>
            
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; color: var(--text-dim); margin-bottom: 0.5rem; font-size: 0.9rem;">File (Max 10MB)</label>
                    <input type="file" name="document" required style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem; color: #fff;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; color: var(--text-dim); margin-bottom: 0.5rem; font-size: 0.9rem;">Document Type</label>
                    <select name="type" required style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border); border-radius: 0.8rem; padding: 0.8rem 1rem; color: #fff; outline: none;">
                        <option value="rc" style="background: #1e1e1e;">Registration Certificate (RC)</option>
                        <option value="insurance" style="background: #1e1e1e;">Insurance</option>
                        <option value="invoice" style="background: #1e1e1e;">Invoice</option>
                        <option value="other" style="background: #1e1e1e;">Other</option>
                    </select>
                </div>

                @if ($errors->any())
                    <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 1rem; border-radius: 0.8rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 1rem; border-radius: 0.8rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        {{ session('success') }}
                    </div>
                @endif

                <button type="submit" style="width: 100%; background: var(--primary); color: white; padding: 1rem; border: none; border-radius: 0.8rem; font-weight: 700; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='var(--primary)'">
                    Upload to Secure Storage
                </button>
            </form>
        </div>

        <!-- Document List -->
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 1.5rem; padding: 2rem;">
            <h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">My Documents</h2>
            
            @if($documents->isEmpty())
                <div style="text-align: center; padding: 4rem 0;">
                    <p style="color: var(--text-dim);">No documents uploaded yet.</p>
                </div>
            @else
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid var(--border);">
                            <th style="padding-bottom: 1rem; color: var(--text-dim); font-size: 0.85rem; text-transform: uppercase;">Name</th>
                            <th style="padding-bottom: 1rem; color: var(--text-dim); font-size: 0.85rem; text-transform: uppercase;">Type</th>
                            <th style="padding-bottom: 1rem; color: var(--text-dim); font-size: 0.85rem; text-transform: uppercase;">Size</th>
                            <th style="padding-bottom: 1rem; color: var(--text-dim); font-size: 0.85rem; text-transform: uppercase; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $doc)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td style="padding: 1rem 0;">
                                    <div style="font-weight: 600;">{{ $doc->original_name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-dim);">{{ $doc->created_at->format('d M, Y') }}</div>
                                </td>
                                <td style="padding: 1rem 0;">
                                    <span style="background: rgba(255,255,255,0.05); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; text-transform: uppercase;">{{ $doc->type }}</span>
                                </td>
                                <td style="padding: 1rem 0; color: var(--text-dim); font-size: 0.9rem;">
                                    {{ round($doc->size_bytes / 1024, 1) }} KB
                                </td>
                                <td style="padding: 1rem 0; text-align: right;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank" style="color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600;">View</a>
                                        <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Delete this document forever?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: #ef4444; padding: 0; cursor: pointer; font-size: 0.9rem; font-weight: 600;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
