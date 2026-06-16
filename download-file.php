<?php 
session_start();
require('fpdf186/fpdf.php');

// Check if session data exists
if (isset($_SESSION['income'], $_SESSION['spending'], $_SESSION['balance'], $_SESSION['email'], $_SESSION['firstname'], $_SESSION['lastname'], $_SESSION['first-saving'], $_SESSION['second-saving'])) {
    // Create an array with the session data
    $data = "BroBudget Summary:\n\n";
    $data .= "Email: " . $_SESSION['email'] . "\n";
    $data .= "Name: " . $_SESSION['firstname'] . " " . $_SESSION['lastname'] . "\n";
    $data .= "Income: RM" . number_format($_SESSION['income'],2) . "\n";
    $data .= "Spending: RM" . number_format($_SESSION['spending'],2) . "\n";
    $data .= "Balance: RM" . number_format($_SESSION['balance'],2) . "\n";
    $data .= "5% savings suggestion (monthly): RM" . number_format($_SESSION['first-saving'],2) . "\n";
    $data .= "10% savings suggestion (monthly): RM" . number_format($_SESSION['second-saving'],2) . "\n";
    $data .= "5% savings suggestion (yearly): RM" . number_format($_SESSION['first-saving'],2) * 12 . "\n";
    $data .= "10% savings suggestion (yearly): RM" . number_format($_SESSION['second-saving'],2) * 12 . "\n";

    // Create PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);

    // Add logo
    $pdf->Image('Image/BroBudget orange.png', 10, 10, 40,40);
    $pdf->Ln(20);

    // Add title
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 0, 'BroBudget Summary', 0, 1, 'C');
    $pdf->Ln(10);
    $pdf->Line(10, 50, 200, 50); 
    
    // Second logo
    $pdf->Image('Image/BreadBrothers logo.png', 165, 15, 30,30);
    $pdf->Ln(20);

    // Add date
    $date = date('M d, Y H:i');

    // Content
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0, 6, $data);
    $pdf->Ln(143);
    $pdf->Cell(0, 6, 'Generated on: ' . $date, 0, 1);
    
    // Force download
    $pdf->Output('D', 'budget-summary.pdf');
    exit;
} else {
    echo "Session data is not set.";
}
?>
