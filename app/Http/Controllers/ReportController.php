<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\Payment;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:antre,dikerjakan,menunggu_part,selesai,batal'],
            'payment_status' => ['nullable', 'in:paid,unpaid'],
            'mechanic_id' => ['nullable', 'integer', 'exists:mechanics,id'],
        ]);

        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();
        $periodOrders = WorkOrder::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59']);

        $orders = (clone $periodOrders)->with(['vehicle', 'mechanic'])
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($data['payment_status'] ?? null, fn ($query, $paymentStatus) => $query->where('payment_status', $paymentStatus))
            ->when($data['mechanic_id'] ?? null, fn ($query, $mechanicId) => $query->where('mechanic_id', $mechanicId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', [
            'workOrders' => $orders,
            'mechanics' => Mechanic::orderBy('name')->get(['id', 'name']),
            'filters' => ['from' => $from, 'to' => $to] + $data,
            'workOrderCount' => (clone $periodOrders)->count(),
            'completedValue' => (clone $periodOrders)->where('status', 'selesai')->sum('grand_total'),
            'outstandingValue' => (clone $periodOrders)->where('status', 'selesai')->where('payment_status', 'unpaid')->sum('grand_total'),
            'cashReceived' => Payment::where('status', 'paid')->whereBetween('paid_at', [$from.' 00:00:00', $to.' 23:59:59'])->sum('paid_amount'),
        ]);
    }
}
