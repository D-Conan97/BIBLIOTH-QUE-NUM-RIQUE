document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert-success').forEach(function (alertBox) {
        window.setTimeout(function () {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            window.setTimeout(function () {
                alertBox.remove();
            }, 500);
        }, 4000);
    });
});