<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{

    public function showBookingForm()
    {
        $jadwals = Jadwal::where('status', 'buka')->get();
        return view('booking_form', compact('jadwals'));
    }

    public function processBooking(Request $request)
    {
        $validatedData = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'qty' => 'required|integer|min:1',
            'nama_pemesan' => 'required|string|max:255',
        ]);
        $jadwal = Jadwal::find($validatedData['jadwal_id']);

        if (!$jadwal) {
            return back()->with('error', 'Jadwal tidak ditemukan.');
        }
        $totalHarga = $jadwal->harga * $validatedData['qty'];
        $invoiceNo = 'INV-' . time() . '-' . uniqid();

        try {
            DB::beginTransaction();
            $ticket = Ticket::create([
                'incoice_no' => $invoiceNo,
                'user_id' => auth()->check() ? auth()->id() : 1,
                'jadwal_id' => $validatedData['jadwal_id'],
                'total_harga' => $totalHarga,
                'status' => 'pending',
            ]);

            DB::commit();

            return redirect()->route('booking.success', $ticket->incoice_no)->with('success', 'Segera lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal ');
        }
    }
}