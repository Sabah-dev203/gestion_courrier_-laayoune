<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotificationController extends Controller
{
    /**
     * عرض إشعارات المستخدم الحالي
     */
    public function index(Request $request)
    {
        $query = Notification::forUser(auth()->id())
                            ->orderBy('created_at', 'desc');

        // فلترة حسب النوع
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        // فلترة حسب حالة القراءة
        if ($request->has('is_read') && $request->is_read != '') {
            $query->where('is_read', $request->is_read);
        }

        // تحديد العدد
        if ($request->has('limit')) {
            $notifications = $query->limit($request->limit)->get();
            return response()->json($notifications);
        }

        $notifications = $query->paginate(20);
        return response()->json($notifications);
    }

    /**
     * إنشاء إشعار جديد (Admin فقط)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,danger',
            'icon' => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'action_text' => 'nullable|string|max:50',
            'action_url' => 'nullable|string|max:255',
            'data' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        
        // تعيين أيقونة افتراضية حسب النوع
        if (empty($data['icon'])) {
            $icons = [
                'info' => 'ℹ️',
                'success' => '✅',
                'warning' => '⚠️',
                'danger' => '❌'
            ];
            $data['icon'] = $icons[$data['type']] ?? '📌';
        }

        $notification = Notification::create($data);

        return response()->json([
            'success' => true,
            'message' => '✅ تم إنشاء الإشعار بنجاح',
            'data' => $notification
        ], 201);
    }

    /**
     * عرض إشعار واحد
     */
    public function show($id)
    {
        $notification = Notification::forUser(auth()->id())
                                   ->find($id);
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => '❌ الإشعار غير موجود'
            ], 404);
        }

        // تحديد كمقروء عند العرض
        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        return response()->json([
            'success' => true,
            'data' => $notification
        ]);
    }

    /**
     * تحديث إشعار (Admin فقط)
     */
    public function update(Request $request, $id)
    {
        $notification = Notification::find($id);
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => '❌ الإشعار غير موجود'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|string|max:255',
            'message' => 'sometimes|string',
            'type' => 'sometimes|in:info,success,warning,danger',
            'icon' => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'action_text' => 'nullable|string|max:50',
            'action_url' => 'nullable|string|max:255',
            'data' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $notification->update($request->all());

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديث الإشعار بنجاح',
            'data' => $notification
        ]);
    }

    /**
     * حذف إشعار
     */
    public function destroy($id)
    {
        $notification = Notification::forUser(auth()->id())
                                   ->find($id);
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => '❌ الإشعار غير موجود'
            ], 404);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => '✅ تم حذف الإشعار بنجاح'
        ]);
    }

    /**
     * تحديد إشعار كمقروء
     */
    public function markAsRead($id)
    {
        $notification = Notification::forUser(auth()->id())
                                   ->where('is_read', false)
                                   ->find($id);
        
        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => '❌ الإشعار غير موجود'
            ], 404);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => '✅ تم تحديد الإشعار كمقروء'
        ]);
    }

    /**
     * تحديد الكل كمقروء
     */
    public function markAllAsRead()
    {
        $count = Notification::forUser(auth()->id())
                            ->where('is_read', false)
                            ->update([
                                'is_read' => true,
                                'read_at' => now()
                            ]);

        return response()->json([
            'success' => true,
            'message' => "✅ تم تحديد {$count} إشعارات كمقروءة"
        ]);
    }

    /**
     * إحصائيات الإشعارات
     */
    public function getStats()
    {
        $userId = auth()->id();
        
        $stats = [
            'total' => Notification::forUser($userId)->count(),
            'unread' => Notification::forUser($userId)->where('is_read', false)->count(),
            'read' => Notification::forUser($userId)->where('is_read', true)->count(),
            'by_type' => Notification::forUser($userId)
                                    ->selectRaw('type, count(*) as count')
                                    ->groupBy('type')
                                    ->get(),
            'recent' => Notification::forUser($userId)
                                   ->orderBy('created_at', 'desc')
                                   ->limit(5)
                                   ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * حذف جميع الإشعارات المقروءة
     */
    public function clearRead()
    {
        $count = Notification::forUser(auth()->id())
                            ->where('is_read', true)
                            ->delete();

        return response()->json([
            'success' => true,
            'message' => "✅ تم حذف {$count} إشعار مقروء"
        ]);
    }
}
