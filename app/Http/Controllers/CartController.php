<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Midtrans\Snap;
use Midtrans\Config;

class CartController extends Controller
{
    // Menampilkan isi keranjang & menghitung subtotal
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    // Menambah produk ke keranjang
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart')->with('status', 'Produk berhasil ditambah ke keranjang!');
    }

    // Mengubah jumlah produk (Update)
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            session()->flash('status', 'Keranjang diperbarui!');
            return response()->json(['success' => true]);
        }
    }

    // Menghapus produk dari keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('status', 'Produk dihapus dari keranjang!');
            return response()->json(['success' => true]);
        }
    }

    public function checkout()
    {
        // 1. Validasi Login
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk checkout.');
        }

        // 2. Validasi Keranjang
        $cart = session()->get('cart');
        if (!$cart || count($cart) <= 0) {
            return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
        }

        // 3. Hitung Total & Siapkan Data Order
        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 4. Buat Order di Database Transaction
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $order = \App\Models\Order::create([
                'user_id' => auth()->id(),
                'number' => 'ORD-' . strtoupper(uniqid()),
                'total_price' => $total,
                'payment_status' => '1', // Pending
            ]);

            foreach ($cart as $id => $details) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'unit_price' => $details['price'],
                ]);
            }

            // 5. Konfigurasi Midtrans
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = config('services.midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = config('services.midtrans.is_3ds');

            // 6. Buat Parameter untuk Snap
            $params = [
                'transaction_details' => [
                    'order_id' => $order->number,
                    'gross_amount' => (int) $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                ],
            ];

            // 7. Ambil Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Simpan Snap Token ke Order
            $order->update(['snap_token' => $snapToken]);

            \Illuminate\Support\Facades\DB::commit();

            // 8. Hapus Keranjang & Redirect ke Halaman Pembayaran
            session()->forget('cart');
            
            return view('orders.show', compact('order', 'snapToken'));

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }


}