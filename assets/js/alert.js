function showSuccess(message, callback = null) {
    Swal.fire({
        icon: 'success',
        title: 'Sukses',
        text: message,
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
        if (callback) callback();
    });
}

function showError(message, callback = null) {
    Swal.fire({
        icon: 'error',
        title: 'Terjadi Kesalahan',
        text: message,
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
        if (callback) callback();
    });
}

function showConfirm(message, callback) {
    Swal.fire({
        icon: 'warning',
        title: 'Apakah Kamu Yakin..?',
        text: message,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, lanjutkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            callback();
        }
    });
}

function showWarning(message, callback = null) {
    Swal.fire({
        icon: 'warning',
        title: 'Peringatan',
        text: message,
        showConfirmButton: true,
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK'
    }).then(() => {
        if (callback) callback();
    });
}

