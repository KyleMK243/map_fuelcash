<?php
/**
 * Composant de Pagination Réutilisable
 * 
 * Usage:
 * include VIEW_PATH . '/components/pagination.php';
 * renderPagination($currentPage, $totalPages, $totalItems, $itemsPerPage);
 */

function renderPagination($currentPage = 1, $totalPages = 1, $totalItems = 0, $itemsPerPage = 10) {
    $start = (($currentPage - 1) * $itemsPerPage) + 1;
    $end = min($currentPage * $itemsPerPage, $totalItems);
    ?>
    <div class="d-flex justify-content-between align-items-center mt-3" style="padding: 0 1rem;">
        <div style="font-size: 14px; color: var(--text-secondary);">
            Affichage de <?php echo $start; ?> à <?php echo $end; ?> sur <?php echo $totalItems; ?> entrées
        </div>
        <nav>
            <ul class="pagination mb-0">
                <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>" tabindex="-1">
                        <i data-feather="chevron-left" style="width: 16px; height: 16px;"></i>
                    </a>
                </li>
                
                <?php
                // Afficher les numéros de page
                $range = 2; // Nombre de pages à afficher de chaque côté
                $start_page = max(1, $currentPage - $range);
                $end_page = min($totalPages, $currentPage + $range);
                
                if ($start_page > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                    if ($start_page > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                
                for ($i = $start_page; $i <= $end_page; $i++) {
                    $active = ($i == $currentPage) ? 'active' : '';
                    echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                }
                
                if ($end_page < $totalPages) {
                    if ($end_page < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
                }
                ?>
                
                <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>">
                        <i data-feather="chevron-right" style="width: 16px; height: 16px;"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <script>
    // Reinitialize Feather icons for pagination
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    </script>
    <?php
}
?>
