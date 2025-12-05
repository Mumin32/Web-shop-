<?php
include_once 'Database.php';

class Product extends Database
{
    public function loadAllActiveProducts()
    {
        $stmt = $this->connect()->prepare("SELECT * FROM products WHERE active = 1");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function loadAllProducts()
    {
        $stmt = $this->connect()->prepare("SELECT * FROM products");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function loadProductByID($pid)
    {
        $stmt = $this->connect()->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        return $stmt->fetch();
    }

    public function addToCart($uid, $pid, $quantity)
    {
        $stmt = $this->connect()->prepare("SELECT * FROM cartitems WHERE uid = ? AND pid = ?");
        $stmt->execute([$uid, $pid]);

        if ($stmt->rowCount() == 0) {
            $stmt = $this->connect()->prepare("INSERT INTO cartitems (uid, pid, quantity) VALUES (?,?,?)");
            $stmt->execute([$uid, $pid, $quantity]);
        } else {
            $result = $stmt->fetch();
            $oQuantity = $result->quantity;
            $nQuantity = $oQuantity + $quantity;
            $stmt = $this->connect()->prepare("UPDATE cartitems SET quantity = ? WHERE uid = ? AND pid = ?");
            $stmt->execute([$nQuantity, $uid, $pid]);
        }
    }

    public function loadCart()
    {
        $stmt = $this->connect()->prepare("SELECT p.*, ci.id AS ciid, ci.quantity FROM cartitems AS ci LEFT JOIN products AS p ON ci.pid = p.id WHERE uid = ?");
        $stmt->execute([$_SESSION['uid']]);
        return $stmt->fetchAll();
    }

    public function updateQuantity($quantity, $ciid)
    {
        $stmt = $this->connect()->prepare("UPDATE cartitems SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $ciid]);
        header("Location:cart.php");
        exit();
    }

    public function deleteFromCart($ciid)
    {
        $stmt = $this->connect()->prepare("DELETE FROM cartitems WHERE id = ?");
        $stmt->execute([$ciid]);
        header("Location:cart.php");
        exit();
    }

    public function updateProduct($data, $imagedata, $pid)
    {
        $imagename = "";

        if (empty($imagedata['prod_image']['name'])) {
            $imagename = $data['default_image'];
        } else {
            $imgpath = "./assets/images/";
            $image = $imgpath . basename($imagedata['prod_image']['name']);
            $imagename = basename($imagedata['prod_image']['name']);
            move_uploaded_file($imagedata['prod_image']['tmp_name'], $image);
        }

        if (!empty($data['is_active']) && $data['is_active']) {
            $active = 1;
        } else {
            $active = 0;
        }



        $stmt = $this->connect()->prepare("UPDATE products SET name = ?, description = ?, image = ?, price = ?, active = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([
            htmlspecialchars($data['prod_name']),
            htmlspecialchars($data['prod_desc']),
            htmlspecialchars($imagename),
            htmlspecialchars($data['prod_price']),
            $active,
            $pid
        ]);

        header("Location: adminpanel.php");
        exit();
    }

    public function addNewProduct($data, $imagedata)
    {
        if (isset($data['active'])) {
            $active = 1;
        } else {
            $active = 0;
        }

        $imgpath = "./assets/images/";
        $image = $imgpath . basename($imagedata['image']['name']);
        $imagename = basename($imagedata['image']['name']);
        move_uploaded_file($imagedata['image']['tmp_name'], $image);

        $stmt = $this->connect()->prepare("INSERT INTO products (name, description, image, price, active) VALUES (?,?,?,?,?)");
        $stmt->execute([
            htmlspecialchars($data['name']),
            htmlspecialchars($data['description']),
            $imagename,
            $data['price'],
            $active
        ]);

        header("Location: adminpanel.php");
        exit();
    }

    public function deleteProduct($pid)
    {
        $stmt = $this->connect()->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        header("Location: adminpanel.php");
        exit();
    }

    public function order($data)
    {
        $stmt = $this->connect()->prepare("SELECT * FROM cartitems WHERE uid = ?");
        $stmt->execute([$_SESSION['uid']]);
        $cartitems = $stmt->fetchAll();

        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE uid = ?");
        $stmt->execute([$_SESSION['uid']]);
        $user = $stmt->fetch();

        $payment = $data['payment'];

        if ($payment == "bankwire") {
            $db = $this->connect();
            $stmt = $db->prepare("INSERT INTO orders (uid) VALUES (?)");
            $stmt->execute([$_SESSION['uid']]);
            $oid = $db->lastInsertId();

            $stmt = $this->connect()->prepare("INSERT INTO orderitems (order_id, pid, price, quantity) VALUES (?,?,?,?)");
            foreach ($cartitems as $orderitem) {
                $stmt2 = $this->connect()->prepare("SELECT price FROM products WHERE id = ?");
                $stmt2->execute([$orderitem->pid]);
                $price = $stmt2->fetch();
                $stmt->execute([$oid, $orderitem->pid, $price->price, $orderitem->quantity]);
            }

            $stmt =  $this->connect()->prepare("DELETE FROM cartitems WHERE uid = ?");
            $stmt->execute([$_SESSION['uid']]);

            return true;

        } else if ($payment == "creditcard") {
            $db = $this->connect();
            $stmt = $db->prepare("INSERT INTO orders (uid, is_paid) VALUES (?, 1)");
            $stmt->execute([$_SESSION['uid']]);
            $oid = $db->lastInsertId();

            $stmt = $this->connect()->prepare("INSERT INTO orderitems (order_id, pid, price, quantity) VALUES (?,?,?,?)");
            foreach ($cartitems as $orderitem) {
                $stmt2 = $this->connect()->prepare("SELECT price FROM products WHERE id = ?");
                $stmt2->execute([$orderitem->pid]);
                $price = $stmt2->fetch();
                $stmt->execute([$oid, $orderitem->pid, $price->price, $orderitem->quantity]);
            }

            $stmt =  $this->connect()->prepare("DELETE FROM cartitems WHERE uid = ?");
            $stmt->execute([$_SESSION['uid']]);
            return true;
        }
        
        return false;
    }
}
