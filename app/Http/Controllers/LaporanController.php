<?php

namespace App\Http\Controllers;

use App\Enums\StatusPengaduan;
use App\Models\KategoriKerusakan;
use App\Models\Lokasi;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    public function __construct(private readonly LaporanService $service)
    {
    }

    /** @return array<string, mixed> */
    private function filter(Request $request): array
    {
        return $request->only(['dari', 'sampai', 'status', 'id_kategori', 'id_lokasi']);
    }

    public function index(Request $request): \Illuminate\View\View
    {
        $filter = $this->filter($request);

        return view('laporan.index', [
            'ringkasan' => $this->service->ringkasan($filter),
            'preview' => $this->service->filter($filter)
                ->latest('tanggal_dibuat')
                ->limit(20)
                ->get(),
            'filter' => $filter,
            'statusPeta' => StatusPengaduan::peta(),
            'kategori' => KategoriKerusakan::orderBy('nama_kategori')->get(),
            'lokasi' => Lokasi::orderBy('nama_gedung')->orderBy('nama_ruangan')->get(),
        ]);
    }

    public function pdf(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $filter = $this->filter($request);
        $pengaduan = $this->service->filter($filter)
            ->latest('tanggal_dibuat')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', [
            'pengaduan' => $pengaduan,
            'ringkasan' => $this->service->ringkasan($filter),
            'filter' => $filter,
        ]);

        return $pdf->download('laporan-pengaduan-'.now()->format('Ymd').'.pdf');
    }

    public function excel(Request $request): BinaryFileResponse
    {
        $filter = $this->filter($request);
        $pengaduan = $this->service->filter($filter)
            ->latest('tanggal_dibuat')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([
            'No', 'No. Tiket', 'Judul', 'Pelapor', 'Lokasi', 'Kategori',
            'Status', 'Tanggal Dibuat', 'Catatan Admin',
        ], null, 'A1');

        $baris = 2;
        foreach ($pengaduan as $item) {
            $sheet->setCellValue("A{$baris}", $baris - 1);

            $kolomTeks = [
                'B' => $item->nomor_tiket,
                'C' => $item->judul,
                'D' => $item->pelapor?->nama ?? '',
                'E' => $item->lokasi?->label() ?? '',
                'F' => $item->kategori?->nama_kategori ?? '',
                'G' => $item->status->label(),
                'H' => $item->tanggal_dibuat?->format('d/m/Y H:i') ?? '',
                'I' => $item->catatan_admin ?? '',
            ];

            foreach ($kolomTeks as $kolom => $nilai) {
                $sheet->getCell("{$kolom}{$baris}")
                    ->setValueExplicit((string) $nilai, DataType::TYPE_STRING);
            }

            $baris++;
        }

        foreach (range('A', 'I') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);

        $writer = new Xlsx($spreadsheet);
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'laporan-pengaduan-'.uniqid().'.xlsx';
        $writer->save($path);

        return response()->download(
            $path,
            'laporan-pengaduan-'.now()->format('Ymd').'.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }
}
