<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
        }
        .qr-generator {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .qr-generator input {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .qr-generator button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .qr-generator button:hover {
            background-color: #0056b3;
        }
        #qrcode {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="qr-generator">
    <h1>QR Code Generator</h1>
    <input type="text" id="text" placeholder="Enter text to generate QR code">
    <button onclick="generateQRCode()">Generate QR Code</button>
    <div id="qrcode"></div>
    <button id="downloadButton" style="display:none;" onclick="downloadQRCode()">Download QR Code</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
<script>
    function generateQRCode() {
        const text = document.getElementById('text').value;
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
            alert('Please enter text to generate a QR code.');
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

</body>
</html>