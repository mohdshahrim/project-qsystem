<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\Fragment\SiteModel;
use App\Models\Fragment\PCModel;
use App\Models\FragmentLayout\LayoutModel;

class FragmentLayout extends BaseController
{
    public function index()
    {
        $layoutModel = new LayoutModel();

        $layouts = $layoutModel->select('layout.id, layout.layout_name, layout.site_id, layout.created_at, layout.updated_at, layout.deleted_at, site.site_id AS sitecode')
            ->join('site','site.id = layout.site_id', 'left')
            ->findAll();

        $data = [
            'layouts' => $layouts,
        ];

        $header = ['navbar'=>"layout",];
        return view('fragment-layout/header', $header)
            .view('fragment-layout/index', $data)
            .view('components/footer');
    }

    public function pageLayoutNew()
    {
        $siteModel = new SiteModel();

        $data = [
            'sites' => $siteModel->limit(-1,1)->findAll(),
        ];

        $header = ['navbar'=>"layout",];
        return view('fragment-layout/header', $header)
            .view('fragment-layout/layout-new', $data)
            .view('components/footer');
    }

    public function postLayoutCreate()
    {
        if ($this->request->getMethod() === 'POST' && $this->validate([
            'site_id' => 'required',
        ]))
        {
            $layoutModel = new LayoutModel();

            $data = [
                'site_id' => $this->request->getPost('site_id'),
                'layout_name' => $this->request->getPost('layout_name'),
            ];

            $layoutModel->insert($data);
            $id = $layoutModel->getInsertID();

            $message = [
                'title' => "Success!",
                'message' => "New layout created successfully",
                'link' => "/fragment/layout",
            ];

            $header = ['navbar'=>"layout",];
            return view('fragment/header', $header)
                .view('components/message', $message)
                .view('components/footer');
        }
    }

    public function pageLayoutRead($id)
    {
        $layoutModel = new LayoutModel();
        $siteModel = new SiteModel();

        $data = [
            'layout' => $layoutModel->find($id),
            'sites' => $siteModel->limit(-1,1)->findAll(),
        ];

        $header = ['navbar'=>"layout",];
        return view('fragment-layout/header', $header)
            .view('fragment-layout/layout-read', $data)
            .view('components/footer');
    }

    public function pageLayoutDelete($id)
    {
        $layoutModel = new LayoutModel();

        if (!$layoutModel->delete($id, true)) {
            $message = [
                'title' => "Error!",
                'message' => "Failed to delete layout",
                'link' => "/fragment/layout/".$id,
            ];
        } else {
            $message = [
                'title' => "Success!",
                'message' => "Layout ${id} deleted successfully",
                'link' => "/fragment/layout",
            ];
        }

        $header = ['navbar'=>"layout",];
        return view('fragment/header', $header)
            .view('components/message', $message)
            .view('components/footer');
    }

    // only for updating details, not for updating floor
    public function postLayoutUpdate()
    {
        if ($this->request->getMethod() === 'POST' && $this->validate([
            'id' => 'required',
        ]))
        {
            $layoutModel = new LayoutModel();
            $id = $this->request->getPost('id');

            $data = [
                'layout_name' => $this->request->getPost('layout_name'),
                'site_id' => $this->request->getPost('site_id'),
            ];

            $session = session();
            if (!$layoutModel->update($id, $data)) {
                $session->setFlashdata('message', "Error: failed to update layout");
            } else {
                $session->setFlashdata('message', "Success: layout updated");
            }

            return redirect()->to('/fragment/layout/'.$id);
        }
    }

    public function pageLayoutFloor($id)
    {
        $layoutModel = new LayoutModel();
        $pcModel = new PCModel();
        $siteModel = new SiteModel();

        $data = [
            'layout' => $layoutModel->find($id),
            'sites' => $siteModel->limit(-1,1)->findAll(),
            'pcs' => $pcModel->limit(-1,1)->findAll(),
        ];

        $header = ['navbar'=>"layout",];
        return view('fragment-layout/header', $header)
            .view('fragment-layout/layout-floor', $data)
            .view('components/footer');
    }
}
