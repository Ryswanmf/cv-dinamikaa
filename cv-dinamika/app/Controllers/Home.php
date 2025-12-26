<?php

namespace App\Controllers;

use App\Models\SiteSettingModel;
use App\Models\ProjectModel;

class Home extends BaseController
{
    protected $siteSettings;
    protected $projectModel;

    public function __construct()
    {
        $settingModel = new SiteSettingModel();
        $this->projectModel = new ProjectModel();
        
        $settingsData = $settingModel->findAll();
        
        // Convert to associative array [key_name => value]
        $this->siteSettings = [];
        foreach ($settingsData as $row) {
            $this->siteSettings[$row['key_name']] = $row['value'];
        }
    }

    public function index(): string
    {
        $data = [
            'settings' => $this->siteSettings,
            'recent_projects' => $this->projectModel->orderBy('id', 'DESC')->findAll(6)
        ];
        return view('landing-page/index', $data);
    }

    public function about(): string
    {
        return view('landing-page/tentang-kami/index', ['settings' => $this->siteSettings]);
    }

    public function contact(): string
    {
        return view('landing-page/kontak/index', ['settings' => $this->siteSettings]);
    }

    public function portfolio(): string
    {
        $data = [
            'settings' => $this->siteSettings,
            'projects' => $this->projectModel->findAll()
        ];
        return view('landing-page/portofolio/index', $data);
    }

    public function products(): string
    {
        return view('landing-page/produk/index', ['settings' => $this->siteSettings]);
    }

    public function productDetail(): string
    {
        return view('landing-page/produk/detail', ['settings' => $this->siteSettings]);
    }

    public function blog(): string
    {
        return view('landing-page/blog/index', ['settings' => $this->siteSettings]);
    }

    public function blogDetail(): string
    {
        return view('landing-page/blog/detail', ['settings' => $this->siteSettings]);
    }
}
