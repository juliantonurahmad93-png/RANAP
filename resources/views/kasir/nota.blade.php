<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembayaran - {{ $pembayaran->no_nota }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      @media print {
        .no-print { display: none !important; }
        body { background: white !important; font-size: 12pt; }
        .receipt-card { box-shadow: none !important; border: none !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
      }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 font-sans text-slate-800 flex flex-col items-center justify-start">

  {{-- Print Header Action Buttons --}}
  <div class="w-full max-w-lg mb-4 flex items-center justify-between no-print">
    <a href="{{ route('kasir.index') }}" class="px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors flex items-center gap-1 shadow-sm">
      <span class="material-symbols-outlined text-base">arrow_back</span> Kembali ke Kasir
    </a>
    <button onclick="window.print()" class="px-4 py-2 bg-teal-700 text-white rounded-lg text-xs font-bold hover:bg-teal-800 transition-colors flex items-center gap-1.5 shadow-md">
      <span class="material-symbols-outlined text-base">print</span> Cetak Struk / Nota
    </button>
  </div>

  {{-- Receipt Card --}}
  <div class="receipt-card w-full max-w-lg bg-white rounded-2xl shadow-xl p-8 border border-slate-200">
    
    {{-- Header Kop --}}
    <div class="text-center border-b-2 border-dashed border-slate-300 pb-4 mb-4">
      <div class="flex justify-center items-center gap-2 mb-1">
        <span class="material-symbols-outlined text-teal-700 text-2xl font-bold">local_hospital</span>
        <h1 class="text-lg font-black text-slate-900 tracking-tight">PUSKESMAS RAWAJITU TIMUR</h1>
      </div>
      <p class="text-xs text-slate-500 font-semibold">PUSDIG (Puskesmas Digital Rawajitu Timur)</p>
      <p class="text-[11px] text-slate-400 mt-0.5">Jl. Poros Rawajitu Timur No. 18, Tulang Bawang, Lampung</p>
    </div>

    {{-- Info Nota --}}
    <div class="text-xs space-y-1 mb-4 pb-3 border-b border-slate-200">
      <div class="flex justify-between font-mono">
        <span class="text-slate-500">No. Nota:</span>
        <span class="font-bold text-slate-900">{{ $pembayaran->no_nota }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Tgl. Transaksi:</span>
        <span class="font-semibold text-slate-800">{{ $pembayaran->created_at->translatedFormat('d F Y') }}</span>
      </div>
      @if($pembayaran->pendaftaran && $pembayaran->pendaftaran->waktu_berobat)
      <div class="flex justify-between">
        <span class="text-slate-500">Waktu Masuk:</span>
        <span class="font-bold text-teal-700">{{ $pembayaran->pendaftaran->waktu_berobat->format('d/m/Y H:i') }} WIB</span>
      </div>
      @endif
      @if($pembayaran->waktu_keluar)
      <div class="flex justify-between">
        <span class="text-slate-500">Waktu Keluar:</span>
        <span class="font-bold text-teal-700">{{ $pembayaran->waktu_keluar->format('d/m/Y H:i') }} WIB</span>
      </div>
      @endif
      <div class="flex justify-between">
        <span class="text-slate-500">Kasir:</span>
        <span class="font-semibold text-slate-800">{{ $pembayaran->kasir_name ?? 'Admin Kasir' }}</span>
      </div>
    </div>

    {{-- Info Pasien --}}
    <div class="bg-slate-50 rounded-xl p-3 text-xs space-y-1 mb-4 border border-slate-200">
      <div class="flex justify-between">
        <span class="text-slate-500">Nama Pasien:</span>
        <span class="font-bold text-slate-900">{{ $pembayaran->nama_pasien }}</span>
      </div>
      <div class="flex justify-between font-mono">
        <span class="text-slate-500">No. RM:</span>
        <span class="font-bold text-teal-800">{{ $pembayaran->no_rm }}</span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Metode Bayar:</span>
        <span class="font-bold px-2 py-0.5 rounded text-[10px] bg-teal-100 text-teal-800">{{ $pembayaran->metode_pembayaran }}</span>
      </div>
    </div>

    {{-- Detail Items --}}
    <div class="mb-4">
      <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Rincian Layanan & Obat</div>
      <table class="w-full text-xs text-left">
        <thead>
          <tr class="border-b border-slate-300 text-slate-500 text-[11px]">
            <th class="py-1">Deskripsi Item</th>
            <th class="py-1 text-center">Qty</th>
            <th class="py-1 text-right">Harga</th>
            <th class="py-1 text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($pembayaran->details as $item)
          <tr>
            <td class="py-2 pr-2 font-medium text-slate-800">{{ $item->nama_item }}</td>
            <td class="py-2 px-1 text-center text-slate-600">{{ $item->jumlah }}</td>
            <td class="py-2 px-1 text-right text-slate-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td class="py-2 pl-1 text-right font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Total Billing --}}
    <div class="border-t-2 border-dashed border-slate-300 pt-3 text-xs space-y-1.5">
      <div class="flex justify-between text-slate-600">
        <span>Subtotal:</span>
        <span class="font-semibold text-slate-800">Rp {{ number_format($pembayaran->subtotal, 0, ',', '.') }}</span>
      </div>
      @if($pembayaran->diskon > 0)
      <div class="flex justify-between text-slate-600">
        <span>Diskon / Potongan:</span>
        <span class="font-semibold text-red-600">- Rp {{ number_format($pembayaran->diskon, 0, ',', '.') }}</span>
      </div>
      @endif
      <div class="flex justify-between text-base font-black text-slate-900 pt-2 border-t border-slate-200">
        <span>TOTAL BAYAR:</span>
        <span class="text-teal-700">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</span>
      </div>
      @if($pembayaran->metode_pembayaran !== 'BPJS / Gratis')
      <div class="flex justify-between text-slate-600 pt-1">
        <span>Uang Dibayar:</span>
        <span class="font-semibold text-slate-800">Rp {{ number_format($pembayaran->jumlah_dibayar, 0, ',', '.') }}</span>
      </div>
      <div class="flex justify-between text-slate-600">
        <span>Kembalian:</span>
        <span class="font-bold text-emerald-700">Rp {{ number_format($pembayaran->kembalian, 0, ',', '.') }}</span>
      </div>
      @endif
    </div>

    {{-- Footer Struk --}}
    <div class="mt-8 text-center border-t border-slate-200 pt-4 text-xs text-slate-500 space-y-1">
      <p class="font-bold text-slate-700">Terima kasih semoga lekas sembuh!</p>
      <p class="text-[11px] text-slate-400">Bukti pembayaran sah ini diterbitkan secara elektronik oleh PUSDIG.</p>
    </div>

  </div>

</body>
</html>
