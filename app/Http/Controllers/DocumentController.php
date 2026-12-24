<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Document;
use App\Support\Confidentiality;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $levels = Confidentiality::visibleLevels($user);

        $documents = Document::with('owner')
            ->whereIn('confidentiality', $levels)
            ->latest()
            ->get();

        return view('documents.index', compact('documents', 'user', 'levels'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (! Permissions::has($user, 'documents.upload')) {
            AuditLog::record('denied', $user, null, ['reason' => 'permission', 'permission' => 'documents.upload']);
            abort(403, 'Vous n\'avez pas la permission de déposer des documents.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['nullable', 'string', 'max:100'],
            'confidentiality' => ['required', Rule::in(Confidentiality::visibleLevels($user))],
            'file' => ['required', 'file', 'max:5120', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,png,jpg,jpeg'],
        ]);

        $file = $request->file('file');
        $size = $file->getSize();
        $originalName = $file->getClientOriginalName();
        $mime = $file->getClientMimeType();
        $path = $file->store('documents');

        $document = Document::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
            'confidentiality' => $data['confidentiality'],
            'file_path' => $path,
            'original_name' => $originalName,
            'mime_type' => $mime,
            'size' => $size,
            'owner_id' => $user->id,
        ]);

        AuditLog::record('upload', $user, $document->id, [
            'title' => $document->title,
            'confidentiality' => $document->confidentiality,
        ]);

        return redirect()->route('documents.index')->with('status', 'Document ajouté.');
    }

    public function download(Request $request, Document $document)
    {
        $user = $request->user();

        if (! Confidentiality::allows($user, $document->confidentiality)) {
            AuditLog::record('denied', $user, $document->id, ['reason' => 'confidentiality']);
            abort(403, 'Niveau de confidentialité insuffisant.');
        }

        abort_unless(Storage::exists($document->file_path), 404);

        AuditLog::record('download', $user, $document->id);

        return Storage::download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, Document $document)
    {
        $user = $request->user();

        $isOwnerOrAdmin = $user->role === 'admin' || $document->owner_id === $user->id;

        if (! Permissions::has($user, 'documents.delete')) {
            AuditLog::record('denied', $user, $document->id, ['reason' => 'permission', 'permission' => 'documents.delete']);
            abort(403, 'Vous n\'avez pas la permission de supprimer des documents.');
        }

        if (! $isOwnerOrAdmin || ! Confidentiality::allows($user, $document->confidentiality)) {
            AuditLog::record('denied', $user, $document->id, ['reason' => 'delete_forbidden']);
            abort(403);
        }

        AuditLog::record('delete', $user, $document->id, ['title' => $document->title]);

        Storage::delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('status', 'Document supprimé.');
    }
}
