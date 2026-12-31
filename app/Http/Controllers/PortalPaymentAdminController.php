<?php

namespace App\Http\Controllers;

use App\Models\PortalPayment;
use Illuminate\Http\Request;

/** ERP : suivi des paiements en ligne du portail (lecture seule), avec ceux à vérifier en premier. */
class PortalPaymentAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $q = PortalPayment::with('customer:id,name,code')->orderByRaw("CASE WHEN status = 'paid_review' THEN 0 ELSE 1 END")->orderByDesc('id');
        if (isset(PortalPayment::LABELS[$status])) $q->where('status', $status);
        $counts = PortalPayment::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status')->all();
        return view('b2b_payments', ['rows' => $q->paginate(30)->appends(['status' => $status]), 'status' => $status, 'counts' => $counts]);
    }
}
