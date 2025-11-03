<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Tag;
use App\Models\DocumentHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        // $query = Document::with('tags')->where('user_id', Auth::id());
        // if ($request->tag)
        //     $query->whereHas('tags', fn($q) => $q->where('name', $request->tag));
        // if ($request->search)
        //     $query->where('title', 'like', "%{$request->search}%");
        // return $query->get();
        $documents = Document::where('user_id', auth()->id())->get();

        return response()->json($documents);

    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,txt|max:2048',
        ]);

        // ✅ Sauvegarde du fichier dans storage/app/documents
        $path = $request->file('file')->store('documents');

        // ✅ Création du document avec le chemin du fichier
        $document = Document::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'file_path' => $path,
        ]);

        return response()->json($document, 201);


    }

    public function download($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('view', $document);
        DocumentHistory::create(['document_id' => $document->id, 'user_id' => Auth::id(), 'action' => 'download']);
        return Storage::disk('local')->download($document->file_path);
    }

    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $this->authorize('delete', $document);
        Storage::delete($document->file_path);
        $document->tags()->detach();
        $document->delete();
        DocumentHistory::create(['document_id' => $id, 'user_id' => Auth::id(), 'action' => 'delete']);
        return response()->json(['message' => 'Document supprimé']);
    }
}
