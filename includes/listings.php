<?php
function listings(bool $recent = false): array
{
    $sql = 'SELECT i.*';
    if (isset($_SESSION['user_id'])) {
        $sql .= ", u.contact_method, CASE WHEN u.contact_method = 'Phone' THEN u.phone ELSE u.email END AS contact";
    }
    $sql .= " FROM items i JOIN users u ON u.user_id = i.user_id
              WHERE i.status = 'Active' ORDER BY i.item_id DESC";
    if ($recent) $sql .= ' LIMIT 3';
    return runQuery($sql)->fetchAll();
}
