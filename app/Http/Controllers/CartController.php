<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Course;
use App\Service;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $cartItems->sum('subtotal');
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'item_type' => 'required|in:course,service',
            'item_id' => 'required|integer',
            'quantity' => 'integer|min:1|max:10'
        ]);

        $sessionId = session()->getId();
        $userType = $this->getUserType();
        $userId = $this->getUserId();

        // Get item details
        $item = $this->getItemDetails($request->item_type, $request->item_id);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item not found']);
        }

        // Check if item already in cart
        $existingItem = DB::table('shopping_cart')
            ->where('session_id', $sessionId)
            ->where('item_type', $request->item_type)
            ->where('item_id', $request->item_id)
            ->first();

        if ($existingItem) {
            // Update quantity
            DB::table('shopping_cart')
                ->where('id', $existingItem->id)
                ->update([
                    'quantity' => min($existingItem->quantity + ($request->quantity ?? 1), 10),
                    'updated_at' => now()
                ]);
        } else {
            // Add new item
            DB::table('shopping_cart')->insert([
                'session_id' => $sessionId,
                'user_type' => $userType,
                'user_id' => $userId,
                'item_type' => $request->item_type,
                'item_id' => $request->item_id,
                'quantity' => $request->quantity ?? 1,
                'price' => $item->price,
                'options' => json_encode($request->options ?? []),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $cartCount = $this->getCartCount();
        
        return response()->json([
            'success' => true, 
            'message' => 'Item added to cart successfully!',
            'cart_count' => $cartCount
        ]);
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $sessionId = session()->getId();
        
        DB::table('shopping_cart')
            ->where('id', $request->cart_id)
            ->where('session_id', $sessionId)
            ->update([
                'quantity' => $request->quantity,
                'updated_at' => now()
            ]);

        $cartItems = $this->getCartItems();
        $total = $cartItems->sum('subtotal');

        return response()->json([
            'success' => true,
            'total' => number_format($total, 2)
        ]);
    }

    public function removeItem(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer'
        ]);

        $sessionId = session()->getId();
        
        DB::table('shopping_cart')
            ->where('id', $request->cart_id)
            ->where('session_id', $sessionId)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Item removed from cart']);
    }

    public function clearCart()
    {
        $sessionId = session()->getId();
        
        DB::table('shopping_cart')
            ->where('session_id', $sessionId)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Cart cleared successfully']);
    }

    public function getCartCount()
    {
        $sessionId = session()->getId();
        
        return DB::table('shopping_cart')
            ->where('session_id', $sessionId)
            ->sum('quantity');
    }

    public function checkout()
    {
        $cartItems = $this->getCartItems();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum('subtotal');
        
        return view('cart.checkout', compact('cartItems', 'total'));
    }

    private function getCartItems()
    {
        $sessionId = session()->getId();
        
        return DB::table('shopping_cart')
            ->where('session_id', $sessionId)
            ->get()
            ->map(function ($item) {
                $details = $this->getItemDetails($item->item_type, $item->item_id);
                $item->item_details = $details;
                $item->subtotal = $item->price * $item->quantity;
                return $item;
            });
    }

    private function getItemDetails($type, $id)
    {
        if ($type === 'course') {
            return Course::find($id);
        } elseif ($type === 'service') {
            return Service::find($id);
        }
        
        return null;
    }

    private function getUserType()
    {
        if (session('student_user')) return 'student';
        if (session('mentor_user')) return 'mentor';
        if (session('freelancer_user')) return 'freelancer';
        if (session('client_user')) return 'client';
        
        return null;
    }

    private function getUserId()
    {
        if (session('student_user')) return session('student_user')['id'];
        if (session('mentor_user')) return session('mentor_user')['id'];
        if (session('freelancer_user')) return session('freelancer_user')['id'];
        if (session('client_user')) return session('client_user')['id'];
        
        return null;
    }
}
