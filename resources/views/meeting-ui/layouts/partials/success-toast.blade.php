@if (session()->has('success'))
    <script>
        window.Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('success')),
            showConfirmButton: false,
            timer: 3800,
            timerProgressBar: true,
            customClass: {
                popup: 'meeting-swal-toast'
            }
        });
    </script>
@endif
