<?php
require_once __DIR__ . '/../models/serviceRequest.php';

class HomeController {
    public function index() {
        $serviceModel = new ServiceRequest();
        $services = $serviceModel->getActiveServices(6); // máximo 6 servicios activos
        require __DIR__ . '/../views/home/index.php';
    }
}