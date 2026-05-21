<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Exception;

class SalesController extends Controller
{
    public function purchase(Request $request)
    {
        try {
            DB::beginTransaction();
            $product = Product::findOrFail($request->product_id);
            if ($product->stock <= 0) {
                DB::rollBack();
                return response()->json([
                    'message' => '在庫がありません'
                ], 400, [], JSON_UNESCAPED_UNICODE);
            }
            Sale::create([
                'product_id' => $product->id
            ]);
            $product->decrement('stock');
            DB::commit();
            return response()->json([
                'message' => '購入成功'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 500, [], JSON_UNESCAPED_UNICODE);
        }
    }
}
