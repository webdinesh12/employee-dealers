document.addEventListener('DOMContentLoaded', function () {
    window.csrfToken = '';
    $.get('/csrf-token', function (res) {
        window.csrfToken = res.token;
    });


    window.showValidationErrors = (errors) => {
        for (const key in errors) {
            if ($(`#${key}-error`).length == 0) {
                $(`*[name="${key}"]`).after(`
                    <label id="${key}-error" class="error ${key}-error" for="${key}"></label>    
                `);
            }
            $(`#${key}-error`).css('display', 'block');
            $(`#${key}-error`).text(errors[key]);
        }
    }

    window.showAlert = (title, message = '', type = 'success', isReload = false) => {
        Swal.fire({
            title: title,
            text: message,
            icon: type,
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed && isReload) {
                if (typeof isReload === 'string') {
                    window.location.href = isReload;
                } else {
                    location.reload();
                }
            }
        });
    }
});