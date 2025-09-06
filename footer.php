<?php
// footer.php
// Session sudah dimulai di header.php, jadi tidak perlu dipanggil lagi
$is_admin_logged_in = isset($_SESSION['admin_id']);
?>

</main>
<?php if ($is_admin_logged_in): ?>
    </div>
</div>
<?php else: ?>
    <footer class="bg-dark text-white text-center p-3 mt-4">
        <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All Rights Reserved.</p>
    </footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>