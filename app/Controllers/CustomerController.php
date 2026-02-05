<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Category;
use App\Models\Customer;
use Rakit\Validation\Validator;

class CustomerController extends Controller
{
    private $customerModel;
    private $categoryModel;
    private $validator;

    public function __construct()
    {
        $this->customerModel = new Customer();
        $this->categoryModel = new Category();
        $this->validator = new Validator();
    }

    public function getAllCustomers()
    {
        try {
            $title = 'Danh sách khách hàng';
            $customers = $this->customerModel->getAll();
            return view('customers.index', compact('title', 'customers'));
        } catch (\Throwable $th) {
            setFlash('error', $th->getMessage());
        }
    }

    public function getCustomerById($customerId)
    {
        try {
            $title = "Xem chi tiết";
            $customer = $this->customerModel->getById($customerId);
            if (!$customer) {
                setFlash('msg', "Khách hàng số $customerId không tồn tại!");
                $customer = [];
            }
            return view('customers.show', compact('title', 'customer'));
        } catch (\Throwable $th) {
            setFlash('error', $th->getMessage());
        }
    }

    public function showCreateView()
    {
        $title = 'Tạo mới khách hàng';
        $categories = $this->categoryModel->getAll();
        return view('customers.create', compact('title', 'categories'));
    }

    public function storeCustomer()
    {
        try {
            $data = $_POST + $_FILES;
            $categories = $this->categoryModel->getAll();
            $rules = [
                'name' => 'required',
                'birth' => 'required',
                'category_id' => 'required',
                'status' => 'required',
                'email' => 'required|email',
                'phoneNumber' => 'required|numeric|digits:10',
            ];

            $errors = $this->validate($this->validator, $data, $rules);

            // debug($data['name']);

            if (count($errors) == 0) {
                if (is_upload('img')) {
                    $data['img'] = $this->uploadFile($_FILES['img'], 'customers');
                } else {
                    $data['img'] = null;
                }

                $result = $this->customerModel->insert($data);

                if ($result > 0) {
                    setFlash('msg', 'Thêm thành công');
                    redirect('customers');
                }
            } else {
                $title = 'Tạo mới khách hàng';

                return view('customers.createRepeat', compact('title', 'data', 'errors', 'categories'));
            }
        } catch (\Throwable $th) {
            setFlash('error', 'Có lỗi xảy ra, vui lòng thử lại' . $th->getMessage());
            redirect('customers');
        }
    }

    public function showEditView($customerId)
    {
        $title = 'Sửa thông tin khách hàng';
        $customer = $this->customerModel->getById($customerId);
        return view('customers.edit', compact('title', 'customer'));
    }

    public function updateCustomer()
    {
        $data = $_POST + $_FILES;

        $customer = $this->customerModel->getById($_POST['id']);

        $rules = [
            'name' => 'required',
            'birth' => 'required',
            'category_id' => 'required',
            'status' => 'required',
            'email' => 'required|email',
            'phoneNumber' => 'required|numeric|digits:10',
        ];

        $errors = $this->validate($this->validator, $data, $rules);

        // debug(isset($errors['phoneNumber']));

        if (count($errors) > 0) {
            $title = 'Sửa thông tin khách hàng';
            return view('customers.editCopy', compact('title', 'errors', 'data'));
        }

        if (is_upload('img')) {
            $this->removeFile($customer['img']);
            $data['img'] = $this->uploadFile($_FILES['img'], 'customers');
        } else {
            $data['img'] = $customer['img'];
        }

        $dataCustomer = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'phoneNumber' => $_POST['phoneNumber'],
            'birth' => $_POST['birth'],
            'category_id' => $_POST['category_id'],
            'status' => $_POST['status'],
            'img' => $data['img']
        ];

        $where = [
            'id' => $_POST['id']
        ];

        $result = $this->customerModel->update($dataCustomer, $where);

        if ($result > 0) {
            setFlash('msg', 'Sửa thành công');
            redirect('customers');
        }
    }

    public function deleteCustomer($customerId)
    {
        try {
            $customer = $this->customerModel->getById($customerId);

            $this->removeFile($customer['img']);

            $where = [
                'id' => $customerId
            ];

            $result = $this->customerModel->delete($where);

            if ($result > 0) {
                setFlash('msg', 'Xóa thành công');
                redirect('customers');
            }
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }
}
