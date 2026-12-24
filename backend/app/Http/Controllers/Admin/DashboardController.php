<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $inquiries = Inquiry::latest()->get();

        return view('admin.dashboard', [
            'inquiries' => $inquiries,
            'stats' => [
                'total' => $inquiries->count(),
                'new_count' => $inquiries->where('status', 'new')->count(),
                'consultations' => $inquiries->where('type', 'consultation')->count(),
                'store_orders' => $inquiries->where('type', 'store_order')->count(),
            ],
        ]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,in_progress,archived'],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return back()->with('status', sprintf('Status ARC-%04d diperbarui menjadi %s.', $inquiry->id, $validated['status']));
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $ref = sprintf('ARC-%04d', $inquiry->id);
        $inquiry->delete();

        return back()->with('status', "Data {$ref} telah dihapus.");
    }
}
