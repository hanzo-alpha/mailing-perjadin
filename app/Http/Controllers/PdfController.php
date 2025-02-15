<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    public function cetakRincianPerjadin(Request $request): Response
    {
        $data = $request->has('d') ? $request->get('d') : [];
        $model = $request->get('m')::find($request->get('id'));
        $pdf = PDF::loadView('laporan.rincian-biaya-perjadin', compact('model', 'data'));
        $pdf->setOption([
            'dpi' => 120,
            'defaultFont' => 'sans-serif',
            'defaultPaperSize' => 'a4',
        ]);

        return $pdf->stream('rincian-biaya-perjadin.pdf');
    }

    public function cetakSptjb(Request $request): Response
    {
        $data = $request->has('d') ? $request->get('d') : [];
        $model = $request->get('m')::find($request->get('id'));
        $pdf = PDF::loadView('laporan.sptjb', compact('model', 'data'));
        $pdf->setOption([
            'dpi' => 120,
            'defaultFont' => 'sans-serif',
            'defaultPaperSize' => 'a4',
        ]);

        return $pdf->stream('SPTJB.pdf');
    }

}
