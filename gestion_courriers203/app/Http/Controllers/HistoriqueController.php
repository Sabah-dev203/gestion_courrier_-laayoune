<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoriqueController extends Controller
{
    /**
     * عرض جميع السجلات
     */
    public function index(Request $request)
    {
        $query = Historique::with('user')->orderBy('created_at', 'desc');

        // فلترة حسب نوع الكيان
        if ($request->has('entity_type') && $request->entity_type != '') {
            $query->where('entity_type', 'like', '%' . $request->entity_type . '%');
        }

        // فلترة حسب الإجراء
        if ($request->has('action') && $request->action != '') {
            $query->where('action', $request->action);
        }

        // فلترة حسب المستخدم
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }

        // فلترة حسب التاريخ
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // بحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('entity_type', 'like', "%{$search}%");
            });
        }

        if ($request->has('limit')) {
            $historiques = $query->limit($request->limit)->get();
            return response()->json($historiques);
        }

        $historiques = $query->paginate(20);
        return response()->json($historiques);
    }

    /**
     * عرض سجل واحد
     */
    public function show($id)
    {
        $historique = Historique::with('user')->find($id);
        
        if (!$historique) {
            return response()->json([
                'success' => false,
                'message' => '❌ السجل غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $historique
        ]);
    }

    /**
     * إحصائيات التاريخ
     */
    public function getStats()
    {
        $stats = [
            'total' => Historique::count(),
            'today' => Historique::whereDate('created_at', today())->count(),
            'this_week' => Historique::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => Historique::whereMonth('created_at', now()->month)->count(),
            
            'by_action' => Historique::selectRaw('action, count(*) as count')
                                    ->groupBy('action')
                                    ->get(),
            
            'by_entity' => Historique::selectRaw(
                                "CASE 
                                    WHEN entity_type LIKE '%Courrier%' THEN 'مراسلة'
                                    WHEN entity_type LIKE '%Document%' THEN 'مستند'
                                    WHEN entity_type LIKE '%User%' THEN 'مستخدم'
                                    WHEN entity_type LIKE '%Service%' THEN 'خدمة'
                                    WHEN entity_type LIKE '%Employer%' THEN 'موظف'
                                    ELSE 'أخرى'
                                END as type, count(*) as count")
                                ->groupBy('type')
                                ->get(),
            
            'by_user' => Historique::selectRaw('user_id, count(*) as count')
                                  ->with('user:id,name')
                                  ->groupBy('user_id')
                                  ->orderBy('count', 'desc')
                                  ->limit(5)
                                  ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
