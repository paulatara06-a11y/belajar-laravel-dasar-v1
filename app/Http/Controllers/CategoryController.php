<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // GET /categories -> list categories
    public function index()
    {
        $categories = DB::table('table_category')
            ->select('id', 'name', 'description', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('categories.index', compact('categories'));
    }
}