const qrCodeDiv = document.getElementById('qr-code');
const generateBtn = document.getElementById('generate-btn');
const idNumberInput = document.getElementById('id-number');

const qrCode = new QRCode(qrCodeDiv, {
  width: 150,
  height: 150,
});

generateBtn.addEventListener('click', function() {
  const idNumber = idNumberInput.value.trim();
  if (idNumber) {
    qrCode.makeCode(JSON.stringify(idNumber));
    showDownloadButton();
  } else {
    alert("Please enter a valid ID number.");
  }
});

function showDownloadButton() {
  const downloadBtn = document.getElementById('download-btn');
  downloadBtn.style.display = 'block';
}

document.getElementById('download-btn').addEventListener('click', function() {
  const qrCodeImage = document.querySelector('#qr-code img');
  const canvas = document.createElement('canvas');
  const context = canvas.getContext('2d');
  canvas.width = qrCodeImage.width;
  canvas.height = qrCodeImage.height;
  context.fillStyle = '#ffffff';
  context.fillRect(0, 0, canvas.width, canvas.height);
  context.drawImage(qrCodeImage, 0, 0);
  const jpgImageData = canvas.toDataURL('image/jpeg', 1.0);
  const downloadLink = document.createElement('a');
  downloadLink.href = jpgImageData;
  downloadLink.download = 'qr-code.jpg';
  downloadLink.click();
});