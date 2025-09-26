<?php if (session()->has('success')): ?>
    <script>
        Toastify({
            text: "<?= session('success'); ?>",
            duration: 4500,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#008000",
        }).showToast();
    </script>
<?php endif; ?>

<?php if (session()->has('info')): ?>
    <script>
        Toastify({
            text: "<?= session('info'); ?>",
            duration: 4500,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#1ae5fd",
        }).showToast();
    </script>
<?php endif; ?>

<?php if (session()->has('danger')): ?>
    <script>
        Toastify({
            text: "<?= session('danger'); ?>",
            duration: 4500,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#f12861",
        }).showToast();
    </script>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <script>
        Toastify({
            text: "<?= session('error'); ?>",
            duration: 4500,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#f12861",
        }).showToast();
    </script>
<?php endif; ?>