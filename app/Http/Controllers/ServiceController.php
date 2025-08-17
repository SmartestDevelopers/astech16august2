&lt;?php

namespace App\Http\Controllers;

use App\Service;
use App\ServiceCategory;
use App\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of services
     */
    public function index()
    {
        $services = Service::with('category')
                          ->latest()
                          ->paginate(15);
        
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service
     */
    public function create()
    {
        $categories = ServiceCategory::active()->ordered()->get();
        return view('admin.services.create', compact('categories'));
    }

    /**
     * Store a newly created service
     */
    public function store(Request $request)
    {
        $request-&gt;validate([
            'title' =&gt; 'required|string|max:255',
            'short_description' =&gt; 'required|string|max:500',
            'description' =&gt; 'required|string',
            'category_id' =&gt; 'required|exists:service_categories,id',
            'price' =&gt; 'required|numeric|min:0',
            'discount_price' =&gt; 'nullable|numeric|min:0|lt:price',
            'price_type' =&gt; 'required|in:fixed,hourly,project',
            'delivery_time' =&gt; 'required|string|max:100',
            'revisions_included' =&gt; 'nullable|integer|min:0|max:10',
            'icon' =&gt; 'nullable|string|max:100',
            'image' =&gt; 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'features' =&gt; 'nullable|array',
            'features.*' =&gt; 'string|max:255',
            'requirements' =&gt; 'nullable|array',
            'requirements.*' =&gt; 'string|max:255',
            'is_featured' =&gt; 'boolean',
            'is_active' =&gt; 'boolean',
            'sort_order' =&gt; 'nullable|integer|min:0',
            'meta_title' =&gt; 'nullable|string|max:255',
            'meta_description' =&gt; 'nullable|string|max:500',
            'meta_keywords' =&gt; 'nullable|string|max:255'
        ]);

        $data = $request-&gt;all();
        $data['slug'] = Str::slug($request-&gt;title);

        // Handle image upload
        if ($request-&gt;hasFile('image')) {
            $data['image'] = $request-&gt;file('image')-&gt;store('service-images', 'public');
        }

        // Set sort order if not provided
        if (!$data['sort_order']) {
            $data['sort_order'] = Service::max('sort_order') + 1;
        }

        Service::create($data);

        return redirect()-&gt;route('admin.services.index')
                         -&gt;with('success', 'Service created successfully!');
    }

    /**
     * Display the specified service
     */
    public function show(Service $service)
    {
        $service-&gt;load(['category', 'orders']);
        
        $stats = [
            'total_orders' =&gt; $service-&gt;orders-&gt;count(),
            'completed_orders' =&gt; $service-&gt;orders-&gt;where('status', 'completed')-&gt;count(),
            'pending_orders' =&gt; $service-&gt;orders-&gt;where('status', 'pending')-&gt;count(),
            'total_revenue' =&gt; $service-&gt;orders-&gt;where('payment_status', 'paid')-&gt;sum('total_amount')
        ];
        
        return view('admin.services.show', compact('service', 'stats'));
    }

    /**
     * Show the form for editing the specified service
     */
    public function edit(Service $service)
    {
        $categories = ServiceCategory::active()-&gt;ordered()-&gt;get();
        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Update the specified service
     */
    public function update(Request $request, Service $service)
    {
        $request-&gt;validate([
            'title' =&gt; 'required|string|max:255',
            'short_description' =&gt; 'required|string|max:500',
            'description' =&gt; 'required|string',
            'category_id' =&gt; 'required|exists:service_categories,id',
            'price' =&gt; 'required|numeric|min:0',
            'discount_price' =&gt; 'nullable|numeric|min:0|lt:price',
            'price_type' =&gt; 'required|in:fixed,hourly,project',
            'delivery_time' =&gt; 'required|string|max:100',
            'revisions_included' =&gt; 'nullable|integer|min:0|max:10',
            'icon' =&gt; 'nullable|string|max:100',
            'image' =&gt; 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'features' =&gt; 'nullable|array',
            'features.*' =&gt; 'string|max:255',
            'requirements' =&gt; 'nullable|array',
            'requirements.*' =&gt; 'string|max:255',
            'is_featured' =&gt; 'boolean',
            'is_active' =&gt; 'boolean',
            'sort_order' =&gt; 'nullable|integer|min:0',
            'meta_title' =&gt; 'nullable|string|max:255',
            'meta_description' =&gt; 'nullable|string|max:500',
            'meta_keywords' =&gt; 'nullable|string|max:255'
        ]);

        $data = $request-&gt;except('image');

        // Handle image upload
        if ($request-&gt;hasFile('image')) {
            // Delete old image
            if ($service-&gt;image) {
                Storage::disk('public')-&gt;delete($service-&gt;image);
            }
            $data['image'] = $request-&gt;file('image')-&gt;store('service-images', 'public');
        }

        $service-&gt;update($data);

        return redirect()-&gt;route('admin.services.index')
                         -&gt;with('success', 'Service updated successfully!');
    }

    /**
     * Remove the specified service
     */
    public function destroy(Service $service)
    {
        // Check if service has orders
        if ($service-&gt;orders()-&gt;count() &gt; 0) {
            return redirect()-&gt;route('admin.services.index')
                             -&gt;with('error', 'Cannot delete service with existing orders.');
        }

        // Delete image file
        if ($service-&gt;image) {
            Storage::disk('public')-&gt;delete($service-&gt;image);
        }

        $service-&gt;delete();

        return redirect()-&gt;route('admin.services.index')
                         -&gt;with('success', 'Service deleted successfully!');
    }

    /**
     * Display service orders
     */
    public function orders(Service $service)
    {
        $orders = $service-&gt;orders()
                         -&gt;with(['user', 'student', 'freelancer', 'client'])
                         -&gt;latest()
                         -&gt;paginate(20);
        
        return view('admin.services.orders', compact('service', 'orders'));
    }

    /**
     * Toggle service status
     */
    public function toggleStatus(Service $service)
    {
        $service-&gt;update([
            'is_active' =&gt; !$service-&gt;is_active
        ]);

        $status = $service-&gt;is_active ? 'activated' : 'deactivated';
        
        return redirect()-&gt;back()
                         -&gt;with('success', "Service {$status} successfully!");
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Service $service)
    {
        $service-&gt;update([
            'is_featured' =&gt; !$service-&gt;is_featured
        ]);

        $status = $service-&gt;is_featured ? 'marked as featured' : 'removed from featured';
        
        return redirect()-&gt;back()
                         -&gt;with('success', "Service {$status} successfully!");
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request-&gt;validate([
            'action' =&gt; 'required|in:activate,deactivate,feature,unfeature,delete',
            'services' =&gt; 'required|array',
            'services.*' =&gt; 'exists:services,id'
        ]);

        $services = Service::whereIn('id', $request-&gt;services);
        $count = $services-&gt;count();

        switch ($request-&gt;action) {
            case 'activate':
                $services-&gt;update(['is_active' =&gt; true]);
                $message = "{$count} services activated successfully!";
                break;
                
            case 'deactivate':
                $services-&gt;update(['is_active' =&gt; false]);
                $message = "{$count} services deactivated successfully!";
                break;
                
            case 'feature':
                $services-&gt;update(['is_featured' =&gt; true]);
                $message = "{$count} services marked as featured successfully!";
                break;
                
            case 'unfeature':
                $services-&gt;update(['is_featured' =&gt; false]);
                $message = "{$count} services removed from featured successfully!";
                break;
                
            case 'delete':
                // Check for services with orders
                $servicesWithOrders = $services-&gt;has('orders')-&gt;count();
                if ($servicesWithOrders &gt; 0) {
                    return redirect()-&gt;back()
                                     -&gt;with('error', "Cannot delete {$servicesWithOrders} services that have orders.");
                }
                
                // Delete images
                $services-&gt;each(function($service) {
                    if ($service-&gt;image) {
                        Storage::disk('public')-&gt;delete($service-&gt;image);
                    }
                });
                
                $services-&gt;delete();
                $message = "{$count} services deleted successfully!";
                break;
        }

        return redirect()-&gt;route('admin.services.index')
                         -&gt;with('success', $message);
    }

    /**
     * Reorder services
     */
    public function reorder(Request $request)
    {
        $request-&gt;validate([
            'services' =&gt; 'required|array',
            'services.*' =&gt; 'exists:services,id'
        ]);

        foreach ($request-&gt;services as $index =&gt; $serviceId) {
            Service::where('id', $serviceId)-&gt;update(['sort_order' =&gt; $index + 1]);
        }

        return response()-&gt;json(['success' =&gt; true, 'message' =&gt; 'Services reordered successfully!']);
    }
}
