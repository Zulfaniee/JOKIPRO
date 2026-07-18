<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=uas_ml_joki', 'root', '');
foreach ($pdo->query('SELECT payments.id AS pid, payments.status AS pstatus, orders.id AS oid, orders.status AS ostatus FROM payments JOIN orders ON orders.id = payments.order_id') as $row) {
    echo 'P#'.$row['pid'].' status='.$row['pstatus'].' order='.$row['oid'].' order_status='.$row['ostatus']."\n";
}
foreach ($pdo->query('SELECT * FROM payouts') as $row) {
    echo 'PAY#'.$row['id'].' joki='.$row['joki_id'].' order='.$row['order_id'].' status='.$row['status'].' amount='.$row['amount']."\n";
}
