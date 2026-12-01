<?php
// reporte_pdf.php — Genera reporte PDF de suscripciones (admin)
session_start();
include 'conexion.php';
include 'auth.php';

define('BASE_URL', '../');
requireAdmin();

require '../fpdf/fpdf.php';

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 16);
        $this->SetFillColor(23, 162, 184);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 14, utf8_decode('Blog de Tecnología — Reporte de Suscripciones'), 0, 1, 'C', true);
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 6, utf8_decode('Generado el: ') . date('d/m/Y H:i'), 0, 1, 'R');
        $this->Ln(4);

        // Encabezados de tabla
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(52, 58, 64);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(10,  10, '#',          1, 0, 'C', true);
        $this->Cell(50,  10, 'Usuario',    1, 0, 'C', true);
        $this->Cell(55,  10, 'Correo',     1, 0, 'C', true);
        $this->Cell(35,  10, 'Plan',       1, 0, 'C', true);
        $this->Cell(22,  10, 'Monto',      1, 0, 'C', true);
        $this->Cell(18,  10, 'Estado',     1, 1, 'C', true);
        $this->SetTextColor(0, 0, 0);
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'Letter');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

$query = "SELECT s.id, u.nom_usr AS nombre, u.mail AS correo, p.nombre AS plan, s.monto, s.estado, s.fecha_inicio
          FROM suscripciones s
          JOIN usuario u ON u.id_usr = s.usuario_id
          JOIN planes p ON p.id = s.plan_id
          ORDER BY s.fecha_inicio DESC";

$result = mysqli_query($conn, $query);
$i = 1;
$fill = false;

while ($row = mysqli_fetch_assoc($result)) {
    $pdf->SetFillColor($fill ? 240 : 255, $fill ? 240 : 255, $fill ? 240 : 255);
    $pdf->Cell(10,  8, $i,                                 1, 0, 'C', $fill);
    $pdf->Cell(50,  8, utf8_decode($row['nombre']),        1, 0, 'L', $fill);
    $pdf->Cell(55,  8, utf8_decode($row['correo']),        1, 0, 'L', $fill);
    $pdf->Cell(35,  8, utf8_decode($row['plan']),          1, 0, 'C', $fill);
    $pdf->Cell(22,  8, '$'.number_format($row['monto'],2), 1, 0, 'C', $fill);
    $pdf->Cell(18,  8, utf8_decode($row['estado']),        1, 1, 'C', $fill);
    $fill = !$fill;
    $i++;
}

// Resumen
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(monto) as suma FROM suscripciones WHERE estado='completado'");
$total   = mysqli_fetch_assoc($total_q);
$pdf->Cell(0, 8, utf8_decode('Total completadas: ' . $total['total'] . '  |  Ingresos totales: $' . number_format($total['suma'] ?? 0, 2) . ' MXN'), 0, 1, 'R');

$pdf->Output();
?>
