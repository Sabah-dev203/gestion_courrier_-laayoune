<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController; // ✅ IMPORTANT: زيدي هاد السطر
use App\Models\User;
use App\Models\Service;
use App\Models\Employer;
use App\Models\Courrier;
use App\Models\Document;

// -------------------- LOGIN (PUBLIC) --------------------
Route::post('/login', [AuthController::class, 'login']);

// -------------------- PROTECTED ROUTES (SANCTUM) --------------------
Route::middleware('auth:sanctum')->group(function () {

    // ============= DASHBOARD STATS المتقدمة =============
    Route::get('/dashboard-stats', function () {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $courrierStats = [
            'total' => Courrier::count(),
            'en_attente' => Courrier::where('courrier_status', 'en_attente')->count(),
            'en_cours' => Courrier::where('courrier_status', 'en_cours')->count(),
            'traite' => Courrier::where('courrier_status', 'traite')->count(),
            'retarde' => Courrier::where('courrier_status', 'retarde')->count(),
            'delayed' => Courrier::where('deadline', '<', now())
                        ->where('courrier_status', '!=', 'traite')
                        ->count(),
            'in_progress' => Courrier::where('courrier_status', 'en_cours')->count(),
        ];
        
        // 🛡️ ADMIN
        if ($user->role === 'admin') {
            return response()->json([
                'role' => 'admin',
                'message' => 'مرحباً مدير النظام - لديك صلاحية كاملة',
                'stats' => [
                    'users_count' => User::count(),
                    'services_count' => Service::count(),
                    'employers_count' => Employer::count(),
                    'documents_count' => Document::count(),
                    'courriers' => $courrierStats,
                ],
                'permissions' => [
                    'can_manage_users' => true,
                    'can_manage_services' => true,
                    'can_manage_employers' => true,
                    'can_manage_courriers' => true,
                    'can_manage_documents' => true,
                ]
            ]);
        }
        
        // 📋 RESPONSABLE
        elseif ($user->role === 'responsable') {
            return response()->json([
                'role' => 'responsable',
                'message' => 'مرحباً مسؤول المراسلات - يمكنك إدارة المراسلات',
                'stats' => [
                    'services_count' => Service::count(),
                    'employers_count' => Employer::count(),
                    'documents_count' => Document::count(),
                    'courriers' => $courrierStats,
                ],
                'permissions' => [
                    'can_manage_users' => false,
                    'can_manage_services' => true,
                    'can_manage_employers' => true,
                    'can_manage_courriers' => true,
                    'can_manage_documents' => true,
                ]
            ]);
        }
        
        // 👤 UTILISATEUR
        elseif ($user->role === 'utilisateur') {
            return response()->json([
                'role' => 'utilisateur',
                'message' => 'مرحباً - صلاحية قراءة فقط',
                'stats' => [
                    'documents_count' => Document::count(),
                    'courriers' => [
                        'total' => $courrierStats['total'],
                        'en_cours' => $courrierStats['en_cours'],
                        'traite' => $courrierStats['traite'],
                        'retarde' => $courrierStats['retarde'],
                    ],
                ],
                'permissions' => [
                    'can_manage_users' => false,
                    'can_manage_services' => false,
                    'can_manage_employers' => false,
                    'can_manage_courriers' => false,
                    'can_view_courriers' => true,
                    'can_view_documents' => true,
                ]
            ]);
        }

        return response()->json(['error' => 'Unauthorized role'], 403);
    });

    // -------------------- LOGOUT --------------------
    Route::post('/logout', [AuthController::class, 'logout']);

    // -------------------- GET CURRENT USER --------------------
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'role' => $request->user()->role
        ]);
    });

    // ============= ✅ CRUD المستخدمين (جديد) =============
    Route::apiResource('users', UserController::class);
    
    // ✅ تغيير حالة المستخدم
    Route::patch('/users/{id}/toggle-status', function ($id) {
        $user = User::find($id);
        if ($user) {
            $user->status = !$user->status;
            $user->save();
            return response()->json([
                'success' => true,
                'message' => '✅ تم تغيير حالة المستخدم'
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => '❌ المستخدم غير موجود'
        ], 404);
    });
    
    // ✅ البحث عن المستخدمين
    Route::get('/users/search/{query}', function ($query) {
        $users = User::where('name', 'like', "%{$query}%")
                     ->orWhere('email', 'like', "%{$query}%")
                     ->get();
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    });

    // -------------------- API RESOURCES --------------------
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('employers', EmployerController::class);
    Route::apiResource('courriers', CourrierController::class);
    Route::apiResource('documents', DocumentController::class);
    Route::apiResource('historiques', HistoriqueController::class);
    Route::apiResource('notifications', NotificationController::class);
    
    // ✅ إضافي: إحصائيات للمراسلات المتأخرة
    Route::get('/courriers/delayed', function () {
        return Courrier::where('deadline', '<', now())
                       ->where('courrier_status', '!=', 'traite')
                       ->get();
    });
    
    // ✅ إضافي: تحديث حالة المراسلة
    Route::patch('/courriers/{id}/status', [CourrierController::class, 'updateStatus']);
});
// -------------------- NOTIFICATIONS ROUTES --------------------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/stats', [NotificationController::class, 'getStats']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::post('/notifications', [NotificationController::class, 'store']); // Admin only
    Route::put('/notifications/{id}', [NotificationController::class, 'update']); // Admin only
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/clear-read', [NotificationController::class, 'clearRead']);
});
// -------------------- FALLBACK ROUTE --------------------
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Route non trouvée'
    ], 404);
});