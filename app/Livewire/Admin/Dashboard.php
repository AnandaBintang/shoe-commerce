<?php

namespace App\Livewire\Admin;

use App\Models\ChatbotLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalUsers' => User::where('role', 'customer')->count(),
            'totalQueries' => ChatbotLog::count(),
            'recentOrders' => Order::with('user')->latest()->limit(5)->get(),
            'recentLogs' => ChatbotLog::latest()->limit(5)->get(),
            'revenue' => Order::where('status', 'paid')->sum('total_price'),
        ])->title('Admin Dashboard');
    }
}
