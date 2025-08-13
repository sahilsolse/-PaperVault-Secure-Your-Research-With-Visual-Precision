<?php
require_once('vendor/autoload.php'); // Include TCPDF library
require_once('./get_pdf_data.php');
require_once('connect.php');
use TCPDF;
session_start();
// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['verified'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit;
}
// Sample JSON object
$sql = "SELECT data FROM file WHERE id='".$_GET['id']."' LIMIT 1";
$result = mysqli_query($conn, $sql);
$jsonData = mysqli_fetch_assoc($result);

// Decode JSON
// $data = $jsonData['data'];
$jsonData = preg_replace('/[\x00-\x1F\x7F]/', '', $jsonData);
$data = json_decode($jsonData['data'],true);

// Create a new PDF document
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor($data['authors']);
$pdf->SetTitle($data['title']);
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

// Define the HTML content
$html = "
    <h1 style='text-align:center;'>{$data['title']}</h1>
    <h3 style='text-align:center;'>Authors: {$data['authors']}</h3>
    <hr>
    <h2>Abstract</h2>
    <p style='text-align:justify;'>{$data['abstract']}</p>
    <hr>
    <h2>Experimental Setup</h2>
    <p style='text-align:justify;'>{$data['experimental']}</p>
";

// Convert HTML to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Output the PDF
$pdf->Output('output.pdf', 'I'); // 'I' for inline viewing, 'D' for download

?>
