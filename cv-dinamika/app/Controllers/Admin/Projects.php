<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel;

class Projects extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Proyek',
            'page_title' => 'Kelola Proyek',
            'projects' => $this->projectModel->findAll()
        ];

        return view('admin/projects/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Proyek',
            'page_title' => 'Tambah Proyek Baru'
        ];
        return view('admin/projects/create', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'title' => 'required',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $fileName = $file->getRandomName();
        $file->move('uploads/projects', $fileName);

        $this->projectModel->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'client_name' => $this->request->getPost('client_name'),
            'image' => $fileName,
            'completed_date' => $this->request->getPost('completed_date') ?: null
        ]);

        return redirect()->to('/admin/projects')->with('success', 'Proyek berhasil ditambahkan');
    }

    public function edit($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return redirect()->to('/admin/projects');

        $data = [
            'title' => 'Edit Proyek',
            'page_title' => 'Edit Proyek',
            'project' => $project
        ];
        return view('admin/projects/edit', $data);
    }

    public function update($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return redirect()->to('/admin/projects');

        $rules = [
            'title' => 'required',
        ];

        // Validasi gambar hanya jika ada upload baru
        if ($this->request->getFile('image')->isValid()) {
             $rules['image'] = 'max_size[image,2048]|is_image[image]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'client_name' => $this->request->getPost('client_name'),
            'completed_date' => $this->request->getPost('completed_date') ?: null
        ];

        $file = $this->request->getFile('image');
        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/projects', $fileName);
            $data['image'] = $fileName;
            
            // Optional: Hapus gambar lama
            // if (file_exists('uploads/projects/' . $project['image'])) {
            //     unlink('uploads/projects/' . $project['image']);
            // }
        }

        $this->projectModel->save($data);
        return redirect()->to('/admin/projects')->with('success', 'Proyek berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->projectModel->delete($id);
        return redirect()->to('/admin/projects')->with('success', 'Proyek dihapus');
    }
}
