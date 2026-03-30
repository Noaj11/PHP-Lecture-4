<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
    </script>

    <?php if (isset($_SESSION['msg'])): 
        $msg = $_SESSION['msg']; ?>
        <script>
            Toast.fire({
                icon: "<?= $msg['icon'] ?>",
                title: "<?= $msg['text'] ?>"
            });
        </script>
    <?php session_unset(); endif; ?>
</body>
</html>