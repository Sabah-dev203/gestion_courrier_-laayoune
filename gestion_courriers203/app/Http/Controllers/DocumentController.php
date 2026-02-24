<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Courrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * عرض جميع المستندات
     */
    public function index(Request $request)
    {
        $query = Document::with(['user', 'courrier']);

        // فلترة حسب المراسلة
        if ($request->has('courrier_id')) {
            $query->where('courrier_id', $request->courrier_id);
        }

        // فلترة حسب النوع
        if ($request->has('type')) {
            $query->where('type', 'like', '%' . $request->type . '%');
        }

        // بحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // ترتيب
        $query->orderBy('created_at', 'desc');

        if ($request->has('limit')) {
            $documents = $query->limit($request->limit)->get();
            return response()->json($documents);
        }

        $documents = $query->paginate(15);
        return response()->json($documents);
    }

    /**
     * رفع مستند جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|max:100',
            'courrier_id' => 'nullable|exists:courriers,id',
            'fichier' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('fichier');
        
        // رفع الملف
        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $path = $file->store('documents', 'public');
            $data['fichier'] = $path;
            $data['taille'] = $file->getSize();
            $data['extension'] = $file->getClientOriginalExtension();
        }

        $data['user_id'] = auth()->id();

        $document = Document::create($data);

        return response()->json([
            'success' => true,
            'message' => '✅ تم رفع المستند بنجاح',
            'data' => $document->load(['user', 'courrier'])
        ], 201);
    }

    /**
     * عرض مستند واحد
     */
    public function show($id)
    {
        $document = Document::with(['user', 'courrier'])->find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => '❌ المستند غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $document
        ]);
    }

    /**
     * تحميل المستند
     */
    public function download($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => '❌ المستند غير موجود'
            ], 404);
        }

        if (!Storage::disk('public')->exists($document->fichier)) {
            return response()->json([
                'success' => false,
                'message' => '❌ الملف غير موجود على الخادم'
            ], 404);
        }

        return Storage::disk('public')->download($document->fichier, $document->titre . '.' . $document->extension);
    }

    /**
     * تحديث مستند
     */
    public function update(Request $request, $id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => '❌ المستند غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|string|max:100',
            'courrier_id' => 'nullable|exists:courriers,id',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,zip|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('fichier');
        
        // رفع ملف جديد
        if ($request->hasFile('fichier')) {
            // حذف الملف القديم
            if ($document->fichier) {
                Storage::disk('public')->delete($document->fichier);
            }
            
            $file = $request->file('fichier');
            $path = $file->store('documents', 'public');
            $data['fichier'] = $path;
            $data['taille'] = $file->getSize();
            $data['extension'] = $file->getClientOriginalExtension();
        }

        $document->update($data);

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث المستند بنجاح',
            'data' => $document->load(['user', 'courrier'])
        ]);
    }

    /**
     * حذف مستند
     */
    public function destroy($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => '❌ المستند غير موجود'
            ], 404);
        }

        // حذف الملف
        if ($document->fichier) {
            Storage::disk('public')->delete($document->fichier);
        }

        $document->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف المستند بنجاح'
        ]);
    }

    /**
     * إحصائيات المستندات
     */
    public function getStats()
    {
        $stats = [
            'total' => Document::count(),
            'total_size' => Document::sum('taille'),
            'by_type' => Document::selectRaw('type, count(*) as count')
                                ->groupBy('type')
                                ->get(),
            'recent' => Document::with('user')
                               ->orderBy('created_at', 'desc')
                               ->limit(5)
                               ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}