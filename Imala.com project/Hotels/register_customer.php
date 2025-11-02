<?php
include("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $region = $_POST['region'];
    $phone_number = $_POST['phone_number'];
    $check_in = $_POST['check_in_date'];
    $check_out = $_POST['check_out_date'];

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }
    $general = @" Full name:$first_name $last_name... Email:$email...Region:$region...Phone number:$phone_number...Your Stay:$check_in to $check_out";

    // we Prepare an SQL statement for execution
    $stmt = $connect->prepare("INSERT INTO customers (first_name, last_name, email, region, phone_number, check_in, check_out) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $region, $phone_number, $check_in, $check_out);

        if ($stmt->execute()) {
            echo "You can Generate and Download the QR code for your detail.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $connect->error;
    }
    $connect->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f0f0f0;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ccc;
        }
        .qr-generator {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 20px;
        }
        .qr-generator button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        .qr-generator button:hover {
            background-color: #0056b3;
        }
        #qrcode {
            margin-top: 20px;
        }
        input[type='submit'] {
            border-radius: 10px;
            background-color: #0056b3;
            color: white;
            padding: 8px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
    <script>
        function generateQRCode() {
            const text = "<?php echo $general; ?>";
            const qrcodeContainer = document.getElementById('qrcode');
            const downloadButton = document.getElementById('downloadButton');
            qrcodeContainer.innerHTML = ''; 
            downloadButton.style.display = 'none'; 

            if (text) {
                QRCode.toDataURL(text, function(error, url) {
                    if (error) {
                        console.error(error);
                    } else {
                        const img = document.createElement('img');
                        img.src = url;
                        qrcodeContainer.appendChild(img);
                        downloadButton.style.display = 'block'; 
                        downloadButton.setAttribute('data-url', url); 
                    }
                });
            } else {
                alert('No data provided for QR code generation.');
            }
        }

        function downloadQRCode() {
            const url = document.getElementById('downloadButton').getAttribute('data-url');
            const a = document.createElement('a');
            a.href = url;
            a.download = 'qr_code.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>

    <div class="qr-generator">
        <h1>QR Code</h1>
        <button type="button" onclick="generateQRCode()">Generate QR Code</button>
        <div id="qrcode"></div>
        <button id="downloadButton" style="display:none;" onclick="downloadQRCode()">Download QR Code</button>
    </div>
</head>
<body>