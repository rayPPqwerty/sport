<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    public function index()
    {
        $latestProducts = DB::table('products')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
            
        $brands = DB::table('brands')->get();

        return view('index', compact('latestProducts', 'brands'));
    }

    public function catalog(Request $request)
    {
        $categories = DB::table('categories')->get();
        $brands = DB::table('brands')->get();
        $genders = DB::table('genders')->get();

        $query = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('genders', 'products.gender_id', '=', 'genders.id')
            ->select(
                'products.*',
                'categories.name as category_name',
                'brands.name as brand_name',
                'genders.name as gender_name'
            );

        if ($request->has('category')) {
            $query->whereIn('products.category_id', $request->category);
        }
        if ($request->has('brand')) {
            $query->whereIn('products.brand_id', $request->brand);
        }
        if ($request->has('gender')) {
            $query->whereIn('products.gender_id', $request->gender);
        }
        if ($request->filled('min_price')) {
            $query->where('products.price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('products.price', '<=', $request->max_price);
        }

        $products = $query->paginate(12);

        return view('catalog', compact('categories', 'brands', 'genders', 'products'));
    }

    public function showProduct($id)
    {
        $product = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('genders', 'products.gender_id', '=', 'genders.id')
            ->select(
                'products.*',
                'categories.name as category_name',
                'brands.name as brand_name',
                'genders.name as gender_name'
            )
            ->where('products.id', $id)
            ->first();

        if (!$product) {
            abort(404);
        }

        return view('product', compact('product'));
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function geo()
    {
        return view('geo');
    }

    public function profile()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        $user = Auth::user();
        
        $orders = DB::table('orders')
            ->where('user_id', $user->id)
            ->orderBy('order_date', 'desc')
            ->get();
        
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->select('order_items.*', 'products.name', 'products.image_url')
                ->where('order_items.order_id', $order->id)
                ->get();
        }

        return view('profile', compact('user', 'orders'));
    }

    public function cartIndex()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = DB::table('products')->find($id);
            if ($product) {
                $items[] = [
                    'id' => $id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'image_url' => $product->image_url,
                    'stock' => $product->stock_quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('cart', compact('items', 'total'));
    }

    public function cartAdd(Request $request, $id)
    {
        $product = DB::table('products')->find($id);
        
        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден');
        }

        $quantity = $request->input('quantity', 1);
        
        if ($quantity > $product->stock_quantity) {
            return redirect()->back()->with('error', 'Недостаточно товара');
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id] = $cart[$id] + $quantity;
        } else {
            $cart[$id] = $quantity;
        }
        
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Товар добавлен в корзину');
    }

    public function cartUpdate(Request $request)
    {
        $id = $request->input('id');
        $quantity = $request->input('quantity');

        $product = DB::table('products')->find($id);
        
        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден');
        }

        if ($quantity <= 0) {
            return $this->cartRemove($id);
        }

        if ($quantity > $product->stock_quantity) {
            return redirect()->back()->with('error', 'Доступно только ' . $product->stock_quantity . ' шт.');
        }

        $cart = session()->get('cart', []);
        $cart[$id] = $quantity;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Количество обновлено');
    }

    public function cartRemove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Товар удалён');
    }

    public function checkout()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = DB::table('products')->find($id);
            if ($product) {
                $items[] = [
                    'id' => $id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $total = 0;
        $products = [];
        
        foreach ($cart as $id => $quantity) {
            $product = DB::table('products')->find($id);
            if ($product) {
                $products[$id] = $product;
                $total += $product->price * $quantity;
            }
        }

        DB::beginTransaction();
        
        try {
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => Auth::id(),
                'order_date' => now(),
                'total_amount' => $total,
                'status' => 'В обработке',
            ]);

            foreach ($cart as $id => $quantity) {
                $product = $products[$id];
                
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $id,
                    'quantity' => $quantity,
                    'price_at_time' => $product->price
                ]);

                DB::table('products')
                    ->where('id', $id)
                    ->decrement('stock_quantity', $quantity);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('profile')->with('success', 'Заказ оформлен! Номер заказа: ' . $orderId);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ошибка при оформлении заказа');
        }
    }
    public function adminIndex()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        return view('admin.index');
    }

    public function adminProducts()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $products = DB::table('products')->get();
        return view('admin.products', compact('products'));
    }

    public function adminProductCreate()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $categories = DB::table('categories')->get();
        $brands = DB::table('brands')->get();
        $genders = DB::table('genders')->get();
        
        return view('admin.product_form', compact('categories', 'brands', 'genders'));
    }

    public function adminProductStore(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/img'), $name);
            $imagePath = '../public/assets/img/' . $name;
        }

        DB::table('products')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'gender_id' => $request->gender_id,
            'image_url' => $imagePath,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }

    public function adminProductEdit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $product = DB::table('products')->find($id);
        $categories = DB::table('categories')->get();
        $brands = DB::table('brands')->get();
        $genders = DB::table('genders')->get();
        
        return view('admin.product_form', compact('product', 'categories', 'brands', 'genders'));
    }

    public function adminProductUpdate(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'gender_id' => $request->gender_id,
            'updated_at' => now()
        ];

        if ($request->hasFile('image')) {
            $oldProduct = DB::table('products')->find($id);
            if ($oldProduct->image_url) {
                $oldPath = str_replace('../public/', '', $oldProduct->image_url);
                if (file_exists(public_path($oldPath))) {
                    unlink(public_path($oldPath));
                }
            }
            
            $image = $request->file('image');
            $name = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/img'), $name);
            $data['image_url'] = '../public/assets/img/' . $name;
        }

        DB::table('products')->where('id', $id)->update($data);

        return redirect()->route('admin.products')->with('success', 'Товар обновлён');
    }

    public function adminProductDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $product = DB::table('products')->find($id);
        if ($product->image_url) {
            $oldPath = str_replace('../public/', '', $product->image_url);
            if (file_exists(public_path($oldPath))) {
                unlink(public_path($oldPath));
            }
        }
        
        DB::table('products')->where('id', $id)->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удалён');
    }

    public function adminCategories()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $categories = DB::table('categories')->get();
        return view('admin.categories', compact('categories'));
    }

    public function adminCategoryStore(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        DB::table('categories')->insert([
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Категория добавлена');
    }

    public function adminCategoryUpdate(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Категория обновлена');
    }

    public function adminCategoryDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        DB::table('categories')->where('id', $id)->delete();
        return redirect()->route('admin.categories')->with('success', 'Категория удалена');
    }

    public function adminBrands()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $brands = DB::table('brands')->get();
        return view('admin.brands', compact('brands'));
    }

    public function adminBrandCreate()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        return view('admin.brand_form');
    }

    public function adminBrandStore(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $name = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('assets/img'), $name);
            $logoPath = '../public/assets/img/' . $name;
        }

        DB::table('brands')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'logo_url' => $logoPath
        ]);

        return redirect()->route('admin.brands')->with('success', 'Бренд добавлен');
    }

    public function adminBrandEdit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $brand = DB::table('brands')->find($id);
        return view('admin.brand_form', compact('brand'));
    }

    public function adminBrandUpdate(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description
        ];

        if ($request->hasFile('logo')) {
            $oldBrand = DB::table('brands')->find($id);
            if ($oldBrand->logo_url) {
                $oldPath = str_replace('../public/', '', $oldBrand->logo_url);
                if (file_exists(public_path($oldPath))) {
                    unlink(public_path($oldPath));
                }
            }
            
            $logo = $request->file('logo');
            $name = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('assets/img'), $name);
            $data['logo_url'] = '../public/assets/img/' . $name;
        }

        DB::table('brands')->where('id', $id)->update($data);

        return redirect()->route('admin.brands')->with('success', 'Бренд обновлён');
    }

    public function adminBrandDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $brand = DB::table('brands')->find($id);
        if ($brand->logo_url) {
            $oldPath = str_replace('../public/', '', $brand->logo_url);
            if (file_exists(public_path($oldPath))) {
                unlink(public_path($oldPath));
            }
        }
        
        DB::table('brands')->where('id', $id)->delete();
        return redirect()->route('admin.brands')->with('success', 'Бренд удалён');
    }

    public function adminOrders()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.login', 'users.email')
            ->orderBy('order_date', 'desc')
            ->get();
            
        return view('admin.orders', compact('orders'));
    }

    public function adminOrderShow($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $order = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.*', 
                'users.login', 
                'users.email', 
                'users.name', 
                'users.surname',
                'users.patronymic'
            )
            ->where('orders.id', $id)
            ->first();
            
        $items = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('order_items.*', 'products.name', 'products.image_url')
            ->where('order_items.order_id', $id)
            ->get();
            
        return view('admin.order_view', compact('order', 'items'));
    }

    public function adminOrderUpdateStatus(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $status = $request->status;
        
        $allowedStatuses = ['В обработке', 'Готовится', 'Отправлен', 'Доставлен', 'Отменён'];
        
        if (!in_array($status, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Недопустимый статус');
        }
        
        DB::table('orders')->where('id', $id)->update([
            'status' => $status
        ]);
        
        return redirect()->back()->with('success', 'Статус обновлён');
    }

    public function adminUsers()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $users = DB::table('users')->get();
        return view('admin.users', compact('users'));
    }

    public function adminUserEdit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        $user = DB::table('users')->find($id);
        return view('admin.user_form', compact('user'));
    }

    public function adminUserUpdate(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        
        if (Auth::user()->role !== 'admin') {
            return redirect('/');
        }
        
        DB::table('users')->where('id', $id)->update([
            'role' => $request->role
        ]);
        
        return redirect()->route('admin.users')->with('success', 'Пользователь обновлён');
    }


}