const imageInput = document.getElementById('image-input');
const imagePreview = document.getElementById('image-preview');
const cropButton = document.getElementById('crop-button');
let cropper;

imageInput.addEventListener('change', function(e) {
    const files = e.target.files;
    if (files && files.length > 0) {
        const reader = new FileReader();
        
        reader.onload = function(event) {
            imagePreview.src = event.target.result;
            
            // Inisialisasi Cropper
            if (cropper) {
                cropper.destroy();
            }
            cropper = new Cropper(imagePreview, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 0.8
            });
        };
        
        reader.readAsDataURL(files[0]);
    }
});

cropButton.addEventListener('click', function() {
    if (cropper) {
        // Dapatkan gambar yang sudah di-crop
        const croppedCanvas = cropper.getCroppedCanvas();
        const croppedImage = croppedCanvas.toDataURL('image/jpeg');
        
        // Kirim ke server
        fetch('/upload-image', {
            method: 'POST',
            body: JSON.stringify({ image: croppedImage }),
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            alert('Gambar berhasil diupload!');
        });
    }
});