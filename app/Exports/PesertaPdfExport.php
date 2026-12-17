<?php

namespace App\Exports;

use Illuminate\Support\Facades\Log;
use App\Helper\MyPdf;

class PesertaPdfExport
{
    protected $filteredData;
    protected $prodiName;

    public function __construct($filteredData, $prodiName)
    {
        $this->filteredData = $filteredData ?? [];
        $this->prodiName = $prodiName;
    }

    public function generate()
    {
        try {
            Log::info('PesertaPdfExport - Starting PDF generation', [
                'data_count' => count($this->filteredData),
                'prodi_name' => $this->prodiName
            ]);



            // Prepare data for PDF with better null handling
            $students = collect($this->filteredData)->map(function ($item, $index) {
                try {
                    $nim = 'Belum ada';
                    if (isset($item['nim']) && !empty($item['nim'])) {
                        $nim = $item['nim'];
                    } elseif (isset($item['get_form']['nim']) && !empty($item['get_form']['nim'])) {
                        $nim = $item['get_form']['nim'];
                    } elseif (isset($item['scholarship_applications'][0]['nim']) && !empty($item['scholarship_applications'][0]['nim'])) {
                        $nim = $item['scholarship_applications'][0]['nim'];
                    }

                    $prodi = 'Tidak diketahui';
                    if (isset($item['get_form']['prodi']['nama_prodi'])) {
                        $prodi = $item['get_form']['prodi']['nama_prodi'];
                    } elseif (isset($item['scholarship_applications'][0]['kip_prodi'])) {
                        $prodi = $item['scholarship_applications'][0]['kip_prodi'];
                    }

                    return [
                        'nama' => $item['name'] ?? 'Tidak diketahui',
                        'nim' => $nim,
                        'prodi' => $prodi,
                        'status' => $this->getStudentStatus($item),
                        'email' => $item['email'] ?? '',
                    ];
                } catch (\Exception $e) {
                    Log::error('Error processing student item', [
                        'index' => $index,
                        'error' => $e->getMessage()
                    ]);
                    
                    return [
                        'nama' => 'Error - ' . ($item['name'] ?? 'Unknown'),
                        'nim' => 'Error',
                        'prodi' => 'Error',
                        'status' => 'Error',
                        'email' => '',
                    ];
                }
            });

            // Group by status for summary
            $statusSummary = $students->groupBy('status')->map(function ($group) {
                return $group->count();
            });

            $data = [
                'students' => $students,
                'prodiName' => $this->prodiName,
                'totalStudents' => $students->count(),
                'statusSummary' => $statusSummary,
                'generatedAt' => now()->format('d F Y H:i:s'),
            ];

            Log::info('PesertaPdfExport - Data prepared', [
                'students_count' => $students->count(),
                'status_summary' => $statusSummary->toArray()
            ]);

            // Generate PDF using MyPdf helper
            try {
                $pdf = $this->generatePdfWithMyPdf($data);
                
                Log::info('PesertaPdfExport - PDF generated successfully with MyPdf');
                
                return $pdf;
            } catch (\Exception $pdfError) {
                Log::error('MyPdf failed, using HTML fallback', [
                    'error' => $pdfError->getMessage()
                ]);
                
                // Fallback: Generate simple HTML response that can be printed as PDF
                $html = $this->generateSimpleHtml($data);
                return response($html, 200, [
                    'Content-Type' => 'text/html',
                    'Content-Disposition' => 'inline; filename="laporan.html"'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('PesertaPdfExport error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    private function getStudentStatus($item)
    {
        try {
            // Check if scholarship student
            if (isset($item['scholarship_applications']) && is_array($item['scholarship_applications'])) {
                foreach ($item['scholarship_applications'] as $application) {
                    if (isset($application['status']) && $application['status'] === 'approved') {
                        if (isset($application['scholarship']['is_kip']) && $application['scholarship']['is_kip']) {
                            return 'Beasiswa KIP';
                        } else {
                            return 'Beasiswa Reguler';
                        }
                    }
                }
            }
            
            // Check if regular student with payment
            if (isset($item['registration_payment']) && 
                isset($item['registration_payment']['status']) && 
                $item['registration_payment']['status'] === 'completed') {
                return 'Mahasiswa Reguler';
            }

            return 'Belum Lunas';
        } catch (\Exception $e) {
            Log::error('Error determining student status', [
                'error' => $e->getMessage(),
                'student_name' => $item['name'] ?? 'unknown'
            ]);
            return 'Status Error';
        }
    }

    private function generateSimpleHtml($data)
    {
        $html = '<!DOCTYPE html>
<html>
<head>
    <title>Laporan Mahasiswa - ' . htmlspecialchars($data['prodiName']) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary { background: #f8f9fa; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>LAPORAN MAHASISWA</h1>
    <h2 style="text-align: center;">' . htmlspecialchars($data['prodiName']) . '</h2>
    <p style="text-align: center;">Digenerate pada: ' . $data['generatedAt'] . '</p>
    
    <div class="summary">
        <h3>Ringkasan Data</h3>
        <p><strong>Total Mahasiswa:</strong> ' . $data['totalStudents'] . ' orang</p>
        <p><strong>Program Studi:</strong> ' . htmlspecialchars($data['prodiName']) . '</p>';
        
        foreach ($data['statusSummary'] as $status => $count) {
            $html .= '<p><strong>' . htmlspecialchars($status) . ':</strong> ' . $count . ' orang</p>';
        }
        
        $html .= '</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Status</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($data['students'] as $index => $student) {
            $html .= '<tr>
                <td>' . ($index + 1) . '</td>
                <td>' . htmlspecialchars($student['nama']) . '</td>
                <td>' . htmlspecialchars($student['nim']) . '</td>
                <td>' . htmlspecialchars($student['prodi']) . '</td>
                <td>' . htmlspecialchars($student['status']) . '</td>
                <td>' . htmlspecialchars($student['email']) . '</td>
            </tr>';
        }
        
        $html .= '</tbody>
    </table>
    
    <div style="margin-top: 30px; text-align: center; font-size: 12px; color: #666;">
        <p>Laporan ini digenerate secara otomatis oleh Sistem Informasi PMB POLSA</p>
        <p>' . $data['generatedAt'] . ' | Total: ' . $data['totalStudents'] . ' mahasiswa</p>
    </div>
</body>
</html>';

        return $html;
    }

    private function generatePdfWithMyPdf($data)
    {
        try {
            // Create PDF instance
            $pdf = new MyPdf('P', 'mm', 'A4');
            $pdf->skipHeader = false; // Use default header
            $pdf->skipFooter = false; // Use default footer
            $pdf->AddPage();
            
            // Skip custom title - use only header
            
            // Summary
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 8, 'Ringkasan Data', 0, 1, 'L');
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(0, 6, 'Total Mahasiswa: ' . $data['totalStudents'] . ' orang', 0, 1, 'L');
            $pdf->Cell(0, 6, 'Program Studi: ' . iconv('UTF-8', 'windows-1252//IGNORE', $data['prodiName']), 0, 1, 'L');
            
            foreach ($data['statusSummary'] as $status => $count) {
                $statusText = iconv('UTF-8', 'windows-1252//IGNORE', $status);
                $pdf->Cell(0, 6, $statusText . ': ' . $count . ' orang', 0, 1, 'L');
            }
            
            $pdf->Ln(5);
            
            // Table header
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetFillColor(52, 73, 94);
            $pdf->SetTextColor(255, 255, 255);
            
            $widths = [10, 50, 25, 50, 25, 30];
            $headers = ['No', 'Nama Lengkap', 'NIM', 'Program Studi', 'Status', 'Email'];
            
            for ($i = 0; $i < count($headers); $i++) {
                $pdf->Cell($widths[$i], 8, $headers[$i], 1, 0, 'C', true);
            }
            $pdf->Ln();
            
            // Table data
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetTextColor(0, 0, 0);
            $fill = false;
            
            foreach ($data['students'] as $index => $student) {
                if ($fill) {
                    $pdf->SetFillColor(248, 249, 250);
                } else {
                    $pdf->SetFillColor(255, 255, 255);
                }
                
                // Convert text to avoid encoding issues
                $nama = iconv('UTF-8', 'windows-1252//IGNORE', substr($student['nama'], 0, 30));
                $nim = $student['nim'];
                $prodi = iconv('UTF-8', 'windows-1252//IGNORE', substr($student['prodi'], 0, 25));
                $status = iconv('UTF-8', 'windows-1252//IGNORE', substr($student['status'], 0, 15));
                $email = substr($student['email'], 0, 20);
                
                $pdf->Cell($widths[0], 6, $index + 1, 1, 0, 'C', $fill);
                $pdf->Cell($widths[1], 6, $nama, 1, 0, 'L', $fill);
                $pdf->Cell($widths[2], 6, $nim, 1, 0, 'C', $fill);
                $pdf->Cell($widths[3], 6, $prodi, 1, 0, 'L', $fill);
                $pdf->Cell($widths[4], 6, $status, 1, 0, 'C', $fill);
                $pdf->Cell($widths[5], 6, $email, 1, 0, 'L', $fill);
                $pdf->Ln();
                
                $fill = !$fill;
                
                // Check if we need a new page
                if ($pdf->GetY() > 250) {
                    $pdf->AddPage();
                    
                    // Repeat header on new page
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetFillColor(52, 73, 94);
                    $pdf->SetTextColor(255, 255, 255);
                    
                    for ($i = 0; $i < count($headers); $i++) {
                        $pdf->Cell($widths[$i], 8, $headers[$i], 1, 0, 'C', true);
                    }
                    $pdf->Ln();
                    
                    $pdf->SetFont('Arial', '', 8);
                    $pdf->SetTextColor(0, 0, 0);
                }
            }
            
            // Footer
            $pdf->Ln(10);
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->Cell(0, 6, 'Laporan ini digenerate secara otomatis oleh Sistem Informasi PMB POLSA', 0, 1, 'C');
            $pdf->Cell(0, 6, $data['generatedAt'] . ' | Total: ' . $data['totalStudents'] . ' mahasiswa', 0, 1, 'C');
            
            return $pdf;
            
        } catch (\Exception $e) {
            Log::error('MyPdf generation error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}