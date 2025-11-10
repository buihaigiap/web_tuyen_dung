# Hệ thống Tuyển dụng

## Cấu trúc thư mục

```
## Cấu trúc thư mục

```
/duantest2.1/
├── index.php              # Entry point (redirect to pages/)
├── pages/                 # 🌟 Main website pages
│   ├── index.php         # Trang chủ
│   ├── about.php         # Giới thiệu
│   ├── contact.php       # Liên hệ
│   ├── blog.php          # Blog
│   ├── service.php       # Dịch vụ
│   ├── feature.php       # Tính năng
│   ├── advisor.php       # Cố vấn
│   ├── review.php        # Đánh giá
│   └── single.php        # Chi tiết
├── config/                # ⚙️ Configuration
│   └── config.php        # Database connection
├── auth/                  # 🔐 Authentication
│   ├── login.php         # Login page
│   └── logout.php        # Logout
├── admin/                 # 👑 Admin dashboard
│   └── dashboard.php     # Admin panel
├── company/               # 🏢 Company dashboard
│   └── dashboard.php     # Company panel
├── candidate/             # 👤 Candidate dashboard
│   ├── dashboard.php     # Main dashboard
│   ├── profile.php       # Profile management
│   ├── skills.php        # Skills management
│   └── cv.php            # CV upload & management
├── tests/                 # 🧪 Test files
│   ├── test_db.php       # Test DB connection
│   └── test_login.php    # Test authentication
├── docs/                  # 📚 Documentation
│   ├── README.md         # Full guide
│   ├── LICENSE.txt       # License
│   └── webtuyendungcuaha.sql # Database schema
├── assets/                # 📎 Assets
│   └── consulting-website-template.jpg
├── mail/                  # ✉️ Email handling
│   ├── contact.php       # Contact form handler
│   ├── contact.js        # Form validation
│   └── jqBootstrapValidation.min.js
├── css/                   # 🎨 Stylesheets
│   └── style.css         # Main stylesheet
├── js/                    # 📜 JavaScript
│   └── main.js           # Main JavaScript
├── img/                   # 🖼️ Images
│   ├── carousel-1.jpg    # Carousel images
│   ├── carousel-2.jpg
│   ├── carousel-3.jpg
│   ├── icon-1.png        # Icons
│   ├── icon-2.png
│   ├── ... (other icons)
│   ├── about-1.jpg       # About images
│   ├── about-2.jpg
│   ├── team-1.jpg        # Team images
│   ├── team-2.jpg
│   ├── team-3.jpg
│   ├── team-4.jpg
│   ├── testimonial-1.jpg # Testimonial images
│   ├── testimonial-2.jpg
│   ├── testimonial-3.jpg
│   ├── testimonial-4.jpg
│   ├── business-man.png  # Other images
│   ├── single.jpg
│   └── favicon.ico       # Favicon
└── lib/                   # 📦 Third-party libraries
    ├── animate/          # Animation library
    ├── counterup/        # Counter animation
    ├── easing/           # Easing functions
    ├── owlcarousel/      # Carousel library
    └── waypoints/        # Scroll waypoints
```
```

## Cài đặt và chạy

1. **Cài đặt XAMPP**
   ```bash
   # Download và cài đặt XAMPP cho Linux
   # Khởi động XAMPP
   sudo /opt/lampp/lampp start
   ```

2. **Tạo cơ sở dữ liệu**
   ```bash
   # Truy cập phpMyAdmin: http://localhost:8080/phpmyadmin
   # Tạo database: webtuyendungcuaha
   # Import file: webtuyendungcuaha.sql
   ```

3. **Sao chép project**
   ```bash
   sudo cp -r duantest2.1 /opt/lampp/htdocs/
   ```

4. **Truy cập hệ thống**
   - **Website chính:** `http://localhost:8080/duantest2.1/` (tự động redirect đến trang chủ)
   - **Trang chủ trực tiếp:** `http://localhost:8080/duantest2.1/pages/index.php`
   - **Đăng nhập:** `http://localhost:8080/duantest2.1/auth/login.php`
   - **Dashboard Admin:** `http://localhost:8080/duantest2.1/admin/dashboard.php`
   - **Dashboard Company:** `http://localhost:8080/duantest2.1/company/dashboard.php`
   - **Dashboard Candidate:** `http://localhost:8080/duantest2.1/candidate/dashboard.php`
   - **Test DB:** `http://localhost:8080/duantest2.1/tests/test_db.php`
   - **Test Login:** `http://localhost:8080/duantest2.1/tests/test_login.php`
   - **Tài khoản test:**
     - Admin: `admin` / `admin123`
     - Company: `company1` / `company123`
     - Candidate: `candidate1` / `candidate123`

## Tính năng Ứng viên

### Quản lý hồ sơ cá nhân
- Cập nhật thông tin cá nhân (họ tên, ngày sinh, giới tính, nơi ở)
- Tiêu đề CV và giới thiệu bản thân
- Thống kê kỹ năng và CV đã upload

### Quản lý kỹ năng
- Xem danh sách kỹ năng hiện tại với mức độ thành thạo
- Thêm kỹ năng mới từ danh sách có sẵn
- Xóa kỹ năng không còn phù hợp
- Hỗ trợ 20+ kỹ năng phổ biến (PHP, JavaScript, Python, v.v.)

### Upload và quản lý CV
- Upload file CV (PDF, DOC, DOCX) tối đa 5MB
- Đặt CV mặc định cho ứng tuyển
- Xem và tải xuống CV đã upload
- Xóa CV không còn sử dụng
- Bảo mật file upload với .htaccess

### Bảo mật và xác thực
- Kiểm tra đăng nhập trước khi truy cập
- Upload file được bảo vệ
- Xác thực loại file và dung lượng
- CSRF protection với session

### Giao diện
- Bootstrap 4 responsive
- Giao diện sạch sẽ, hiện đại
- Phân biệt màu sắc theo vai trò

## Phát triển thêm

- [ ] Đăng ký tài khoản
- [ ] Quên mật khẩu
- [ ] Quản lý tin tuyển dụng
- [ ] Upload CV
- [ ] Hệ thống nhắn tin
- [ ] Thống kê và báo cáo