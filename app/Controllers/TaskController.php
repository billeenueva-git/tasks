<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Task;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class TaskController extends BaseController
{
    public function index()
    {

        $model = model(Task::class);
        $data['tasks'] = $model->orderBy('id','DESC')->findAll();

        //$this->orderBy('column_name', 'DESC')->findAll()
        return view('tasks/index', $data);

    }

    public function create()
    {
        return view('tasks/create');
    }

    public function store()
    {
        $model = new Task();


        // Validate input
        $rules = [
            'title' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return view('tasks/create', [
                'validation' => $this->validator
            ]);
        }

        // Prepare data
        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => 'Pending',
        ];

        // Save to database
        if ($model->save($data)) {
            session()->setFlashdata('success', 'Task created successfully!');
                 return redirect()->to('/tasks');
        } else {
            return view('tasks/create', [
                'error' => 'Failed to save task.',
                'validation' => $this->validator
            ]);
        }
    }

    public function edit($id = null)
    {
        $model = model(Task::class);
        $data['task'] = $model->find($id);


        if (empty($data['task'])) {
            throw new PageNotFoundException('Task not found');
        }

        return view('tasks/edit', $data);
    }

    public function update($id = null)
    {
        $model = model(Task::class);

        log_message('debug', 'Update method called for ID: ' . $id);
        log_message('debug', 'Request method: ' . $this->request->getMethod());
        log_message('debug', 'Request headers: ' . json_encode($this->request->getHeaders()));

        if ($this->request->getMethod() === 'POST') {
            log_message('debug', 'POST data: ' . json_encode($this->request->getPost()));

            if ($this->validate([
                'title' => 'required|min_length[3]|max_length[100]',
                'description' => 'max_length[500]',
                'status' => 'required|in_list[pending,completed]',
            ])) {
                $data = [
                    'title' => $this->request->getPost('title'),
                    'description' => $this->request->getPost('description'),
                    'status' => $this->request->getPost('status'),
                ];

                log_message('debug', 'Attempting to update task with data: ' . json_encode($data));

                $result = $model->update($id, $data);

                log_message('debug', 'Update result: ' . ($result ? 'Success' : 'Failed'));


                return redirect()->to('/tasks');

            } else {
                log_message('error', 'Validation errors: ' . json_encode($this->validator->getErrors()));
            }
        } else {
            log_message('error', 'Not a POST request. Method: ' . $this->request->getMethod());
        }

        $data['task'] = $model->find($id);
        if (empty($data['task'])) {
            log_message('error', 'Task not found for ID: ' . $id);
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Task not found');
        }

        return view('tasks/edit', $data);
    }


    public function delete($id = null)
    {
        $model = new Task();

        if($model->find($id)){
            $model->delete($id); // Deletes the record with the matching primary key
            session()->setFlashdata('success', 'Task deleted successfully!');
        } else {
            session()->setFlashdata('error', 'Task not found or already deleted.');
        }

        // Redirect or display success message
        return redirect()->to( '/tasks');
    }


}
