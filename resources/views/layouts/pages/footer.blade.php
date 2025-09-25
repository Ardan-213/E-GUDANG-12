<script src="{{ asset('adminasset/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminasset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminasset/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('adminasset/js/sb-admin-2.min.js') }}"></script>


    <script src="{{ asset('adminasset/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('adminasset/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('adminasset/js/demo/datatables-demo.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    @session('success')
    <script>
        Swal.fire({
            title: "Sukses",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
    @endsession('success')

    @session('error')
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endsession

</body>

</html>
