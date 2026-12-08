<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class LeadController extends Controller
{
    private function filtered(Request $request)
    {
        return Lead::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$v}%")->orWhere('whatsapp', 'like', "%{$v}%")))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->when($request->from, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.leads.index', [
            'leads' => $this->filtered($request)->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Lead::STATUSES))],
            'category' => ['nullable', Rule::in(Lead::CATEGORIES)],
            'visit_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['booking_fee_paid'] = $request->boolean('booking_fee_paid');
        if ($data['status'] !== 'baru' && ! $lead->contacted_at) {
            $data['contacted_at'] = now();
        }

        $lead->update($data);

        return back()->with('ok', 'Data prospek diperbarui.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('ok', 'Prospek dihapus.');
    }

    public function export(Request $request)
    {
        $headers = ['ID', 'Tanggal Masuk', 'Nama', 'WhatsApp', 'Tujuan Pembelian', 'Tipe Unit', 'Kisaran Anggaran',
            'Rencana Pembelian', 'Status', 'Kategori', 'Dihubungi Pada', 'Jadwal Kunjungan', 'Booking Fee Dibayar',
            'Catatan', 'UTM Source', 'UTM Campaign', 'UTM Content', 'Kode Iklan', 'fbclid', 'gclid'];

        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($headers, $query) {
            $writer = new Writer();
            $writer->openToFile('php://output');
            $writer->addRow(Row::fromValues($headers));

            foreach ($query->lazyById() as $l) {
                $writer->addRow(Row::fromValues([
                    $l->id, $l->created_at->format('Y-m-d H:i'), $l->name, $l->whatsapp, $l->purpose,
                    $l->unit_interest, $l->budget, $l->timeline, $l->status_label, $l->category,
                    $l->contacted_at?->format('Y-m-d H:i'), $l->visit_at?->format('Y-m-d H:i'),
                    $l->booking_fee_paid ? 'Ya' : 'Belum', $l->notes, $l->utm_source, $l->utm_campaign,
                    $l->utm_content, $l->ad_code, $l->fbclid, $l->gclid,
                ]));
            }

            $writer->close();
        }, 'leads-bale-haven-'.now()->format('Ymd-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
