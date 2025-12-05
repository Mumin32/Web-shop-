<?php
include_once "Database.php";
class User extends Database
{
    public function signup($uname, $email, $pw)
    {
        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$uname, $email]);

        if ($stmt->rowCount() == 0) {
            $pw_hash = password_hash($pw, PASSWORD_DEFAULT);
            $uid = $this->generateUID();
            $stmt = $this->connect()->prepare("INSERT INTO users (uid, username, email, password) VALUES (?,?,?,?)");
            $stmt->execute([$uid, $uname, $email, $pw_hash]);
            header("Location: login.php");
            exit();
        }
    }

    private function generateUID()
    {
        $uid = uniqid();
        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE uid = ?");
        $stmt->execute([$uid]);

        if ($stmt->rowCount() == 0) {
            return $uid;
        } else {
            return $this->generateUID();
        }
    }


    public function login($lname, $pw)
    {
        $stmt = $this->connect()->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$lname, $lname]);

        if ($stmt->rowCount() > 0) {
            $result = $stmt->fetch();
            if (password_verify($pw, $result->password)) {
                $_SESSION['loggedin'] = true;
                $_SESSION['uid'] = $result->uid;
                $_SESSION['uname'] = $result->username;
                $_SESSION['role'] = $result->role;
                return true;
            }
            return false;
        }
        return false;
    }

    public function getAddresses(){
        $stmt = $this->connect()->prepare("SELECT delivery_address, billing_address FROM users WHERE uid = ?");
        $stmt->execute([$_SESSION['uid']]);
        return $stmt->fetch();
    }
}
