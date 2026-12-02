<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran.
     */
    public function show(Order $order)
    {
        // Pastikan pesanan milik pembeli yang sedang login.
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        return view('payment', compact('order'));
    }

    /**
     * Mengunggah bukti pembayaran.
     */
    public function uploadProof(Request $request, Order $order)
    {
        // Pastikan pesanan milik pembeli yang sedang login.
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        // Pembayaran yang sudah disetujui tidak boleh diunggah ulang.
        if ($order->payment_status === 'approved') {
            return back()->with(
                'error',
                'Pembayaran sudah disetujui. Tiket kamu sudah tersedia.'
            );
        }

        // Validasi bukti pembayaran.
        $validated = $request->validate([
            'payment_proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'payment_proof.required' => 'Silakan pilih bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Simpan file ke storage/app/public/payment-proofs.
        $path = $request->file('payment_proof')
            ->store('payment-proofs', 'public');

        // Jika penyimpanan gagal.
        if (!$path) {
            return back()->with(
                'error',
                'Bukti pembayaran gagal disimpan. Silakan coba kembali.'
            );
        }

        // Hapus bukti pembayaran sebelumnya setelah file baru berhasil disimpan.
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        // Simpan informasi bukti pembayaran ke database.
        $order->update([
            'payment_proof' => $path,
            'payment_status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
        );
    }
}
