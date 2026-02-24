<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    /**
     * عرض جميع الخدمات
     */
    public function index()
    {
        $services = Service::all();
        
        return response()->json([
            'success' => true,
            'data' => $services
        ]);
    }

    /**
     * إضافة خدمة جديدة
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:services',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $service = Service::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ تم إضافة الخدمة بنجاح',
            'data' => $service
        ], 201);
    }

    /**
     * عرض خدمة واحدة
     */
    public function show($id)
    {
        $service = Service::find($id);
        
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => '❌ الخدمة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service
        ]);
    }

    /**
     * تحديث خدمة
     */
    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => '❌ الخدمة غير موجودة'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:services,name,' . $id,
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $service->update([
            'name' => $request->name ?? $service->name,
            'description' => $request->description ?? $service->description
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث الخدمة بنجاح',
            'data' => $service
        ]);
    }

    /**
     * حذف خدمة
     */
    public function destroy($id)
    {
        $service = Service::find($id);
        
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => '❌ الخدمة غير موجودة'
            ], 404);
        }

        // التحقق من وجود موظفين مرتبطين
        if ($service->employers()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن حذف الخدمة لأنها مرتبطة بموظفين'
            ], 400);
        }

        // التحقق من وجود مراسلات مرتبطة
        if ($service->courriers()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا يمكن حذف الخدمة لأنها مرتبطة بمراسلات'
            ], 400);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف الخدمة بنجاح'
        ]);
    }
}
