@php use App\Supports\DateHelper;use App\Supports\Helpers; @endphp
<x-layouts.print>
    @section('content')
        <div class="page">
            <h1 style="text-align: center;padding: 0;margin: 0">
                <strong>{{ Str::upper('SURAT PERNYATAAN TANGGUNG JAWAB BELANJA')}}</strong>
            </h1>
            <h2 style="text-align: center; padding: 0"><strong>NOMOR : {{ $model->nomor_sptjb }}</strong></h2>
            <br/>

            @php
                $jumlah = $model->detail->jumlah;
                $ppn = $model->detail->ppn;
                $pph = $model->detail->pph;
                $total = $model->detail->total;
                $totalAll = $jumlah + $ppn + $pph;
            @endphp
            <table class="border-less" style="position: relative; padding-left: 0!important;">
                <tr style="font-size: 11pt">
                    <td style="width: 5%; border: none; padding: 3px!important;">1.</td>
                    <td style="width: 5%; border: none; padding: 3px!important;"></td>
                    <td style="width: 20%; border: none; padding: 3px!important;">Kode Satuan Kerja</td>
                    <td style="width: 5%; border: none; padding: 3px!important;">:</td>
                    <td style="width: 65%; border: none; padding: 3px!important;">
                        {{ $model->kode_satker }}
                    </td>
                </tr>
                <tr style="font-size: 11pt">
                    <td style="width: 5%; border: none; padding: 3px!important;">2.</td>
                    <td style="width: 5%; border: none; padding: 3px!important;"></td>
                    <td style="width: 20%; border: none; padding: 3px!important;">Nama Satuan Kerja</td>
                    <td style="width: 5%; border: none; padding: 3px!important;">:</td>
                    <td style="width: 65%; border: none; padding: 3px!important;">
                        {{ $model->nama_satker }}
                    </td>
                </tr>
                <tr style="font-size: 11pt">
                    <td style="width: 5%; border: none; padding: 3px!important;">3.</td>
                    <td style="width: 5%; border: none; padding: 3px!important;"></td>
                    <td style="width: 20%; border: none; padding: 3px!important;">Tanggal dan No. DIPA</td>
                    <td style="width: 5%; border: none; padding: 3px!important;">:</td>
                    <td style="width: 65%; border: none; padding: 3px!important;">
                        {{ $model->tanggal_dipa->format('d M Y') }}, {{ $model->nomor_dipa }}
                    </td>
                </tr>
                <tr style="font-size: 11pt">
                    <td style="width: 5%; border: none; padding: 3px!important;">4.</td>
                    <td style="width: 5%; border: none; padding: 3px!important;"></td>
                    <td style="width: 20%; border: none; padding: 3px!important;">Klasifikasi Anggaran</td>
                    <td style="width: 5%; border: none; padding: 3px!important;">:</td>
                    <td style="width: 65%; border: none; padding: 3px!important;">
                        {{ $model->akunBelanjaPerjadin->kode_akun }}
                    </td>
                </tr>
            </table>
            <br>
            <p style="font-size: 11pt; text-align: justify">
                Yang bertanda tangan dibawah ini atas nama Kuasa Pengguna Anggaran Satuan Kerja Balai Pendidikan dan
                Pelatihan Ilmu Pelayaran Barombong, menyatakan bahwa saya bertanggungjawab secara formal dan material
                dan kebenaran perhitungan pemungutan pajak atas segala pembayaran tagihan yang telah kami perintahkan
                dalam SPM ini dengan perincian sebagai berikut :
            </p><br/>

            <table class="table" style="font-size: 11pt">
                <thead style="border: 1px solid #000000">
                <tr style="border: 1px solid #000000">
                    <th style="border: 1px solid #000000">No.</th>
                    <th style="border: 1px solid #000000">Akun</th>
                    <th style="border: 1px solid #000000">Penerima</th>
                    <th style="border: 1px solid #000000">Uraian</th>
                    <th style="border: 1px solid #000000">Jumlah</th>
                    <th style="border: 1px solid #000000">PPN</th>
                    <th style="border: 1px solid #000000">PPh</th>
                </tr>
                </thead>
                <tbody>
                <tr style="border: 1px solid #000000">
                    <td style="border: 1px solid #000000">{{ $model->detail?->id }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->kode_akun }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->penerima }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->uraian }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->jumlah }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->ppn }}</td>
                    <td style="border: 1px solid #000000">{{ $model->detail?->pph }}</td>
                </tr>
                </tbody>
            </table>
            <br/>

            <p style="font-size: 11pt; text-align: justify">
                Bukti - bukti pengeluaran anggaran dan asli setoran pajak (SSP/BPN) tersebut di atas disimpan oleh
                Pengguna Anggaran/Kuasa Pengguna Anggaran untuk kelengkapan administrasi dan pemeriksaan aparat
                pengawasan fungsional.
            </p><br/>
            <p style="font-size: 11pt">
                Demikian Surat Pernyataan ini dibuat dengan sebenarnya.
            </p><br/>
        </div>
    @endsection
</x-layouts.print>
