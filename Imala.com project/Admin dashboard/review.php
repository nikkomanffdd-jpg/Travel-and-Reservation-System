<?php
include("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $region = htmlspecialchars($_POST['region']);
    $phone_number = htmlspecialchars($_POST['phone_number']);
    $check_in = htmlspecialchars($_POST['check_in_date']);
    $check_out = htmlspecialchars($_POST['check_out_date']);

    
}
$general = @"$first_name...$email...$region...$phone_number...$check_in to $check_out";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Information</title>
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
        input[type='submit']{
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
            qrcodeContainer.innerHTML = ''; // Clear the previous QR code
            downloadButton.style.display = 'none'; // Hide the download button

            if (text) {
                QRCode.toDataURL(text, function (error, url) {
                    if (error) {
                        console.error(error);
                    } else {
                        const img = document.createElement('img');
                        img.src = url;
                        qrcodeContainer.appendChild(img);
                        downloadButton.style.display = 'block'; // Show the download button
                        downloadButton.setAttribute('data-url', url); // Store the URL in the button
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
</head>
<body>
<div class="container">
    <h2>Review Your Information</h2>
    <table>
        <tr>
            <td>First Name:</td>
            <td><?php echo $first_name; ?></td>
        </tr>
        <tr>
            <td>Last Name:</td>
            <td><?php echo $last_name; ?></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><?php echo $email; ?></td>
        </tr>
        <tr>
            <td>Region:</td>
            <td><?php echo $region; ?></td>
        </tr>
        <tr>
            <td>Phone Number:</td>
            <td><?php echo $phone_number; ?></td>
        </tr>
        <tr>
            <td>Check-in Date:</td>
            <td><?php echo $check_in; ?></td>
        </tr>
        <tr>
            <td>Check-out Date:</td>
            <td><?php echo $check_out; ?></td>
        </tr>
    </table>
    <form method="post" action="register_customer.php">
        <input type="hidden" name="first_name" value="<?php echo $first_name; ?>">
        <input type="hidden" name="last_name" value="<?php echo $last_name; ?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="region" value="<?php echo $region; ?>">
        <input type="hidden" name="phone_number" value="<?php echo $phone_number; ?>">
        <input type="hidden" name="check_in_date" value="<?php echo $check_in; ?>">
        <input type="hidden" name="check_out_date" value="<?php echo $check_out; ?>">
        <input type="submit" value="Confirm">
    </form>
    <form method="post" action="reserve_part.php">
        <input type="hidden" name="first_name" value="<?php echo $first_name; ?>">
        <input type="hidden" name="last_name" value="<?php echo $last_name; ?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="region" value="<?php echo $region; ?>">
        <input type="hidden" name="phone_number" value="<?php echo $phone_number; ?>">
        <input type="hidden" name="check_in_date" value="<?php echo $check_in; ?>">
        <input type="hidden" name="check_out_date" value="<?php echo $check_out; ?>">
        <input type="submit" value="Back">
    </form>
</div>

<div class="qr-generator">
    <h1>QR Code Generator</h1>
    <button type="button" onclick="generateQRCode()">Generate QR Code</button>
    <div id="qrcode"></div>
    <button id="downloadButton" style="display:none;" onclick="downloadQRCode()">Download QR Code</button>
</div>

</body>
</html>