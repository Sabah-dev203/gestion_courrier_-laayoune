<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Service;
use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CourrierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::with(['service', 'employer']);

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('courrier_status', $request->status);
        }

        if ($request->has('priority') && $request->priority != '') {
            $query->where('priority', $request->priority);
        }

        if ($request->has('service_id') && $request->service_id != '') {
            $query->where('service_id', $request->service_id);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $query->orderBy('created_at', 'desc');

        if ($request->has('limit')) {
            $courriers = $query->limit($request->limit)->get();
            return response()->json($courriers);
        }

        $courriers = $query->paginate(15);
        return response()->json($courriers);
    }

    /**
     * إضافة مراسلة جديدة مع عدة ملفات (حتى 50MB)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reference' => 'required|string|unique:courriers',
            'type' => 'required|in:entrant,sortant',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'employer_id' => 'nullable|exists:employers,id',
            'priority' => 'required|in:urgent,normal',
            'date_reception' => 'nullable|date',
            'date_envoi' => 'nullable|date',
            'date_limite' => 'nullable|date',
            'deadline' => 'nullable|date',
            'fichiers.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip,rar|max:51200' // 50MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('fichiers');
        
        if ($request->hasFile('fichiers')) {
            $uploadedFiles = [];
            foreach ($request->file('fichiers') as $file) {
                $path = $file->store('courriers', 'public');
                $uploadedFiles[] = $path;
            }
            $data['fichier'] = json_encode($uploadedFiles);
        }

        $data['status'] = 'recu';
        $data['courrier_status'] = 'en_attente';

        $courrier = Courrier::create($data);

        return response()->json([
            'success' => true,
            'message' => '✅ تم إضافة المراسلة بنجاح',
            'data' => $courrier->load(['service', 'employer'])
        ], 201);
    }

    public function show($id)
    {
        $courrier = Courrier::with(['service', 'employer', 'documents'])->find($id);
        
        if (!$courrier) {
            return response()->json([
                'success' => false,
                'message' => '❌ المراسلة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $courrier
        ]);
    }

    public function update(Request $request, $id)
    {
        $courrier = Courrier::find($id);
        
        if (!$courrier) {
            return response()->json([
                'success' => false,
                'message' => '❌ المراسلة غير موجودة'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'reference' => 'sometimes|string|unique:courriers,reference,' . $id,
            'type' => 'sometimes|in:entrant,sortant',
            'subject' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'service_id' => 'sometimes|exists:services,id',
            'employer_id' => 'nullable|exists:employers,id',
            'status' => 'sometimes|in:recu,en_cours,traite,archive',
            'courrier_status' => 'sometimes|in:en_attente,en_cours,traite,retarde',
            'priority' => 'sometimes|in:urgent,normal',
            'date_reception' => 'nullable|date',
            'date_envoi' => 'nullable|date',
            'date_limite' => 'nullable|date',
            'deadline' => 'nullable|date',
            'date_traitement' => 'nullable|date',
            'fichiers.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip,rar|max:51200', // 50MB
            'existing_files' => 'nullable|json'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except(['fichiers', 'existing_files']);
        
        $existingFiles = $request->input('existing_files') ? json_decode($request->input('existing_files'), true) : [];
        
        if ($request->hasFile('fichiers')) {
            $uploadedFiles = $existingFiles;
            
            foreach ($request->file('fichiers') as $file) {
                $path = $file->store('courriers', 'public');
                $uploadedFiles[] = $path;
            }
            $data['fichier'] = json_encode($uploadedFiles);
        } else {
            $data['fichier'] = json_encode($existingFiles);
        }

        $courrier->update($data);

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث المراسلة بنجاح',
            'data' => $courrier->load(['service', 'employer'])
        ]);
    }

    public function destroy($id)
    {
        $courrier = Courrier::find($id);
        
        if (!$courrier) {
            return response()->json([
                'success' => false,
                'message' => '❌ المراسلة غير موجودة'
            ], 404);
        }

        if ($courrier->fichier) {
            $files = json_decode($courrier->fichier, true) ?: [];
            foreach ($files as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $courrier->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف المراسلة بنجاح'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $courrier = Courrier::find($id);
        
        if (!$courrier) {
            return response()->json([
                'success' => false,
                'message' => '❌ المراسلة غير موجودة'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:recu,en_cours,traite,archive',
            'courrier_status' => 'sometimes|in:en_attente,en_cours,traite,retarde'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $courrier->status = $request->status;
        
        if ($request->has('courrier_status')) {
            $courrier->courrier_status = $request->courrier_status;
        }

        if ($request->status === 'traite') {
            $courrier->date_traitement = now();
            $courrier->courrier_status = 'traite';
        }

        $courrier->save();

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث حالة المراسلة بنجاح',
            'data' => $courrier
        ]);
    }
}