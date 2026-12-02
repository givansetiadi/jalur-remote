<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Support\Options;

class SubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscribers', ['subscribers' => Subscriber::latest()->paginate(50)]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['Email', 'Nama', 'Minat', 'Tanggal daftar']);
            Subscriber::orderBy('id')->each(function (Subscriber $s) use ($out) {
                fputcsv($out, [$s->email, $s->name, Options::label(Options::INTERESTS, $s->interest), $s->created_at->format('Y-m-d H:i')]);
            });
            fclose($out);
        }, 'pelanggan-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('status', 'Pelanggan dihapus.');
    }
}
