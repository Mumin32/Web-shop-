<?php
include_once "Database.php";
class Statistic extends Database
{
    public function loadOrderHistory(){
        $date = date('Y-m-d');
        $dateunix = strtotime($date);
        $monthunix = 60*60*24*28;
        $unix = $dateunix - $monthunix;
        $stmt = $this->connect()->prepare("SELECT o.*, u.username, sum(oi.price * oi.quantity) AS total 
        FROM orders AS o 
        LEFT JOIN users AS u ON o.uid = u.uid 
        LEFT JOIN orderitems AS oi ON o.id = oi.order_id 
        WHERE UNIX_TIMESTAMP(ordered_at) > $unix 
        GROUP BY o.id");
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function loadMostSold(){
        $stmt = $this->connect()->prepare("SELECT p.id, p.name, p.image, sum(oi.quantity) AS total_sold 
        FROM orderitems AS oi LEFT JOIN products AS p ON oi.pid = p.id GROUP BY p.id, p.name, p.image ORDER BY total_sold DESC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll();
    }

       public function loadLeastSold(){
        $stmt = $this->connect()->prepare("SELECT p.id, p.name, p.image, sum(oi.quantity) AS total_sold 
        FROM orderitems AS oi LEFT JOIN products AS p ON oi.pid = p.id GROUP BY p.id, p.name, p.image ORDER BY total_sold ASC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}