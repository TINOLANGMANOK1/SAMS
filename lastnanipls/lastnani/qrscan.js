const videoElement = document.getElementById('video');
const scanner = new Instascan.Scanner({ video: videoElement });

scanner.addListener('scan', function(content) {
    var str = content.split('"').join('');
    updateAttendance(str);
    document.getElementById('scan-status').textContent = 'QR Code detected: ' + str;
});

Instascan.Camera.getCameras().then(function (cameras) {
    if (cameras.length > 0) {
        scanner.start(cameras[0]);
    } else {
        document.getElementById('scan-status').textContent = 'No cameras found.';
    }
}).catch(function (e) {
    document.getElementById('scan-status').textContent = 'Error accessing camera: ' + e;
});

function updateAttendance(qrData){
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "updateattendance.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                Swal.fire({
                    title: '<strong>Attendance successfully recorded!</strong>',
                    html: xhr.responseText,
                    icon: 'success',
                    timer: 3000,
                    showConfirmButton: false
                });
            } else {
                console.error("Error:", xhr.status);
            }
        }
    };
    xhr.send("qr_data=" + encodeURIComponent(qrData));
}