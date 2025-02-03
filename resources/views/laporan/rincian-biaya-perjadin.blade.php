@php use App\Supports\DateHelper;use App\Supports\Helpers; @endphp
<x-layouts.print>
    @section('content')
        <div>
            <h2 style="margin-bottom: 5px; text-align: right"><strong>NO. {{ $model->no_kuitansi }}</strong></h2>
            <h1 style="margin-bottom: 5px; text-align: center">
                <strong>{{ Str::upper('Rincian Biaya Perjalanan Dinas')}}</strong>
            </h1>
            <br/><br/>
            <p style="font-size: 18px; text-align: left" class="text-uppercase">
                <span><strong>LAMPIRAN SPPD :</strong> </span>
                <br/>
                <span>
                    {{ $model->no_surat_tugas . ' TAHUN ' . $model->tgl_surat_tugas->year . ' TANGGAL ' .
                        DateHelper::tanggal($model->tgl_surat_tugas->format('Y-m-d'))
                          }}
                </span>
            </p><br><br>
            @php
                $biayaTransportasi = $model->biaya_transportasi;
                $biayaTiket = $model->biaya_tiket;
                $biayaInap = $model->biaya_penginapan;
                $biayaHarian = $model->biayaHarianPerjadin->{$model->kategori_biaya->value};
                $totalBiaya = $biayaHarian * $model->jumlah_hari;
                $totalAll = $biayaTransportasi + $biayaTiket + $biayaInap + $totalBiaya;
            @endphp
            <table class="table">
                <tbody class="pb-0" style="margin-bottom: 0.1rem; font-size: 17px">
                <tr>
                    <th width="5%" style="text-align: left">1.</th>
                    <td width="68%">Biaya Transportasi - Tempat Tujuan Kegiatan <br>
                        {{ $model->start_dinas->day . ' - ' . DateHelper::tanggal($model->end_dinas->format('Y-m-d'))
                         . ' / ' . $model->kab->name }}
                    </td>
                    <td width="7%">: Rp. </td>
                    <td width="20%" style="text-align: right">{{ Number::format($biayaTransportasi, 0) }}</td>
                </tr>
                <tr class="pb-0">
                    <th width="5%" style="text-align: left">2.</th>
                    <td width="68%">Uang Harian Selama ({{ $model->jumlah_hari . ' hr' . ' x Rp. ' .
                   Number::format( $biayaHarian,0) }})</td>
                    <td width="7%">: Rp. </td>
                    <td width="20%" style="text-align: right">{{ Number::format($totalBiaya, 0) }}</td>
                </tr>
                <tr class="pb-0">
                    <th width="5%" style="text-align: left">3.</th>
                    <td width="68%">Biaya Tiket Pulang Pergi (PP) </td>
                    <td width="7%">: Rp. </td>
                    <td width="20%" style="text-align: right">{{ Number::format($model->biaya_tiket, 0) }}</td>
                </tr>
                <tr class="pb-0">
                    <th width="5%" style="text-align: left">4.</th>
                    <td width="68%">Biaya Penginapan </td>
                    <td width="7%" style="border-bottom: 1pt solid black;">: Rp. </td>
                    <td width="20%" style="text-align: right;border-bottom: 1pt solid black;">
                        {{ Number::format($model->biaya_penginapan, 0) }}
                    </td>
                </tr>
                <tr class="pb-0">
                    <td colspan="2" style="text-align: right"><strong>JUMLAH</strong> </td>
                    <td width="3%"><strong>: Rp.</strong> </td>
                    <td style="text-align: right"><strong>{{ Number::format($totalAll, 0) }}</strong></td>
                </tr>
                </tbody>
            </table><br><br>

            <table class="table">
                <tbody style="margin-bottom: 0.1rem; font-size: 17px">
                <tr>
                    <td width="50%"></td>
                    <td width="50%" style="text-align: right">Makassar, {{ DateHelper::tanggal(today()->format('Y-m-d'))
                    }}</td>
                </tr><br>
                <tr>
                    <td width="50%">Telah Dibayar Sejumlah : <strong>Rp. {{ Number::format($totalAll) }}</strong> ,-</td>
                    <td width="50%">Telah Menerima jumlah uang sebesar <strong>Rp. {{ Number::format($totalAll) }}</strong> ,-</td>
                </tr>
                <tr>
                    <td width="50%"><strong>{{ terbilang($totalAll) . ' Rupiah' }}</strong></td>
                    <td width="50%"><strong>{{ terbilang($totalAll) . ' Rupiah' }}</strong></td>
                </tr>
                <tr>
                    <td width="50%">
                        Pembayaran dengan Transfer melalui Bank BTN dengan Nomor Rekening : {{ $model->pegawai->norek }}
                    </td>
                    <td width="50%">Dengan catatan bahwa untuk tarif satuan biaya seperti tersebut diatas saya tidak
                        akan mengajukan klaim.</td>
                </tr><br><br><br><br>
                <tr class="text-uppercase">
                    <td width="50%" style="text-align: center">
                        <strong>{{ setting('adm.jabatan_bendahara')}}</strong>
                    </td>
                    <td width="50%" style="text-align: center">
                        <strong>YANG BEPERGIAN</strong>
                    </td>
                </tr><br><br><br><br><br>

                <tr class="text-uppercase">
                    <td width="50%" style="text-align: center">
                        <strong>{{ setting('adm.nama_bendahara')}}</strong>
                    </td>
                    <td width="50%" style="text-align: center">
                        <strong>{{ $model->pegawai->nama_pegawai }}</strong>
                    </td>
                </tr>
                <tr>
                    <td width="50%" style="text-align: center">
                        Nip. {{ setting('adm.nip_bendahara')}}
                    </td>
                    <td width="50%" style="text-align: center">
                        Nip. {{ $model->pegawai->nip_pegawai }}
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    @endsection
</x-layouts.print>
