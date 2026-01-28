<?php
require('fpdf/fpdf.php');
require('db.php');

// Validasi data grafik
if (!isset($_POST['gambar_chart'])) {
    die("Data grafik tidak ditemukan.");
}

$gambar = $_POST['gambar_chart']; 
$gambar = str_replace('data:image/png;base64,', '', $gambar);
$gambar = base64_decode($gambar);

$tmpFile = 'chart_temp.png';
file_put_contents($tmpFile, $gambar);

// ==========================================
// AMBIL DATA STATISTIK DARI DATABASE
// ==========================================
$stats = [
    'total_pengunjung' => 0,
    'rata_rata' => 0,
    'total_hari' => 0,
    'tanggal_tertinggi' => '-',
    'pengunjung_tertinggi' => 0,
    'tanggal_terendah' => '-',
    'pengunjung_terendah' => 0,
    'bulan_ini' => 0,
    'pertumbuhan' => 0
];

// Total pengunjung dan hari
$query = $conn->query("SELECT SUM(jumlah_pengunjung) as total, COUNT(*) as hari FROM visitor_logs");
if ($row = $query->fetch_assoc()) {
    $stats['total_pengunjung'] = $row['total'] ?? 0;
    $stats['total_hari'] = $row['hari'] ?? 0;
    $stats['rata_rata'] = $stats['total_hari'] > 0 ? round($stats['total_pengunjung'] / $stats['total_hari']) : 0;
}

// Hari dengan pengunjung tertinggi
$query2 = $conn->query("SELECT tanggal, jumlah_pengunjung FROM visitor_logs ORDER BY jumlah_pengunjung DESC LIMIT 1");
if ($row2 = $query2->fetch_assoc()) {
    $stats['tanggal_tertinggi'] = date('d M Y', strtotime($row2['tanggal']));
    $stats['pengunjung_tertinggi'] = $row2['jumlah_pengunjung'];
}

// Hari dengan pengunjung terendah
$query3 = $conn->query("SELECT tanggal, jumlah_pengunjung FROM visitor_logs WHERE jumlah_pengunjung > 0 ORDER BY jumlah_pengunjung ASC LIMIT 1");
if ($row3 = $query3->fetch_assoc()) {
    $stats['tanggal_terendah'] = date('d M Y', strtotime($row3['tanggal']));
    $stats['pengunjung_terendah'] = $row3['jumlah_pengunjung'];
}

// Pengunjung bulan ini
$bulan_ini = date('Y-m');
$query4 = $conn->query("SELECT SUM(jumlah_pengunjung) as total FROM visitor_logs WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'");
if ($row4 = $query4->fetch_assoc()) {
    $stats['bulan_ini'] = $row4['total'] ?? 0;
}

// Hitung pertumbuhan
if ($stats['rata_rata'] > 0) {
    $recent = $conn->query("SELECT AVG(jumlah_pengunjung) as avg FROM visitor_logs ORDER BY tanggal DESC LIMIT 7");
    if ($recent_row = $recent->fetch_assoc()) {
        $recent_avg = $recent_row['avg'] ?? 0;
        $stats['pertumbuhan'] = $stats['rata_rata'] > 0 ? round((($recent_avg - $stats['rata_rata']) / $stats['rata_rata']) * 100, 1) : 0;
    }
}

// ==========================================
// PROFESSIONAL PDF CLASS
// ==========================================
class ProfessionalPDF extends FPDF
{
    private $primaryColor = [41, 128, 185];      // Professional Blue
    private $secondaryColor = [52, 73, 94];      // Dark Gray Blue
    private $accentColor = [236, 240, 241];      // Light Gray
    private $successColor = [46, 204, 113];      // Green
    private $warningColor = [241, 196, 15];      // Gold
    
    function Header()
    {
        // Top border line
        $this->SetFillColor($this->primaryColor[0], $this->primaryColor[1], $this->primaryColor[2]);
        $this->Rect(0, 0, 210, 4, 'F');
        
        // Company Logo Area (placeholder - bisa diganti dengan logo)
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor($this->secondaryColor[0], $this->secondaryColor[1], $this->secondaryColor[2]);
        $this->SetXY(20, 15);
        $this->Cell(0, 8, 'DODOL NANAS WONOSARI', 0, 1, 'L');
        
        // Company tagline
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(100, 100, 100);
        $this->SetX(20);
        $this->Cell(0, 5, 'Industri Makanan Tradisional Premium', 0, 1, 'L');
        
        // Document title - right aligned
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor($this->primaryColor[0], $this->primaryColor[1], $this->primaryColor[2]);
        $this->SetXY(20, 35);
        $this->Cell(170, 7, 'Laporan Analisis Trafik Website', 0, 1, 'L');
        
        // Separator line
        $this->SetDrawColor($this->primaryColor[0], $this->primaryColor[1], $this->primaryColor[2]);
        $this->SetLineWidth(0.5);
        $this->Line(20, 47, 190, 47);
        
        $this->Ln(8);
    }

    function Footer()
    {
        // Separator line
        $this->SetDrawColor(200, 200, 200);
        $this->SetLineWidth(0.3);
        $this->Line(20, 277, 190, 277);
        
        $this->SetY(-15);
        
        // Left side - Company info
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(120, 120, 120);
        $this->SetX(20);
        $this->Cell(80, 4, 'Dodol Nanas Wonosari - Bengkalis, Riau', 0, 0, 'L');
        
        // Right side - Page number
        $this->SetX(110);
        $this->Cell(80, 4, 'Halaman ' . $this->PageNo() . ' | Dibuat: ' . date('d/m/Y H:i'), 0, 0, 'R');
    }

    // Section Title
    function SectionTitle($title, $lineBreak = true)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor($this->secondaryColor[0], $this->secondaryColor[1], $this->secondaryColor[2]);
        
        // Left border accent
        $this->SetFillColor($this->primaryColor[0], $this->primaryColor[1], $this->primaryColor[2]);
        $this->Rect($this->GetX(), $this->GetY(), 3, 7, 'F');
        
        $this->SetX($this->GetX() + 6);
        $this->Cell(0, 7, strtoupper($title), 0, 1, 'L');
        
        if ($lineBreak) {
            $this->Ln(3);
        }
    }

    // Metric Card
    function MetricCard($x, $y, $w, $h, $title, $value, $subtitle = '', $borderColor = null)
    {
        if ($borderColor === null) {
            $borderColor = $this->primaryColor;
        }
        
        // Card background
        $this->SetFillColor(255, 255, 255);
        $this->Rect($x, $y, $w, $h, 'F');
        
        // Left accent border
        $this->SetFillColor($borderColor[0], $borderColor[1], $borderColor[2]);
        $this->Rect($x, $y, 2, $h, 'F');
        
        // Border
        $this->SetDrawColor(230, 230, 230);
        $this->SetLineWidth(0.3);
        $this->Rect($x, $y, $w, $h, 'D');
        
        // Title
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(120, 120, 120);
        $this->SetXY($x + 5, $y + 4);
        $this->Cell($w - 10, 4, strtoupper($title), 0, 1, 'L');
        
        // Value
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor($this->secondaryColor[0], $this->secondaryColor[1], $this->secondaryColor[2]);
        $this->SetX($x + 5);
        $this->Cell($w - 10, 8, $value, 0, 1, 'L');
        
        // Subtitle
        if ($subtitle) {
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(140, 140, 140);
            $this->SetX($x + 5);
            $this->Cell($w - 10, 4, $subtitle, 0, 0, 'L');
        }
    }

    // Data Table
    function ProfessionalTable($headers, $data, $widths)
    {
        // Header
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor($this->secondaryColor[0], $this->secondaryColor[1], $this->secondaryColor[2]);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(200, 200, 200);
        $this->SetLineWidth(0.3);
        
        foreach ($headers as $i => $header) {
            $this->Cell($widths[$i], 7, $header, 1, 0, 'C', true);
        }
        $this->Ln();
        
        // Data rows
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(60, 60, 60);
        $fill = false;
        
        foreach ($data as $row) {
            $this->SetFillColor($fill ? 248 : 255, $fill ? 248 : 255, $fill ? 248 : 255);
            foreach ($row as $i => $col) {
                $align = $i == 0 ? 'L' : 'C';
                $this->Cell($widths[$i], 6, $col, 'LR', 0, $align, true);
            }
            $this->Ln();
            $fill = !$fill;
        }
        
        // Bottom border
        $this->Cell(array_sum($widths), 0, '', 'T');
    }

    // Info Panel
    function InfoPanel($items, $bgColor = null)
    {
        if ($bgColor === null) {
            $bgColor = [249, 249, 249];
        }
        
        $startY = $this->GetY();
        $height = 5 + (count($items) * 6);
        
        // Background
        $this->SetFillColor($bgColor[0], $bgColor[1], $bgColor[2]);
        $this->Rect(20, $startY, 170, $height, 'F');
        
        // Border
        $this->SetDrawColor(230, 230, 230);
        $this->Rect(20, $startY, 170, $height, 'D');
        
        // Items
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(70, 70, 70);
        $this->SetY($startY + 5);
        
        foreach ($items as $item) {
            $this->SetX(25);
            $this->Cell(5, 5, chr(149), 0, 0, 'L');
            $this->Cell(0, 5, $item, 0, 1, 'L');
        }
        
        $this->Ln(2);
    }
}

// ==========================================
// GENERATE PDF
// ==========================================
$pdf = new ProfessionalPDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);

// Report metadata
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(120, 120, 120);
$pdf->Cell(85, 5, 'Periode Laporan: ' . date('F Y'), 0, 0, 'L');
$pdf->Cell(85, 5, 'Tanggal Laporan: ' . date('d F Y'), 0, 1, 'R');
$pdf->Ln(8);

// ==========================================
// EXECUTIVE SUMMARY
// ==========================================
$pdf->SectionTitle('Ringkasan Eksekutif');

$cardW = 40;
$cardH = 28;
$startY = $pdf->GetY();
$spacing = 3.5;

// Metric Cards
$pdf->MetricCard(20, $startY, $cardW, $cardH, 
    'Total Pengunjung', 
    number_format($stats['total_pengunjung']), 
    'Keseluruhan',
    [46, 204, 113]
);

$pdf->MetricCard(20 + $cardW + $spacing, $startY, $cardW, $cardH, 
    'Rata-rata Harian', 
    number_format($stats['rata_rata']), 
    'Per hari',
    [52, 152, 219]
);

$pdf->MetricCard(20 + ($cardW + $spacing) * 2, $startY, $cardW, $cardH, 
    'Bulan Ini', 
    number_format($stats['bulan_ini']), 
    date('F Y'),
    [155, 89, 182]
);

$growthSign = $stats['pertumbuhan'] >= 0 ? '+' : '';
$growthColor = $stats['pertumbuhan'] >= 0 ? [46, 204, 113] : [231, 76, 60];
$pdf->MetricCard(20 + ($cardW + $spacing) * 3, $startY, $cardW, $cardH, 
    'Tingkat Pertumbuhan', 
    $growthSign . $stats['pertumbuhan'] . '%', 
    '7 hari terakhir',
    $growthColor
);

$pdf->Ln($cardH + 10);

// ==========================================
// KEY PERFORMANCE INDICATORS
// ==========================================
$pdf->SectionTitle('Indikator Kinerja Utama');

$insights = [
    'Trafik Tertinggi: ' . number_format($stats['pengunjung_tertinggi']) . ' pengunjung tercatat pada ' . $stats['tanggal_tertinggi'],
    'Trafik Terendah: ' . number_format($stats['pengunjung_terendah']) . ' pengunjung tercatat pada ' . $stats['tanggal_terendah'],
    'Periode Pengumpulan Data: ' . number_format($stats['total_hari']) . ' hari pelacakan berkelanjutan',
    'Status Kinerja: ' . ($stats['pertumbuhan'] >= 0 ? 'Tren pertumbuhan positif dipertahankan' : 'Optimalisasi kinerja direkomendasikan')
];

$pdf->InfoPanel($insights);
$pdf->Ln(5);

// ==========================================
// TRAFFIC TREND ANALYSIS
// ==========================================
$pdf->SectionTitle('Analisis Tren Trafik');

// Chart container
$chartY = $pdf->GetY();
$pdf->SetDrawColor(220, 220, 220);
$pdf->SetLineWidth(0.3);
$pdf->Rect(20, $chartY, 170, 95, 'D');

// Insert chart
$pdf->Image($tmpFile, 22, $chartY + 2, 166);
$pdf->Ln(100);

// ==========================================
// DETAILED METRICS
// ==========================================
$pdf->SectionTitle('Metrik Kinerja Terperinci');

$tableHeaders = ['Indikator Kinerja', 'Nilai', 'Status'];
$tableData = [
    ['Total Pengunjung Website', number_format($stats['total_pengunjung']), 'Aktif'],
    ['Rata-rata Trafik Harian', number_format($stats['rata_rata']) . ' pengunjung', 'Terpantau'],
    ['Tanggal Kinerja Puncak', $stats['tanggal_tertinggi'], 'Tercatat'],
    ['Periode Pelacakan Aktif', $stats['total_hari'] . ' hari', 'Berlangsung'],
    ['Trafik Bulan Berjalan', number_format($stats['bulan_ini']) . ' pengunjung', 'Sedang Berjalan']
];

$pdf->ProfessionalTable($tableHeaders, $tableData, [80, 50, 40]);
$pdf->Ln(10);

// ==========================================
// ANALYSIS & RECOMMENDATIONS
// ==========================================
$pdf->SectionTitle('Analisis & Rekomendasi Strategis');

$recommendations = [
    'Lanjutkan pemantauan sistematis pola trafik harian untuk mengidentifikasi peluang optimalisasi',
    'Lakukan analisis mendalam terhadap periode trafik puncak untuk memahami pola keterlibatan pengunjung',
    'Implementasikan strategi berbasis data untuk mempertahankan atau meningkatkan lintasan pertumbuhan saat ini',
    'Pertimbangkan penerapan inisiatif pengujian A/B selama periode trafik tinggi untuk dampak maksimal',
    'Tinjau data analitik secara berkala untuk menginformasikan keputusan bisnis dan strategi pemasaran'
];

$pdf->InfoPanel($recommendations, [236, 240, 241]);

// ==========================================
// FOOTER NOTES
// ==========================================
$pdf->Ln(5);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(130, 130, 130);
$pdf->MultiCell(0, 4, 
    'Laporan ini dibuat secara otomatis oleh sistem analitik Dodol Nanas Wonosari. Seluruh data yang disajikan berasal dari mekanisme pelacakan website terautentikasi dan merepresentasikan aktivitas pengunjung yang terverifikasi. Informasi yang terkandung di dalamnya bersifat rahasia dan ditujukan semata-mata untuk keperluan bisnis internal. Untuk pertanyaan mengenai laporan ini atau permintaan analisis tambahan, silakan hubungi tim administrasi teknis.',
    0, 'J'
);

// ==========================================
// OUTPUT PDF
// ==========================================
$pdf->Output('D', 'Laporan_Analitik_Website_' . date('Y-m-d') . '.pdf');

// Cleanup
unlink($tmpFile);
$conn->close();
?>