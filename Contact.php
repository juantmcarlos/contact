<?php
    class Contact {
        // Propiedades
        private $name;
        private $email;

        // Metodo para sanitizar datos
        private function sanitizeData($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        // Constructor
        public function __construct($name, $email) {
            $this->name = $this->sanitizeData($name);
            $this->email = $this->sanitizeData($email);
        }

        public function setName($name) {
            $this->name = $this->sanitizeData($name);
        }

        public function setEmail($email) {
            $this->email = $this->sanitizeData($email);
        }

        public function getName() {
            return $this->name;
        }

        public function getEmail() {
            return $this->email;
        }

        // Metodo
        public function showInfo() {
            return "Nombre: $this->name <br> Email: $this->email";
        }

    }
?>