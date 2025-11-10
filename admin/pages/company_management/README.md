# Quản lý Công ty - Admin Panel

## Tổng quan
Tính năng quản lý công ty cho phép admin xem, chỉnh sửa, duyệt và quản lý các công ty trong hệ thống tuyển dụng.

## Tính năng chính

### 1. Xem danh sách công ty
- Hiển thị tất cả công ty với thông tin cơ bản
- Phân loại theo trạng thái: Hoạt động, Chờ duyệt, Đã xóa
- Tìm kiếm và sắp xếp theo nhiều tiêu chí
- Thống kê nhanh về số lượng công ty

### 2. Xem chi tiết công ty
- Thông tin đầy đủ về công ty (tên, email, địa chỉ, website, v.v.)
- Thông tin người đại diện
- Logo và banner công ty
- Thống kê tin tuyển dụng và ứng tuyển
- Danh sách tin tuyển dụng gần đây

### 3. Chỉnh sửa công ty
- Cập nhật thông tin cơ bản
- Upload logo và banner mới
- Thay đổi trạng thái công ty
- Validation đầy đủ cho dữ liệu nhập

### 4. Duyệt công ty
- Duyệt các công ty đang chờ phê duyệt
- Từ chối công ty không đạt yêu cầu
- Gửi thông báo cho nhà tuyển dụng

### 5. Xóa công ty (Soft delete)
- Ẩn công ty khỏi hệ thống mà không xóa dữ liệu
- Có thể khôi phục lại sau
- Bảo toàn dữ liệu lịch sử

## Cấu trúc file

```
admin/
├── company_management.php              # File redirect
├── controllers/
│   └── company_management_logic.php   # Logic xử lý
├── views/
│   └── company_management_content.php # Giao diện chính
├── pages/
│   └── company_management/
│       ├── index.php                  # Trang chính
│       ├── get_company_details.php    # AJAX chi tiết
│       └── get_company_edit_form.php  # AJAX form chỉnh sửa
└── assets/
    ├── css/
    │   └── admin.css                 # CSS tùy chỉnh
    └── js/
        └── admin.js                  # JavaScript tùy chỉnh
```

## Cách sử dụng

### Truy cập
1. Đăng nhập vào admin panel
2. Chọn "Quản lý Công ty" từ sidebar
3. Sử dụng các chức năng theo nhu cầu

### Duyệt công ty mới
1. Xem danh sách công ty có trạng thái "Chờ duyệt"
2. Nhấn nút "Duyệt" (✓) hoặc "Từ chối" (✗)
3. Xác nhận hành động trong modal

### Chỉnh sửa thông tin
1. Nhấn nút "Sửa" (✏️) của công ty cần chỉnh sửa
2. Cập nhật thông tin trong form
3. Upload logo/banner nếu cần (tối đa 5MB, định dạng JPG/PNG/GIF)
4. Nhấn "Cập nhật" để lưu thay đổi

### Xóa công ty
1. Nhấn nút "Xóa" (🗑️) của công ty
2. Xác nhận hành động trong modal
3. Công ty sẽ bị ẩn nhưng có thể khôi phục

### Khôi phục công ty
1. Chọn "Xem đã xóa" để xem danh sách công ty đã xóa
2. Nhấn nút "Khôi phục" (↻) của công ty cần khôi phục
3. Xác nhận hành động trong modal

## Lưu ý kỹ thuật

### Upload file
- Logo và banner được lưu trong thư mục `uploads/company/`
- Kích thước tối đa: 5MB
- Định dạng hỗ trợ: JPG, PNG, GIF, WebP
- Tự động resize và optimize

### Bảo mật
- Kiểm tra quyền admin trước mọi thao tác
- Validate dữ liệu đầu vào
- Sanitize HTML để tránh XSS
- Sử dụng prepared statements cho database queries

### Database
Sử dụng các bảng:
- `cong_tys`: Thông tin công ty
- `nha_tuyen_dungs`: Thông tin người đại diện
- `tin_td`: Tin tuyển dụng
- `ung_tuyens`: Ứng tuyển

### AJAX
- Load chi tiết công ty không cần reload trang
- Load form chỉnh sửa động
- Cập nhật real-time

## Troubleshooting

### Không thể upload file
- Kiểm tra quyền ghi thư mục `uploads/company/`
- Kiểm tra kích thước và định dạng file
- Xem log lỗi trong console browser

### Không thể lưu thay đổi
- Kiểm tra kết nối database
- Xem log lỗi PHP
- Kiểm tra validation dữ liệu

### Modal không hiển thị
- Kiểm tra Bootstrap JS đã load
- Kiểm tra ID modal chính xác
- Xem console browser có lỗi JS

## Phát triển thêm

### Tính năng có thể thêm
- Export danh sách công ty ra Excel
- Gửi email thông báo cho công ty
- Phê duyệt hàng loạt
- Lọc nâng cao theo ngành nghề, khu vực
- Thống kê chi tiết hơn
- API để tích hợp với hệ thống khác