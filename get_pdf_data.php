<?php
function get_pdf_data($filePath)
{
    // API endpoint URL
    $url = "http://127.0.0.1:8000/extract-paper-details/";

    // Prepare the file to be uploaded
    $file = new CURLFile($filePath);

    // Data to be sent in the POST request, including the file
    $data = array(
        'file' => $file,
        'other_field' => 'Some value'  // You can add other form fields here if needed
    );

    // Initialize cURL session
    $ch = curl_init();

    // Set the options
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    // Execute the cURL request and capture the response
    $response = curl_exec($ch);

    // Check for errors
    if ($response === false) {
        echo "cURL Error: " . curl_error($ch);
    }

    // Close the cURL session
    curl_close($ch);

    // Output the response (optional)
    return $response;
}

?>