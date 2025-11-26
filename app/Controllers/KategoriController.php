<?php namespace App\Controllers;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    public function list() // GET /kategori
    {
        $data = $this->model->findAll();
        return $this->successResponse("Daftar kategori ditemukan", $data);
    }

    public function detail($id = null) // GET /kategori/{id}
    {
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failResponse("Kategori tidak ditemukan", 404);
        }
        return $this->successResponse("Detail kategori", $data);
    }

    public function create() // POST /kategori
    {
        $data = $this->request->getJSON();
        if (!isset($data->nama_kategori)) {
            return $this->failResponse("Nama kategori diperlukan", 400);
        }
        try {
            $newId = $this->model->insert((array) $data);
            $newData = $this->model->find($newId);
            return $this->successResponse("Kategori berhasil dibuat", $newData, 201);
        } catch (\Exception $e) {
             if(strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return $this->failResponse("Nama kategori sudah ada", 400);
            }
            return $this->failResponse("Gagal membuat kategori: " . $e->getMessage(), 500);
        }
    }

    public function update($id = null) // PUT /kategori/{id}
    {
        $data = $this->request->getJSON();
        if (!$this->model->find($id)) {
            return $this->failResponse("Kategori tidak ditemukan", 404);
        }
        try {
            $this->model->update($id, (array) $data);
            $updatedData = $this->model->find($id);
            return $this->successResponse("Kategori berhasil diperbarui", $updatedData);
        } catch (\Exception $e) {
            return $this->failResponse("Gagal memperbarui: " . $e->getMessage(), 500);
        }
    }

    public function delete($id = null) // DELETE /kategori/{id}
    {
        if (!$this->model->find($id)) {
            return $this->failResponse("Kategori tidak ditemukan", 404);
        }
        try {
            $this->model->delete($id);
            return $this->successResponse("Kategori berhasil dihapus");
        } catch (\Exception $e) {
            return $this->failResponse("Gagal menghapus: " . $e->getMessage(), 500);
        }
    }
}