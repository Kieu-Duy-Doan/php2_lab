<?php

namespace App;

class Controller
{
    public function validate($validator, $data, $rules)
    {
        $validation = $validator->make($data, $rules);

        $validation->setMessages([
            'name:required' => ':attribute là trường bắt buộc',
            'email:required' => ':attribute là trường bắt buộc',
            'birth:required' => ':attribute là trường bắt buộc',
            'category_id:required' => ':attribute là trường bắt buộc',
            'status:required' => ':attribute là trường bắt buộc',
            'phoneNumber:required' => ':attribute là trường bắt buộc',
            'email:email' => 'email không hợp lệ, vui lòng nhập lại',
            'phoneNumber:numeric' => ':attribute phải là số',
            'phoneNumber:digits' => ':attribute chỉ bao gồm 10 ký tự'
        ]);

        // then validate
        $validation->validate();

        if ($validation->fails()) {
            return $validation->errors()->firstOfAll();
        }

        return [];
    }

    public function logError($message)
    {
        $date = date('d-m-Y');

        $message = date('d-m-Y H:i:s') . ' - ' . $message . PHP_EOL;

        // Type: 3 - Ghi vào file
        error_log($message, 3, "storage/logs/$date.log");
    }

    public function uploadFile(array $file, $folder = null)
    {
        // Thông tin về file
        $fileTmpPath = $file['tmp_name']; // Đường dẫn tạm thời của file
        $fileName = time() . '-' . $file['name']; // Tên file chống trùng bằng timestamp
        $uploadDir = 'storage/uploads/' . $folder . '/';

        // Tạo thư mục nếu chưa tồn tại
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Đường dẫn đầy đủ để lưu file
        $destPath = $uploadDir . $fileName;

        // Di chuyển file từ thư mục tạm thời đến thư mục đích
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            return $destPath;
        }

        throw new \Exception('Lỗi upload file!');
    }

    public function removeFile($path)
    {
        if (file_exists($path)) {
            unlink($path);
        }
    }
}
