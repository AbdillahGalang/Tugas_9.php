<?php
class User {
    public $username;

    public function setUsername($username) {
        $this->username = $username;
    }

    public function getUsername() {
        return "Username: " . $this->username;
    }
}

$user1 = new User();
$user1->setUsername("admin_gemini");
echo $user1->getUsername() . "<br>";
?>