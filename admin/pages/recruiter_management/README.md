# Quản lý Nhà tuyển dụng - Admin Panel

## Tổng quan
Tính năng quản lý nhà tuyển dụng cho phép admin xem, chỉnh sửa thông tin, liên kết với công ty, và quản lý trạng thái tài khoản của các nhà tuyển dụng trong hệ thống.

## Tính năng chính

### 1. Danh sách nhà tuyển dụng
- Hiển thị tất cả nhà tuyển dụng với thông tin cơ bản
- Liên kết với công ty tương ứng
- Thống kê tin tuyển dụng và ứng viên
- Bộ lọc theo công ty và trạng thái

### 2. Liên kết với công ty
- Liên kết nhà tuyển dụng với công ty thật
- Đảm bảo tính xác thực của người đăng tin
- Xác thực quyền đăng tin tuyển dụng
- Hủy liên kết khi cần thiết

### 3. Cập nhật thông tin
- Email công việc (bắt buộc)
- Chức danh/vị trí trong công ty
- Số điện thoại liên hệ
- Thông tin cá nhân

### 4. Quản lý tài khoản
- Khóa/mở khóa tài khoản
- Xóa mềm nhà tuyển dụng
- Khôi phục tài khoản đã xóa
- Theo dõi trạng thái hoạt động

## Cấu trúc file

```
admin/
├── recruiter_management.php (redirect)
├── controllers/recruiter_management_logic.php
├── views/recruiter_management_content.php
├── pages/recruiter_management/
│   ├── index.php
│   ├── get_recruiter_details.php
│   ├── get_recruiter_edit_form.php
│   ├── README.md
│   └── test.php
└── assets/
    ├── css/admin.css
    └── js/admin.js
```

## Cách sử dụng

### Truy cập
1. Đăng nhập vào admin panel
2. Chọn "Quản lý Nhà tuyển dụng" từ sidebar
3. Sử dụng bộ lọc để tìm kiếm nhà tuyển dụng cụ thể

### Liên kết với công ty
1. Tìm nhà tuyển dụng chưa liên kết (có badge "Chưa liên kết")
2. Nhấn "Sửa" để chỉnh sửa thông tin
3. Chọn công ty từ dropdown
4. Lưu thay đổi

### Cập nhật thông tin
1. Nhấn nút "Sửa" của nhà tuyển dụng
2. Cập nhật email, chức vụ, số điện thoại
3. Đảm bảo thông tin chính xác để xác thực

### Quản lý tài khoản
- **Khóa tài khoản**: Ngăn đăng nhập và quản lý tin
- **Mở khóa**: Cho phép hoạt động trở lại
- **Xóa**: Ẩn khỏi hệ thống (có thể khôi phục)
- **Khôi phục**: Đưa trở lại danh sách hoạt động

## Quy trình xác thực

### 1. Đăng ký tài khoản
- Ứng viên tạo tài khoản với role "Nhà tuyển dụng"
- Chưa được liên kết với công ty nào

### 2. Xác thực thông tin
- Admin kiểm tra thông tin cá nhân
- Liên kết với công ty thật
- Cập nhật chức vụ và thông tin liên hệ

### 3. Cấp quyền đăng tin
- Sau khi liên kết công ty thành công
- Nhà tuyển dụng có thể đăng tin cho công ty đó
- Đảm bảo tính xác thực của tin tuyển dụng

### 4. Giám sát hoạt động
- Theo dõi số lượng tin đăng
- Quản lý ứng viên ứng tuyển
- Khóa tài khoản nếu vi phạm

## Lưu ý kỹ thuật

### Bảo mật
- Kiểm tra quyền admin trước mọi thao tác
- Validate email và dữ liệu đầu vào
- Sử dụng prepared statements
- Soft delete để bảo toàn dữ liệu

### Database
Sử dụng các bảng:
- `nha_tuyen_dungs`: Thông tin nhà tuyển dụng
- `cong_tys`: Thông tin công ty
- `tin_td`: Tin tuyển dụng
- `ung_tuyens`: Ứng tuyển

### AJAX
- Load chi tiết nhà tuyển dụng không reload
- Load form chỉnh sửa động
- Cập nhật trạng thái real-time

## Troubleshooting

### Không thể liên kết công ty
- Kiểm tra công ty có trạng thái "active"
- Công ty chưa bị xóa (xoa_luc IS NULL)
- Refresh trang và thử lại

### Email bị trùng
- Kiểm tra email đã tồn tại cho nhà tuyển dụng khác
- Sử dụng email công ty hoặc email cá nhân khác

### Không thể khóa tài khoản
- Kiểm tra trạng thái hiện tại
- Tài khoản chưa bị xóa
- Có quyền admin đầy đủ

## Phát triển thêm

### Tính năng có thể thêm
- Import danh sách nhà tuyển dụng từ Excel
- Gửi email thông báo khi liên kết công ty
- Phê duyệt hàng loạt
- Lịch sử thay đổi thông tin
- Báo cáo hoạt động chi tiết
- Tích hợp API xác thực công ty