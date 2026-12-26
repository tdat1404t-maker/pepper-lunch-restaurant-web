<?php
session_start();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {
        
        if ($action == 'increase') {
            $_SESSION['cart'][$id]['so_luong'] += 1;
        } 
        elseif ($action == 'decrease') {
            $_SESSION['cart'][$id]['so_luong'] -= 1;
            if ($_SESSION['cart'][$id]['so_luong'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        } 
        elseif ($action == 'set' && isset($_GET['qty'])) {
            $qty = (int)$_GET['qty'];
            if ($qty >= 1) {
                $_SESSION['cart'][$id]['so_luong'] = $qty;
            } else {
                $_SESSION['cart'][$id]['so_luong'] = 1;
            }
        }
        // THÊM: HÀNH ĐỘNG XÓA HOÀN TOÀN MÓN ĐÓ KHỎI GIỎ
        elseif ($action == 'remove') {
            unset($_SESSION['cart'][$id]);
        }
    }
}

header("Location: menu.php");
exit;
?>