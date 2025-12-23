   <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbAdmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbAdmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbAdmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbAdmin/js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('sbAdmin/vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('sbAdmin/js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('sbAdmin/js/demo/chart-pie-demo.js') }}"></script>

    <script src="{{ asset('sbAdmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sbAdmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('sbAdmin/js/demo/datatables-demo.js') }}"></script>
    <script src="{{ asset('sweetalert/dist/sweetalert2.all.min.js') }}"></script>

    @session('success')
   <script>
        Swal.fire({
            title: "Success!",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
    @endsession
    
    @session('failed')
    <script>
        Swal.fire({
            title: "Failed!",
            text: "{{ session('failed') }}",
            icon: "error"
        });
    </script>
    @endsession

</body>
</html>