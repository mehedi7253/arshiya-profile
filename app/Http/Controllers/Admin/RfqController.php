<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RfqRequest;
use Illuminate\Http\Request;

class RfqController extends Controller
{
    public function index() {
        $rfqs = RfqRequest::latest()->paginate(15);
        return view('admin.rfq.index', compact('rfqs'));
    }
    public function updateStatus(Request $request, RfqRequest $rfq) {
        $request->validate(['status' => 'required|in:pending,quoted,delivered']);
        $rfq->update(['status' => $request->status]);
        return back()->with('success', 'RFQ status updated successfully!');
    }
    public function destroy(RfqRequest $rfq) {
        $rfq->delete();
        return back()->with('success', 'RFQ deleted successfully.');
    }
}
