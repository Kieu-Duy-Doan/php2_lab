<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Category;
use Rakit\Validation\Validator;

class CategoryController extends Controller
{
    private $categoryModel;
    private $validator;

    public function __construct()
    {
        $this->categoryModel = new Category;
        $this->validator = new Validator();
    }

    public function getAllCategories()
    {
        try {
            $title = 'Danh sách khách hàng';
            $categories = $this->categoryModel->getAll();
            return view('categories.index', compact('title', 'categories'));
        } catch (\Throwable $th) {
            setFlash('error', $th->getMessage());
        }
    }

    public function showDetailCategory($categoryId)
    {
        try {
            $title = "Xem chi tiết";
            $category = $this->categoryModel->getById($categoryId);
            if (!$category) {
                setFlash('msg', "Danh mục số $categoryId không tồn tại!");
                $category = [];
            }
            return view('categories.show', compact('title', 'category'));
        } catch (\Throwable $th) {
            setFlash('error', $th->getMessage());
        }
    }

    public function showCreateView()
    {
        $title = 'Tạo mới danh mục';
        return view('categories.create', compact('title'));
    }

    public function storeCategory()
    {
        try {
            $data = $_POST;

            $rules = [
                'name' => 'required',
            ];

            $errors = $this->validate($this->validator, $data, $rules);

            if (count($errors) == 0) {
                $result = $this->categoryModel->insert($data);

                if ($result > 0) {
                    setFlash('msg', 'Thêm thành công');
                    redirect('categories');
                }
            } else {
                $title = 'Tạo mới danh mục';
                return view('categories.createRepeat', compact('title', 'data', 'errors'));
            }
        } catch (\Throwable $th) {
            setFlash('error', 'Có lỗi xảy ra, vui lòng thử lại' . $th->getMessage());
            redirect('categories');
        }
    }

    public function showEditView($categoryId)
    {
        $title = 'Sửa thông tin danh mục';
        $category = $this->categoryModel->getById($categoryId);
        return view('categories.edit', compact('title', 'category'));
    }

    public function updateCategory()
    {
        $data = $_POST;

        $rules = [
            'name' => 'required',
        ];

        $errors = $this->validate($this->validator, $data, $rules);

        if (count($errors) > 0) {
            $title = 'Sửa thông tin danh mục';
            return view('categories.editCopy', compact('title', 'errors', 'data'));
        }

        $where = [
            'id' => $_POST['id']
        ];

        $result = $this->categoryModel->update($data, $where);

        if ($result > 0) {
            setFlash('msg', 'Sửa thành công');
            redirect('categories');
        }
    }

    public function deleteCategory($categoryId)
    {
        try {

            $where = [
                'id' => $categoryId
            ];

            $result = $this->categoryModel->delete($where);

            if ($result > 0) {
                setFlash('msg', 'Xóa thành công');
            } else {
                setFlash('msg', 'Không tìm thấy danh mục số ' . $categoryId);
            }
            redirect('categories');
        } catch (\Throwable $th) {
            setFlash('error', 'Có lỗi xảy ra' . $th->getMessage());
            redirect('categories');
        }
    }
}
