<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployerController extends Controller
{
    /**
     * عرض جميع الموظفين
     */
    public function index()
    {
        $employers = Employer::with('service')->get();
        
        return response()->json([
            'success' => true,
            'data' => $employers
        ]);
    }

    /**
     * إضافة موظف جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',      // ✅ الاسم الكامل
            'poste' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employers',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'service_id' => 'required|exists:services,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $employer = Employer::create([
            'name' => $request->name,
            'poste' => $request->poste,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'service_id' => $request->service_id
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ تم إضافة الموظف بنجاح',
            'data' => $employer->load('service')
        ], 201);
    }

    /**
     * عرض موظف واحد
     */
    public function show($id)
    {
        $employer = Employer::with('service')->find($id);
        
        if (!$employer) {
            return response()->json([
                'success' => false,
                'message' => '❌ الموظف غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $employer
        ]);
    }

    /**
     * تحديث بيانات موظف
     */
    public function update(Request $request, $id)
    {
        $employer = Employer::find($id);
        
        if (!$employer) {
            return response()->json([
                'success' => false,
                'message' => '❌ الموظف غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'poste' => 'sometimes|string|max:255',
            'email' => 'nullable|email|unique:employers,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'service_id' => 'sometimes|exists:services,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $employer->update([
            'name' => $request->name ?? $employer->name,
            'poste' => $request->poste ?? $employer->poste,
            'email' => $request->email ?? $employer->email,
            'telephone' => $request->telephone ?? $employer->telephone,
            'adresse' => $request->adresse ?? $employer->adresse,
            'service_id' => $request->service_id ?? $employer->service_id
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث الموظف بنجاح',
            'data' => $employer->load('service')
        ]);
    }

    /**
     * حذف موظف
     */
    public function destroy($id)
    {
        $employer = Employer::find($id);
        
        if (!$employer) {
            return response()->json([
                'success' => false,
                'message' => '❌ الموظف غير موجود'
            ], 404);
        }

        // التحقق من وجود مراسلات مرتبطة
        if ($employer->courriers()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن حذف الموظف لأنه مرتبط بمراسلات'
            ], 400);
        }

        $employer->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف الموظف بنجاح'
        ]);
    }

    /**
     * البحث عن موظفين
     */
    public function search(Request $request)
    {
        $query = Employer::with('service');

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $employers = $query->get();

        return response()->json([
            'success' => true,
            'data' => $employers
        ]);
    }

    /**
     * الحصول على الموظفين حسب الخدمة
     */
    public function getByService($serviceId)
    {
        $employers = Employer::where('service_id', $serviceId)
                            ->with('service')
                            ->get();

        return response()->json([
            'success' => true,
            'data' => $employers
        ]);
    }
}