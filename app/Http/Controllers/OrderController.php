<?php

namespace App\Http\Controllers;

use App\Order;
use App\ServiceOrder;
use App\Course;
use App\Service;
use App\Student;
use App\FreelancerApplication;
use App\ClientApplication;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * Display all orders (admin)
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'course'])
                     ->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20);
        
        // Get statistics
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'pending_payments' => Order::where('payment_status', 'pending')->sum('total_amount')
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display service orders (admin)
     */
    public function serviceOrders(Request $request)
    {
        $query = ServiceOrder::with(['service', 'user', 'student', 'freelancer', 'client'])
                            ->latest();

        // Apply similar filters as above
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20);
        
        $stats = [
            'total_orders' => ServiceOrder::count(),
            'pending_orders' => ServiceOrder::where('status', 'pending')->count(),
            'completed_orders' => ServiceOrder::where('status', 'completed')->count(),
            'total_revenue' => ServiceOrder::where('payment_status', 'paid')->sum('total_amount')
        ];

        return view('admin.orders.service-orders', compact('orders', 'stats'));
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load(['user', 'course', 'course.mentor']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show service order details
     */
    public function showServiceOrder(ServiceOrder $order)
    {
        $order->load(['service', 'user', 'student', 'freelancer', 'client']);
        return view('admin.orders.show-service-order', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $request->status,
            'completed_at' => $request->status === 'completed' ? now() : null
        ]);

        // Log status change
        DB::table('order_status_logs')->insert([
            'order_id' => $order->id,
            'order_type' => 'course',
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'notes' => $request->notes,
            'changed_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Send notification email to customer
        if ($request->status === 'completed' && $order->customer_email) {
            // Mail::to($order->customer_email)->send(new OrderCompletedMail($order));
        }

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Update service order status
     */
    public function updateServiceOrderStatus(Request $request, ServiceOrder $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled,refunded',
            'notes' => 'nullable|string|max:500'
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $request->status,
            'completed_at' => $request->status === 'completed' ? now() : null
        ]);

        // Log status change
        DB::table('order_status_logs')->insert([
            'order_id' => $order->id,
            'order_type' => 'service',
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'notes' => $request->notes,
            'changed_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Service order status updated successfully!');
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|string|max:50',
            'transaction_id' => 'nullable|string|max:100'
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
            'payment_transaction_id' => $request->transaction_id
        ]);

        return redirect()->back()->with('success', 'Payment status updated successfully!');
    }

    /**
     * Update service order payment status
     */
    public function updateServiceOrderPaymentStatus(Request $request, ServiceOrder $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|string|max:50',
            'transaction_id' => 'nullable|string|max:100'
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
            'payment_method' => $request->payment_method,
            'payment_transaction_id' => $request->transaction_id
        ]);

        return redirect()->back()->with('success', 'Payment status updated successfully!');
    }

    /**
     * Place a course order
     */
    public function placeCourseOrder(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|string|max:50'
        ]);

        $course = Course::findOrFail($request->course_id);
        $finalPrice = $course->discount_price ?? $course->price;

        // Determine customer type and ID
        $customerData = $this->determineCustomerType($request);

        $order = Order::create([
            'order_number' => $this->generateOrderNumber(),
            'course_id' => $course->id,
            'user_id' => $customerData['user_id'],
            'student_id' => $customerData['student_id'],
            'freelancer_id' => $customerData['freelancer_id'],
            'client_id' => $customerData['client_id'],
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'course_price' => $course->price,
            'discount_amount' => $course->price - $finalPrice,
            'total_amount' => $finalPrice,
            'currency' => 'USD',
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
            'order_number' => $order->order_number
        ]);
    }

    /**
     * Place a service order
     */
    public function placeServiceOrder(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'special_instructions' => 'nullable|string|max:1000',
            'service_details' => 'nullable|array',
            'payment_method' => 'required|string|max:50'
        ]);

        $service = Service::findOrFail($request->service_id);
        $finalPrice = $service->discount_price ?? $service->price;
        
        // Calculate tax (example: 10%)
        $taxAmount = $finalPrice * 0.10;
        $totalAmount = $finalPrice + $taxAmount;

        $customerData = $this->determineCustomerType($request);

        $order = ServiceOrder::create([
            'order_number' => ServiceOrder::generateOrderNumber(),
            'service_id' => $service->id,
            'user_id' => $customerData['user_id'],
            'student_id' => $customerData['student_id'],
            'freelancer_id' => $customerData['freelancer_id'],
            'client_id' => $customerData['client_id'],
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'service_price' => $service->price,
            'discount_amount' => $service->price - $finalPrice,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'currency' => 'USD',
            'payment_method' => $request->payment_method,
            'service_details' => $request->service_details,
            'special_instructions' => $request->special_instructions,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service order placed successfully!',
            'order_id' => $order->id,
            'order_number' => $order->order_number
        ]);
    }

    /**
     * Order analytics dashboard
     */
    public function analytics()
    {
        // Course Orders Analytics
        $courseOrdersStats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'avg_order_value' => Order::where('payment_status', 'paid')->avg('total_amount'),
            'completion_rate' => Order::count() > 0 ? (Order::where('status', 'completed')->count() / Order::count()) * 100 : 0
        ];

        // Service Orders Analytics
        $serviceOrdersStats = [
            'total_orders' => ServiceOrder::count(),
            'total_revenue' => ServiceOrder::where('payment_status', 'paid')->sum('total_amount'),
            'avg_order_value' => ServiceOrder::where('payment_status', 'paid')->avg('total_amount'),
            'completion_rate' => ServiceOrder::count() > 0 ? (ServiceOrder::where('status', 'completed')->count() / ServiceOrder::count()) * 100 : 0
        ];

        // Monthly revenue data for charts
        $monthlyRevenue = DB::select("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as course_revenue,
                0 as service_revenue
            FROM orders 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY month
            
            UNION ALL
            
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month,
                0 as course_revenue,
                SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as service_revenue
            FROM service_orders 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY month
            
            ORDER BY month
        ");

        // Top selling courses and services
        $topCourses = DB::table('orders')
            ->join('courses', 'orders.course_id', '=', 'courses.id')
            ->select('courses.title', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(orders.total_amount) as revenue'))
            ->where('orders.payment_status', 'paid')
            ->groupBy('courses.id', 'courses.title')
            ->orderBy('order_count', 'desc')
            ->limit(10)
            ->get();

        $topServices = DB::table('service_orders')
            ->join('services', 'service_orders.service_id', '=', 'services.id')
            ->select('services.title', DB::raw('COUNT(*) as order_count'), DB::raw('SUM(service_orders.total_amount) as revenue'))
            ->where('service_orders.payment_status', 'paid')
            ->groupBy('services.id', 'services.title')
            ->orderBy('order_count', 'desc')
            ->limit(10)
            ->get();

        return view('admin.orders.analytics', compact(
            'courseOrdersStats', 'serviceOrdersStats', 'monthlyRevenue', 
            'topCourses', 'topServices'
        ));
    }

    /**
     * Determine customer type based on session or request
     */
    private function determineCustomerType(Request $request)
    {
        $customerData = [
            'user_id' => null,
            'student_id' => null,
            'freelancer_id' => null,
            'client_id' => null
        ];

        // Check if regular user is logged in
        if (auth()->check()) {
            $customerData['user_id'] = auth()->id();
        }

        // Check session-based authentication for different user types
        if (session('student_user')) {
            $customerData['student_id'] = session('student_user')->id;
        }

        if (session('freelancer_user')) {
            $customerData['freelancer_id'] = session('freelancer_user')->id;
        }

        if (session('client_user')) {
            $customerData['client_id'] = session('client_user')->id;
        }

        return $customerData;
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber()
    {
        $prefix = 'ORD';
        $timestamp = now()->format('YmdHis');
        $random = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 4);
        
        return $prefix . '-' . $timestamp . '-' . $random;
    }

    /**
     * Export orders to CSV
     */
    public function exportOrders(Request $request)
    {
        $type = $request->get('type', 'course'); // course or service
        
        if ($type === 'service') {
            $orders = ServiceOrder::with(['service', 'user', 'student', 'freelancer', 'client'])->get();
            $filename = 'service_orders_' . now()->format('Y-m-d') . '.csv';
        } else {
            $orders = Order::with(['course', 'user'])->get();
            $filename = 'course_orders_' . now()->format('Y-m-d') . '.csv';
        }

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        return response()->stream(function() use ($orders, $type) {
            $handle = fopen('php://output', 'w');
            
            if ($type === 'service') {
                fputcsv($handle, ['Order Number', 'Service', 'Customer', 'Email', 'Amount', 'Status', 'Payment Status', 'Date']);
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->order_number,
                        $order->service->title,
                        $order->customer_name,
                        $order->customer_email,
                        $order->formatted_total,
                        ucfirst($order->status),
                        ucfirst($order->payment_status),
                        $order->created_at->format('Y-m-d H:i:s')
                    ]);
                }
            } else {
                fputcsv($handle, ['Order Number', 'Course', 'Customer', 'Email', 'Amount', 'Status', 'Payment Status', 'Date']);
                foreach ($orders as $order) {
                    fputcsv($handle, [
                        $order->order_number,
                        $order->course->title,
                        $order->customer_name,
                        $order->customer_email,
                        '$' . number_format($order->total_amount, 2),
                        ucfirst($order->status),
                        ucfirst($order->payment_status),
                        $order->created_at->format('Y-m-d H:i:s')
                    ]);
                }
            }
            
            fclose($handle);
        }, 200, $headers);
    }
}
