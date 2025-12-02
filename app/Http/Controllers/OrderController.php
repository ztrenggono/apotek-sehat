<?php

namespace App\Http\Controllers;

use Excel;
use App\Exports\OrdersExport;
use PDF;
use Carbon\Carbon;
use App\Models\Medicine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource for cashier.
     */
    public function index(Request $request)
    {
        $query = Order::with('user'); 

        if ($request->has('search')) {
            $tanggalFilter = Carbon::parse($request->search)->toDateString();
            $query->whereDate('created_at', $tanggalFilter);
        }

        $orders = $query->orderBy('created_at', 'desc')->simplePaginate(10);

        return view("order.kasir.index", compact("orders"));
    }

    /**
     * Show form for creating a new resource.
     */
    public function create()
    {
        $medicines = Medicine::where('stock', '>', 0)->orderBy('name')->get();
        return view("order.kasir.create", compact('medicines'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_customer' => 'required|string|max:255',
            'phone_customer' => 'nullable|string|max:20',
            'medicines' => 'required|array|min:1',
            'medicines.*' => 'required|exists:medicines,id',
            'qtys' => 'required|array|min:1',
            'qtys.*' => 'required|integer|min:1',
        ]);

        $medicines = $request->medicines;
        $qtys = $request->qtys;

        if (count($medicines) !== count($qtys)) {
            return redirect()->back()->with('failed', 'Data obat dan jumlah tidak sesuai.');
        }

        $arrayAssocMedicines = [];
        $totalPrice = 0;

        // Use database transaction for data integrity
        DB::beginTransaction();
        try {
            foreach ($medicines as $index => $medicineId) {
                $medicine = Medicine::find($medicineId);
                $qty = $qtys[$index];
                $subPrice = $medicine->price * $qty;

                // Check stock
                if ($qty > $medicine->stock) {
                    DB::rollBack();
                    return redirect()->back()->with('failed', 'Stok obat ' . $medicine->name . ' tidak mencukupi. Tersedia: ' . $medicine->stock);
                }

                $arrayItem = [
                    "id" => $medicineId,
                    "nama_medicine" => $medicine->name,
                    "qty" => $qty,
                    "price" => $medicine->price,
                    "sub_price" => $subPrice,
                ];

                array_push($arrayAssocMedicines, $arrayItem);
                $totalPrice += $subPrice;

                // Reduce stock
                $medicine->decrement('stock', $qty);
            }

            // Calculate with PPN (11%)
            $priceWithPPN = $totalPrice + ($totalPrice * 0.11);
            
            $order = Order::create([
                'user_id' => Auth::user()->id,
                'medicines' => $arrayAssocMedicines,
                'name_customer' => $request->name_customer,
                'phone_customer' => $request->phone_customer,
                'total_price' => $priceWithPPN,
            ]);

            DB::commit();

            if ($order) {
                return redirect()->route('kasir.order.print', $order->id)
                    ->with('success', 'Transaksi berhasil dibuat!');
            } else {
                DB::rollBack();
                return redirect()->back()->with('failed', 'Gagal membuat data pembelian. Silahkan coba kembali!');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('failed', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display specified resource.
     */
    public function show($id)
    {
        $order = Order::with('user')->find($id);
        if (!$order) {
            abort(404);
        }
        return view('order.kasir.print', compact('order'));
    }

    /**
     * Download PDF receipt
     */
    public function downloadPDF($id){
        $order = Order::with('user')->find($id);
        if (!$order) {
            abort(404);
        }
        
        view()->share('order', $order->toArray());
        $pdf = PDF::loadView('order.kasir.download-pdf', $order->toArray());
        return $pdf->download('receipt_' . $order->id . '_' . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Display admin data page with statistics
     */
    public function data(Request $request){
        $query = Order::with('user');
        
        // Filter by cashier if cashier_id is provided
        if ($request->has('cashier_id') && $request->cashier_id) {
            $query->where('user_id', $request->cashier_id);
        }
        
        // Apply sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'highest':
                $query->orderBy('total_price', 'desc');
                break;
            case 'lowest':
                $query->orderBy('total_price', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $orders = $query->simplePaginate(10);
        $cashiers = \App\Models\User::where('role', 'cashier')->orderBy('name')->get();
        $selectedCashier = $request->cashier_id ?? null;
        
        // Calculate statistics
        $totalRevenue = Order::when($request->cashier_id, function($query) use ($request) {
            return $query->where('user_id', $request->cashier_id);
        })->sum('total_price');
        
        $totalMedicines = 0;
        $orders->each(function($order) use (&$totalMedicines) {
            $totalMedicines += array_sum(array_column($order->medicines, 'qty'));
        });
        
        $avgTransaction = $orders->count() > 0 ? $totalRevenue / $orders->count() : 0;
        
        return view("order.admin.index", compact(
            'orders', 
            'cashiers', 
            'selectedCashier',
            'totalRevenue',
            'totalMedicines',
            'avgTransaction'
        ));
    }

    /**
     * Export data to Excel
     */
    public function exportExcel(){
        $file_name = 'data_pembelian_' . date('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new OrdersExport, $file_name);
    }
    
    /**
     * Search orders with filters
     */
    public function search(Request $request){
        $key = $request->search;
        $query = Order::with('user')->whereDate('created_at', $key);
        
        // Also filter by cashier if cashier_id is provided
        if ($request->has('cashier_id') && $request->cashier_id) {
            $query->where('user_id', $request->cashier_id);
        }
        
        // Apply sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'highest':
                $query->orderBy('total_price', 'desc');
                break;
            case 'lowest':
                $query->orderBy('total_price', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $orders = $query->simplePaginate(10);
        $cashiers = \App\Models\User::where('role', 'cashier')->orderBy('name')->get();
        $selectedCashier = $request->cashier_id ?? null;
        
        // Calculate statistics
        $totalRevenue = $orders->sum('total_price');
        $totalMedicines = 0;
        $orders->each(function($order) use (&$totalMedicines) {
            $totalMedicines += array_sum(array_column($order->medicines, 'qty'));
        });
        $avgTransaction = $orders->count() > 0 ? $totalRevenue / $orders->count() : 0;

        return view('order.admin.index', compact(
            'orders', 
            'cashiers', 
            'selectedCashier',
            'totalRevenue',
            'totalMedicines',
            'avgTransaction'
        ));
    }

    /**
     * Get medicine details via AJAX
     */
    public function getMedicine($id){
        $medicine = Medicine::find($id);
        if (!$medicine) {
            return response()->json(['error' => 'Medicine not found'], 404);
        }
        return response()->json($medicine);
    }
    
    /**
     * Check stock availability for multiple medicines
     */
    public function checkStock(Request $request)
    {
        $medicineIds = $request->input('medicine_ids', []);
        $qtys = $request->input('qtys', []);
        
        $stockStatus = [];
        
        foreach ($medicineIds as $index => $medicineId) {
            $medicine = Medicine::find($medicineId);
            if ($medicine) {
                $requestedQty = $qtys[$index] ?? 0;
                $stockStatus[$medicineId] = [
                    'name' => $medicine->name,
                    'stock' => $medicine->stock,
                    'requested' => $requestedQty,
                    'available' => $medicine->stock >= $requestedQty,
                    'price' => $medicine->price
                ];
            }
        }
        
        return response()->json($stockStatus);
    }

    /**
     * Get order details via AJAX
     */
    public function getOrderDetails($id)
    {
        $order = Order::with('user')->find($id);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }
        
        return response()->json($order);
    }
    
    /**
     * Show the print view for order
     */
    public function print($id)
    {
        $order = Order::with('user')->find($id);
        if (!$order) {
            abort(404);
        }
        return view('order.kasir.print', compact('order'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
