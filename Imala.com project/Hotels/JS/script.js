// script.js

document.getElementById('generateQR').addEventListener('click', function() {
    const dataToEncode = "https://example.com"; // Your data here
    $('#qrcode').empty(); // Clear previous QR code
    $('#qrcode').qrcode({
        text: dataToEncode,
        width: 128, // Width of the QR code
        height: 128 // Height of the QR code
    });
});