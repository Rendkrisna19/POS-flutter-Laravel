<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Mengembalikan daftar semua menu dalam format JSON.
     */
    public function index()
    {
        // Ambil semua menu, beserta relasi 'category'
        $menus = Menu::with('category')->get();

        // Ubah data agar sesuai dengan kebutuhan Flutter
        $formattedMenus = $menus->map(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'category' => $menu->category->name,
                'image_url' => $menu->image_url,
            ];
        });

        return response()->json($formattedMenus);
    }
}