<?php
use App\Http\Controllers\BookingController;




Route::get('/pesan-tiket', [BookingController::class, 'showBookingForm'])->name('booking.form');
Route::post('/pesan-tiket', [BookingController::class, 'processBooking'])->name('booking.process');

Route::get('/pesanan/{invoice_no}/sukses', function ($invoice_no) {
    return view('success_page', ['invoice' => $invoice_no]);
})->name('booking.success');