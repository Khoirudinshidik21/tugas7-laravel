<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(){
        $transaction = Transaction::with('user','book')->get();

        if($transaction -> isEmpty()){
            return response()->json([
                'success' => true,
                'message' => "resource data not found"
            ],200);
        }

        return response()->json([
            'success' => true,
            'message' => "Get all resource",
            'data' => $transaction
        ]);
    }

    public function store(Request $request){
        // validator dan cek validator
        $validator = Validator::make($request-> all(),[
            'book_id'=>'required|exists:books,id',
            'quantity'=>'required|integer|min:1',
        ]);

        if($validator->fails()){
            return response()->json([
                'success'=>false,
                'message'=>'validator error',
                'data'=> $validator->errors()
            ],422);
        }
        // generate order number ->unique
        $uniqueCode = "ORD-" . strtoupper(uniqid());

        // ambil user yang sedang login dan cek login
        $user =auth('api')->user();

        if (!$user){
            return response()->json([
                'sussess' => false,
                'message' => 'Unauthorized',

            ], 401);
        }
        // cari data buku dari request
        $book = Book::find($request->book_id);
        // stok buku
        if ($book ->stock < $request ->quantity){
            return response()->json([
                'success' => false,
                'message' =>'stok barang tidak cukup'
            ], 400);
        }
        // hitung total harga =price*quantty
        $totalAmount = $book->price * $request->quantity;
        
        // kurangi stok buku (update)
        $book->stock -= $request->quantity;
        $book->save();
        // simpan data transaksi
        $transaction =Transaction::create([
            'order_number' =>  $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $request ->book_id,
            'total_amount'=> $totalAmount
        ]);

        return response()->json([
           'success'=>true,
           'message'=>'transaction successfully',
           'data'=> $transaction 
        ],201);
    }
}
