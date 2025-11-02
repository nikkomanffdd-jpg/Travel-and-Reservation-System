<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['qrImage'])) {
    $qrImage = $_POST['qrImage'];
    
    // Remove the data URL prefix to get the base64 encoded image
    $data = explode(',', $qrImage)[1];

    // Decode the base64 encoded image
    $decodedData = base64_decode($data);

    // Specify the path where the image will be saved
    $filePath = 'qr_codes/qr_code_' . time() . '.png';

    // Save the image to the specified path
    if (file_put_contents($filePath, $decodedData)) {
        echo "QR code saved successfully: <a href='$filePath'>$filePath</a>";
    } else {
        echo "Failed to save the QR code.";
    }
} else {
    echo "Invalid request.";
}
?>