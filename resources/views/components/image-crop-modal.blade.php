<!-- Modal untuk Image Crop -->
<div class="modal fade" id="imageCropModal" tabindex="-1" role="dialog" aria-labelledby="imageCropModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageCropModalLabel">Edit & Crop Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <!-- Preview area dengan Cropper.js -->
                    <div style="display: flex; justify-content: center; align-items: center;">
                        <img id="imageToCrop" src="" alt="Image to crop" style="max-width: 100%; max-height: 400px;">
                    </div>

                    <!-- Control buttons -->
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <button type="button" class="btn btn-sm btn-secondary" id="zoomInBtn">
                            <i class="fas fa-search-plus"></i> Zoom In
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" id="zoomOutBtn">
                            <i class="fas fa-search-minus"></i> Zoom Out
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" id="rotateLeftBtn">
                            <i class="fas fa-redo"></i> Rotate Left
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" id="rotateRightBtn">
                            <i class="fas fa-redo fa-flip-horizontal"></i> Rotate Right
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" id="resetBtn">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>

                    <!-- Preview hasil crop -->
                    <div>
                        <label>Preview Hasil Crop:</label>
                        <div style="display: flex; justify-content: center; background-color: #f5f5f5; padding: 15px; border-radius: 5px;">
                            <canvas id="croppedImageCanvas" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveCropBtn">
                    <i class="fas fa-save"></i> Save & Upload
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

<script>
let cropper = null;
let imageInput = null;
let modelType = null;
let modelId = null;
let croppedImageData = null;

/**
 * Initialize image crop modal
 */
function initImageCrop(inputElement, type, id) {
    imageInput = inputElement;
    modelType = type;
    modelId = id;

    // Handle file selection
    inputElement.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                $('#imageToCrop').attr('src', event.target.result);
                
                // Initialize cropper
                if (cropper) {
                    cropper.destroy();
                }
                
                cropper = new Cropper(document.getElementById('imageToCrop'), {
                    aspectRatio: 1,
                    viewMode: 1,
                    autoCropArea: 0.8,
                    responsive: true,
                    guides: true,
                    center: true,
                    highlight: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: true,
                    preview: '#croppedImageCanvas',
                });
                
                $('#imageCropModal').modal('show');
            };
            reader.readAsDataURL(file);
        }
    });

    // Zoom controls
    document.getElementById('zoomInBtn').addEventListener('click', function() {
        cropper.zoomTo(cropper.getCanvasData().width + 50 / cropper.getCanvasData().width);
    });

    document.getElementById('zoomOutBtn').addEventListener('click', function() {
        cropper.zoomTo(cropper.getCanvasData().width - 50 / cropper.getCanvasData().width);
    });

    document.getElementById('rotateLeftBtn').addEventListener('click', function() {
        cropper.rotate(-15);
    });

    document.getElementById('rotateRightBtn').addEventListener('click', function() {
        cropper.rotate(15);
    });

    document.getElementById('resetBtn').addEventListener('click', function() {
        cropper.reset();
    });

    // Save crop
    document.getElementById('saveCropBtn').addEventListener('click', function() {
        const canvas = cropper.getCroppedCanvas({
            maxWidth: 4096,
            maxHeight: 4096,
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        canvas.toBlob(function(blob) {
            const reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function() {
                croppedImageData = reader.result;
                uploadCroppedImage();
            };
        });
    });
}

/**
 * Upload cropped image
 */
function uploadCroppedImage() {
    if (!cropper) return;

    const canvasData = cropper.getCanvasData();
    const cropData = cropper.getData();

    const formData = new FormData();
    formData.append('image', croppedImageData);
    formData.append('x', Math.round(cropData.x));
    formData.append('y', Math.round(cropData.y));
    formData.append('width', Math.round(cropData.width));
    formData.append('height', Math.round(cropData.height));
    formData.append('model_type', modelType);
    formData.append('model_id', modelId);

    $.ajax({
        url: '{{ route("image.crop") }}',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#saveCropBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');
        },
        success: function(response) {
            if (response.success) {
                // Update hidden input dengan path
                const inputField = document.querySelector('input[name="profile_image"]');
                if (inputField) {
                    inputField.value = response.storage_path;
                }

                // Update preview image
                const previewImg = document.querySelector('img[id*="profile_preview"]');
                if (previewImg) {
                    previewImg.src = response.path;
                }

                $('#imageCropModal').modal('hide');
                showNotification('success', 'Image uploaded successfully!');
                imageInput.value = '';
            } else {
                showNotification('error', response.message);
            }
        },
        error: function(xhr, status, error) {
            const errorMsg = xhr.responseJSON?.message || error;
            showNotification('error', 'Upload failed: ' + errorMsg);
        },
        complete: function() {
            $('#saveCropBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Save & Upload');
        }
    });
}

/**
 * Show notification
 */
function showNotification(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    
    const alert = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="fas fa-${icon}"></i> ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    $('#notificationContainer').prepend(alert);
    
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 5000);
}
</script>
