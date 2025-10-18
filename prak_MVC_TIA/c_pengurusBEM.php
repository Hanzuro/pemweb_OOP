// c_pengurusBEM.php
<?php
require_once 'pengurusBEM.php';

class c_pengurusBEM {
    private $model;

    public function __construct() {
        $this->model = new pengurusBEM();
    }

    public function insert($data) {
        $this->model->setAttributes($data);
        $this->model->setJabatan($data['jabatan']);
        return $this->model->insert();
    }

    public function update($id, $data) {
        $this->model->setAttributes($data);
        $this->model->setJabatan($data['jabatan']);
        return $this->model->update($id);
    }

    public function delete($id) {
        return $this->model->delete($id);
    }

}