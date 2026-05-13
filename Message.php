<?php
    class Message {
        // Propiedades
        private $subject;
        private $textMessage;

        // Metodo para sanitizar datos
        private function sanitizeData($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        // Constructor
        public function __construct($subject, $textMessage) {
            $this->subject = $this->sanitizeData($subject);
            $this->textMessage = $this->sanitizeData($textMessage);
        }

        public function setSubject($subject) {
            $this->subject = $this->sanitizeData($subject);
        }

        public function setTextMessage($textMessage) {
            $this->textMessage = $this->sanitizeData($textMessage);
        }

        public function getSubject() {
            return $this->subject;
        }

        public function getTextMessage() {
            return $this->textMessage;
        }

        // Metodo
        public function showInfo() {
            return "Asunto: $this->subject <br> Texto mensaje: $this->textMessage";
        }

    }
?>