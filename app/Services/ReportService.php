<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\View;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Membangun data laporan dan mengekspornya ke PDF / Excel.
 * Library PDF/Excel bersifat opsional; tersedia fallback tanpa dependensi.
 */
final class ReportService
{
    /** @var array<int,string> */
    public const TYPES = ['siswa', 'guru', 'kelas', 'mapel', 'nilai'];

    /**
     * @param array<string,mixed> $filters
     * @return array<string,mixed>
     */
    public static function build(string $type, array $filters): array
    {
        $filters = array_merge([
            'q'            => '',
            'kelas_id'     => 0,
            'mapel_id'     => 0,
            'semester'     => '',
            'tahun_ajaran' => '',
            'jenis_nilai'  => '',
            'status'       => '',
            'kelompok'     => '',
        ], $filters);

        $report = [
            'type'        => $type,
            'title'       => 'Laporan',
            'subtitle'    => self::subtitle($filters),
            'headings'    => [],
            'rows'        => [],
            'widths'      => [],
            'number_cols' => [],
        ];

        if ($type === 'siswa') {
            $report['title'] = 'Laporan Data Siswa';
            $report['headings'] = [
                'NIS', 'NISN', 'Nama Siswa', 'JK', 'Tempat Lahir', 'Tanggal Lahir',
                'Kelas', 'No. HP', 'Email', 'Alamat', 'Status',
            ];
            $report['widths'] = [11, 14, 24, 6, 18, 14, 14, 15, 26, 32, 10];

            foreach ((new Siswa())->reportData($filters) as $row) {
                $report['rows'][] = [
                    $row['nis'],
                    $row['nisn'],
                    $row['nama'],
                    $row['jenis_kelamin'],
                    $row['tempat_lahir'],
                    tanggal($row['tanggal_lahir']),
                    $row['nama_kelas'] ?: '-',
                    $row['no_hp'],
                    $row['email'],
                    $row['alamat'],
                    ucfirst((string) $row['status']),
                ];
            }
        } elseif ($type === 'guru') {
            $report['title'] = 'Laporan Data Guru';
            $report['headings'] = [
                'NIP', 'Nama Guru', 'JK', 'Tanggal Lahir', 'No. HP', 'Email', 'Alamat', 'Status',
            ];
            $report['widths'] = [22, 28, 6, 14, 15, 28, 34, 10];

            foreach ((new Guru())->reportData($filters) as $row) {
                $report['rows'][] = [
                    $row['nip'],
                    $row['nama'],
                    $row['jenis_kelamin'],
                    tanggal($row['tanggal_lahir']),
                    $row['no_hp'],
                    $row['email'],
                    $row['alamat'],
                    ucfirst((string) $row['status']),
                ];
            }
        } elseif ($type === 'kelas') {
            $report['title'] = 'Laporan Data Kelas';
            $report['headings'] = [
                'Nama Kelas', 'Tingkat', 'Jurusan', 'Wali Kelas', 'NIP Wali', 'Jumlah Siswa', 'Tahun Ajaran',
            ];
            $report['widths'] = [16, 9, 12, 28, 22, 13, 14];
            $report['number_cols'] = ['F'];

            foreach ((new Kelas())->reportData($filters) as $row) {
                $report['rows'][] = [
                    $row['nama_kelas'],
                    $row['tingkat'],
                    $row['jurusan'] ?: '-',
                    $row['wali_kelas'] ?: '-',
                    $row['wali_nip'] ?: '-',
                    (int) $row['jumlah_siswa'],
                    $row['tahun_ajaran'],
                ];
            }
        } elseif ($type === 'mapel') {
            $report['title'] = 'Laporan Data Mata Pelajaran';
            $report['headings'] = ['Kode', 'Nama Mata Pelajaran', 'Kelompok', 'KKM', 'Guru Pengampu'];
            $report['widths'] = [10, 28, 16, 8, 28];
            $report['number_cols'] = ['D'];

            foreach ((new Mapel())->reportData($filters) as $row) {
                $report['rows'][] = [
                    $row['kode'],
                    $row['nama_mapel'],
                    $row['kelompok'],
                    (int) $row['kkm'],
                    $row['guru_pengampu'] ?: '-',
                ];
            }
        } else {
            $type = 'nilai';
            $report['type'] = 'nilai';
            $report['title'] = 'Laporan Data Nilai';
            $report['headings'] = [
                'NIS', 'Nama Siswa', 'Kelas', 'Kode', 'Mata Pelajaran', 'Jenis',
                'Nilai', 'Predikat', 'Semester', 'Tahun Ajaran', 'Keterangan',
            ];
            $report['widths'] = [11, 24, 14, 8, 20, 10, 8, 9, 10, 12, 24];
            $report['number_cols'] = ['G'];

            foreach ((new Nilai())->reportData($filters) as $row) {
                $report['rows'][] = [
                    $row['nis'],
                    $row['nama_siswa'],
                    $row['nama_kelas'] ?: '-',
                    $row['kode_mapel'],
                    $row['nama_mapel'],
                    $row['jenis_nilai'],
                    (float) $row['nilai'],
                    predikat($row['nilai']),
                    $row['semester'],
                    $row['tahun_ajaran'],
                    $row['keterangan'],
                ];
            }
        }

        return $report;
    }

    /** @param array<string,mixed> $filters */
    public static function subtitle(array $filters): string
    {
        $parts = [];

        if (!empty($filters['tahun_ajaran'])) {
            $parts[] = 'Tahun Ajaran ' . $filters['tahun_ajaran'];
        }
        if (!empty($filters['semester'])) {
            $parts[] = 'Semester ' . $filters['semester'];
        }
        if (!empty($filters['kelas_id'])) {
            $kelas = (new Kelas())->find((int) $filters['kelas_id']);
            if ($kelas) {
                $parts[] = 'Kelas ' . $kelas['nama_kelas'];
            }
        }
        if (!empty($filters['mapel_id'])) {
            $mapel = (new Mapel())->find((int) $filters['mapel_id']);
            if ($mapel) {
                $parts[] = 'Mapel ' . $mapel['nama_mapel'];
            }
        }
        if (!empty($filters['jenis_nilai'])) {
            $parts[] = 'Jenis ' . $filters['jenis_nilai'];
        }
        if (!empty($filters['kelompok'])) {
            $parts[] = 'Kelompok ' . $filters['kelompok'];
        }
        if (!empty($filters['status'])) {
            $parts[] = 'Status ' . ucfirst((string) $filters['status']);
        }
        if (!empty($filters['q'])) {
            $parts[] = 'Pencarian "' . $filters['q'] . '"';
        }

        return $parts !== [] ? implode(' • ', $parts) : 'Seluruh data';
    }

    /** @param array<string,mixed> $report */
    public static function excel(array $report, string $baseFilename): void
    {
        $filename = self::safeFilename($baseFilename);

        if (!class_exists(Spreadsheet::class)) {
            self::csv($report, $filename);
            return;
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan');

        $columnCount = max(1, count($report['headings']));
        $lastColumn = Coordinate::stringFromColumnIndex($columnCount);

        // Judul
        $sheet->mergeCells('A1:' . $lastColumn . '1');
        $sheet->setCellValue('A1', config('school_name'));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:' . $lastColumn . '2');
        $sheet->setCellValue('A2', $report['title']);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:' . $lastColumn . '3');
        $sheet->setCellValue('A3', $report['subtitle']);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A4:' . $lastColumn . '4');
        $sheet->setCellValue('A4', 'Dicetak: ' . tanggal(date('Y-m-d'), true));
        $sheet->getStyle('A4')->getFont()->setItalic(true)->setSize(9);
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header tabel
        $headerRow = 6;
        foreach ($report['headings'] as $index => $heading) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($index + 1) . $headerRow, $heading);
        }

        $headerRange = 'A' . $headerRow . ':' . $lastColumn . $headerRow;
        $headerStyle = $sheet->getStyle($headerRange);
        $headerStyle->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $headerStyle->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF0D6EFD');
        $headerStyle->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $headerStyle->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $headerStyle->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getRowDimension($headerRow)->setRowHeight(30);

        // Data
        $rowNumber = $headerRow + 1;
        foreach ($report['rows'] as $row) {
            foreach (array_values($row) as $index => $value) {
                $column = Coordinate::stringFromColumnIndex($index + 1);
                $isNumeric = in_array($column, $report['number_cols'], true) && is_numeric($value);
                $sheet->setCellValue($column . $rowNumber, $isNumeric ? (float) $value : (string) $value);
            }
            $rowNumber++;
        }

        $dataEnd = max($headerRow, $rowNumber - 1);
        $dataRange = 'A' . $headerRow . ':' . $lastColumn . $dataEnd;
        $dataStyle = $sheet->getStyle($dataRange);
        $dataStyle->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $dataStyle->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $dataStyle->getAlignment()->setWrapText(true);

        foreach ($report['number_cols'] as $column) {
            $sheet->getStyle($column . ($headerRow + 1) . ':' . $column . $dataEnd)
                ->getNumberFormat()->setFormatCode('#,##0.00');
        }

        foreach ($report['widths'] as $index => $width) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index + 1))->setWidth($width);
        }

        $sheet->freezePane('A' . ($headerRow + 1));
        if ($dataEnd > $headerRow) {
            $sheet->setAutoFilter('A' . $headerRow . ':' . $lastColumn . $dataEnd);
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');
        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
        exit;
    }

    /** @param array<string,mixed> $report */
    public static function pdf(array $report, string $baseFilename): void
    {
        $hasDompdf = class_exists('Dompdf\\Dompdf');

        $html = View::capture('laporan/pdf', [
            'report'    => $report,
            'printedAt' => tanggal(date('Y-m-d'), true),
            'autoPrint' => !$hasDompdf,
        ], null);

        if (!$hasDompdf) {
            // Fallback tanpa library: tampilan cetak, dialog print otomatis.
            header('Content-Type: text/html; charset=UTF-8');
            echo $html;
            exit;
        }

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream(self::safeFilename($baseFilename) . '.pdf', ['Attachment' => true]);
        exit;
    }

    /** @param array<string,mixed> $report */
    private static function csv(array $report, string $filename): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        header('Cache-Control: max-age=0');

        $handle = fopen('php://output', 'w');
        if ($handle === false) {
            exit;
        }

        fwrite($handle, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        fputcsv($handle, [config('school_name')]);
        fputcsv($handle, [$report['title']]);
        fputcsv($handle, [$report['subtitle']]);
        fputcsv($handle, []);
        fputcsv($handle, $report['headings']);
        foreach ($report['rows'] as $row) {
            fputcsv($handle, array_map(static function ($value): string {
                return $value === null ? '' : (string) $value;
            }, array_values($row)));
        }
        fclose($handle);
        exit;
    }

    private static function safeFilename(string $filename): string
    {
        $filename = preg_replace('/[^A-Za-z0-9\-_]+/', '-', $filename) ?: 'laporan';
        return trim($filename, '-');
    }
}
