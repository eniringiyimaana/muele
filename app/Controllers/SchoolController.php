<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class SchoolController extends Controller
{
    private string $module = 'schools';
    private string $table = 'schools';
    private string $title = 'Schools';
    private array $listFields = ['name' => 'Name', 'code' => 'Code', 'city' => 'City', 'status' => 'Status', 'subscription_plan' => 'Plan'];
    private array $formFields = ['name' => ['label' => 'School Name', 'type' => 'text', 'required' => true], 'code' => ['label' => 'Code', 'type' => 'text', 'required' => true], 'address' => ['label' => 'Address', 'type' => 'textarea'], 'city' => ['label' => 'City', 'type' => 'text'], 'country' => ['label' => 'Country', 'type' => 'text'], 'phone' => ['label' => 'Phone', 'type' => 'text'], 'email' => ['label' => 'Email', 'type' => 'email'], 'motto' => ['label' => 'Motto', 'type' => 'text'], 'theme_color' => ['label' => 'Theme Color', 'type' => 'text'], 'academic_year' => ['label' => 'Academic Year', 'type' => 'text'], 'subscription_plan' => ['label' => 'Plan', 'type' => 'select', 'options' => ['free' => 'Free', 'basic' => 'Basic', 'premium' => 'Premium', 'enterprise' => 'Enterprise']], 'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'suspended' => 'Suspended', 'inactive' => 'Inactive']]];
    private array $showFields = ['name' => 'Name', 'code' => 'Code', 'address' => 'Address', 'city' => 'City', 'country' => 'Country', 'phone' => 'Phone', 'email' => 'Email', 'motto' => 'Motto', 'theme_color' => 'Theme Color', 'academic_year' => 'Academic Year', 'subscription_plan' => 'Plan', 'status' => 'Status'];

    public function index(): void
    {
        $this->requireAuth();
        $auth = Auth::instance();
        $items = Database::fetchAll("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT 100");
        $this->view('crud/index', ['title' => $this->title . ' - ' . config('APP_NAME'), 'module' => $this->module, 'items' => $items, 'fields' => $this->listFields, 'createRoute' => '/' . $this->module . '/create', 'showRoute' => '/' . $this->module, 'editRoute' => '/' . $this->module, 'deleteRoute' => '/' . $this->module, 'stats' => ['total' => count($items)]]);
    }

    public function create(array $params = []): void
    {
        $this->requireAuth();
        $this->view('crud/form', ['title' => 'Create ' . $this->title . ' - ' . config('APP_NAME'), 'module' => $this->module, 'fields' => $this->formFields, 'item' => [], 'action' => '/' . $this->module, 'method' => 'POST']);
    }

    public function store(array $params = []): void
    {
        $this->requireAuth();
        $auth = Auth::instance();
        $data = [];
        foreach ($this->formFields as $name => $cfg) {
            $type = $cfg['type'] ?? 'text';
            if ($type === 'checkbox') { $data[$name] = $this->request->input($name, 0) ? 1 : 0; }
            else { $val = $this->request->input($name); if ($val !== null && $val !== '') { $data[$name] = $val; } }
        }
        try {
            if (empty($data)) { Session::flash('error', 'No data to save.'); $this->redirect($this->module); return; }
            Database::insert($this->table, $data);
            Session::flash('success', $this->title . ' created successfully.');
        } catch (\Exception $e) { Session::flash('error', 'Error: ' . $e->getMessage()); }
        $this->redirect($this->module);
    }

    public function show(array $params): void
    {
        $this->requireAuth();
        $id = (int)($params['id'] ?? 0);
        $item = Database::fetch("SELECT * FROM {$this->table} WHERE id = :id", [':id' => $id]);
        if (!$item) { Session::flash('error', 'Record not found.'); $this->redirect($this->module); return; }
        $this->view('crud/show', ['title' => $this->title . ' Details - ' . config('APP_NAME'), 'module' => $this->module, 'item' => $item, 'fields' => $this->showFields, 'editRoute' => '/' . $this->module]);
    }

    public function edit(array $params): void
    {
        $this->requireAuth();
        $id = (int)($params['id'] ?? 0);
        $item = Database::fetch("SELECT * FROM {$this->table} WHERE id = :id", [':id' => $id]);
        if (!$item) { Session::flash('error', 'Record not found.'); $this->redirect($this->module); return; }
        $this->view('crud/form', ['title' => 'Edit ' . $this->title . ' - ' . config('APP_NAME'), 'module' => $this->module, 'fields' => $this->formFields, 'item' => $item, 'action' => '/' . $this->module . '/' . $id, 'method' => 'PUT']);
    }

    public function update(array $params): void
    {
        $this->requireAuth();
        $id = (int)($params['id'] ?? 0);
        $data = [];
        foreach ($this->formFields as $name => $cfg) {
            $type = $cfg['type'] ?? 'text';
            if ($type === 'checkbox') { $data[$name] = $this->request->input($name, 0) ? 1 : 0; }
            else { $val = $this->request->input($name); if ($val !== null) { $data[$name] = $val; } }
        }
        try { Database::update($this->table, $data, 'id = :id', [':id' => $id]); Session::flash('success', $this->title . ' updated successfully.'); }
        catch (\Exception $e) { Session::flash('error', 'Error: ' . $e->getMessage()); }
        $this->redirect($this->module);
    }

    public function delete(array $params): void
    {
        $this->requireAuth();
        $id = (int)($params['id'] ?? 0);
        try { Database::delete($this->table, 'id = :id', [':id' => $id]); Session::flash('success', $this->title . ' deleted successfully.'); }
        catch (\Exception $e) { Session::flash('error', 'Error: ' . $e->getMessage()); }
        $this->redirect($this->module);
    }

    public function toggleStatus(array $params): void
    {
        $this->requireAuth();
        $id = (int)($params['id'] ?? 0);
        $item = Database::fetch("SELECT status FROM {$this->table} WHERE id = :id", [':id' => $id]);
        if ($item) { $newStatus = ($item['status'] === 'active') ? 'inactive' : 'active'; Database::update($this->table, ['status' => $newStatus], 'id = :id', [':id' => $id]); Session::flash('success', 'Status updated.'); }
        else { Session::flash('error', 'Record not found.'); }
        $this->redirect($this->module);
    }
}