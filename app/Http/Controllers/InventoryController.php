<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $activeOrderItems = Order::with('items')
            ->whereIn('payment_status', ['pending', 'paid'])
            ->whereIn('status', ['pending', 'processing', 'ready_to_ship', 'shipping'])
            ->get()
            ->flatMap(function (Order $order) {
                return $order->items->map(function ($item) use ($order) {
                    return [
                        'product_id' => $item->product_id,
                        'order_number' => $order->order_number ?: 'INV-'.$order->id,
                        'outbound_list' => $order->oms_reference ?: 'SO-'.$order->order_number ?: 'SO-'.$order->id,
                        'store_name' => 'POS Store',
                        'quantity' => $item->quantity,
                        'reserve_time' => $order->created_at->format('d-m-Y H:i'),
                    ];
                });
            })
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'total' => $items->sum('quantity'),
                    'orders' => $items->map(function ($item) {
                        return [
                            'order_number' => $item['order_number'],
                            'outbound_list' => $item['outbound_list'],
                            'store_name' => $item['store_name'],
                            'quantity' => $item['quantity'],
                            'reserve_time' => $item['reserve_time'],
                        ];
                    })->values(),
                ];
            });

        return view('inventory', compact('products', 'activeOrderItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'sku', 'price', 'stock', 'original_price']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();

            try {
                $source = method_exists($file, 'getPathname') ? $file->getPathname() : $file->getRealPath();

                if (class_exists('\\Intervention\\Image\\ImageManagerStatic')) {
                    $img = \Intervention\Image\ImageManagerStatic::make($source)->orientate();
                    $img->resize(800, 800, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });

                    Storage::disk('public')->put($path, (string) $img->encode());
                    $data['image'] = $path;
                } else {
                    // Intervention not installed, fallback to moving uploaded file
                    $filename = uniqid().'.'.$file->getClientOriginalExtension();
                    $destination = storage_path('app/public/products');
                    if (! is_dir($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    $file->move($destination, $filename);
                    $data['image'] = 'products/'.$filename;
                }
            } catch (\Intervention\Image\Exception\NotReadableException $e) {
                // fallback: move uploaded file to storage/public/products to avoid Filesystem putFileAs fopen issues
                $filename = uniqid().'.'.$file->getClientOriginalExtension();
                $destination = storage_path('app/public/products');
                if (! is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $data['image'] = 'products/'.$filename;
            } catch (\Exception $e) {
                $filename = uniqid().'.'.$file->getClientOriginalExtension();
                $destination = storage_path('app/public/products');
                if (! is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $data['image'] = 'products/'.$filename;
            }
        }

        Product::create($data);

        return redirect()->route('inventory.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $inventory)
    {
        return view('inventory_edit', compact('inventory'));
    }

    public function update(Request $request, Product $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,'.$inventory->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'original_price' => 'nullable|numeric|min:0',
        ]);

        $data = $request->only(['name', 'sku', 'price', 'stock', 'original_price']);

        if ($request->hasFile('image')) {
            // delete old image
            if ($inventory->image) {
                Storage::disk('public')->delete($inventory->image);
            }

            $file = $request->file('image');
            $path = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();

            try {
                // prefer getPathname(), fallback to getRealPath()
                $source = method_exists($file, 'getPathname') ? $file->getPathname() : $file->getRealPath();

                if (class_exists('\\Intervention\\Image\\ImageManagerStatic')) {
                    $img = \Intervention\Image\ImageManagerStatic::make($source)->orientate();
                    $img->resize(800, 800, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });

                    Storage::disk('public')->put($path, (string) $img->encode());
                    $data['image'] = $path;
                } else {
                    // Intervention not installed, fallback to moving uploaded file
                    $filename = uniqid().'.'.$file->getClientOriginalExtension();
                    $destination = storage_path('app/public/products');
                    if (! is_dir($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    $file->move($destination, $filename);
                    $data['image'] = 'products/'.$filename;
                }
            } catch (\Intervention\Image\Exception\NotReadableException $e) {
                // fallback: move uploaded file to storage/public/products to avoid Filesystem putFileAs fopen issues
                $filename = uniqid().'.'.$file->getClientOriginalExtension();
                $destination = storage_path('app/public/products');
                if (! is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $data['image'] = 'products/'.$filename;
            } catch (\Exception $e) {
                $filename = uniqid().'.'.$file->getClientOriginalExtension();
                $destination = storage_path('app/public/products');
                if (! is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $data['image'] = 'products/'.$filename;
            }
        }

        $inventory->update($data);

        return redirect()->route('inventory.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $inventory)
    {
        if ($inventory->image) {
            Storage::disk('public')->delete($inventory->image);
        }

        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', 'Produk berhasil dihapus.');
    }
}
