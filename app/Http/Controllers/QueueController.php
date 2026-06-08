<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Doctor;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index()
    {
        $queues = Queue::with('doctor')->latest()->get();

        return view('queues.index', compact('queues'));
    }

    public function create()
    {
        $doctors = Doctor::all();

        return view('queues.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $today = now()->format('Ymd');

        $lastQueue = Queue::whereDate('queue_date', now())
            ->count();

        $queueNumber = 'A-' . str_pad($lastQueue + 1, 3, '0', STR_PAD_LEFT);

        Queue::create([
            'queue_number' => $queueNumber,
            'patient_name' => $request->patient_name,
            'doctor_id' => $request->doctor_id,
            'queue_date' => now(),
            'status' => 'Menunggu',
        ]);

        return redirect('/queues')
            ->with('success', 'Antrian berhasil dibuat');
    }

    public function destroy(Queue $queue)
    {
        $queue->delete();

        return redirect('/queues')
            ->with('success', 'Antrian berhasil dihapus');
    }

    public function call($id)
{
    Queue::findOrFail($id)->update([
        'status' => 'Dipanggil'
    ]);

    return back();
}

public function finish($id)
{
    Queue::findOrFail($id)->update([
        'status' => 'Selesai'
    ]);

    return back();
}
}