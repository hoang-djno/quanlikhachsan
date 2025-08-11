# 🏨 Hotel Management System - Integration Guide

## 📁 Cấu trúc thư mục hoàn chỉnh

```
sdrc/
├── index.html                    # Trang chủ
├── room-list.html               # Danh sách phòng
├── login.html                   # Trang đăng nhập
├── profile-user.html            # Trang profile user
├── chitietphong.html           # Chi tiết phòng
├── style.css                    # CSS chính
├── script.js                    # JavaScript chính
├── room-list.css               # CSS cho room list
├── room-list.js                # JavaScript cho room list
├── chitietphong.css            # CSS cho chi tiết phòng
├── profile.css                 # CSS cho profile
├── admin/                      # Thư mục admin
│   ├── admin.html              # Dashboard admin
│   ├── admin.css               # CSS admin
│   ├── setting.css             # CSS settings
│   ├── thongke.html            # Trang thống kê
│   ├── thongke.css             # CSS thống kê
│   ├── quanliphong.html        # Quản lý phòng
│   ├── datphong.html           # Quản lý đặt phòng
│   ├── khachhang.html          # Quản lý khách hàng
│   ├── quanlikhachhang.css     # CSS quản lý khách hàng
│   └── setting.html            # Trang cài đặt
├── backend/                     # Backend PHP
│   ├── config/
│   │   ├── database.php
│   │   └── config.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Room.php
│   │   ├── Booking.php
│   │   └── Customer.php
│   ├── api/
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   └── logout.php
│   │   ├── rooms/
│   │   │   ├── get-rooms.php
│   │   │   ├── add-room.php
│   │   │   ├── update-room.php
│   │   │   └── delete-room.php
│   │   ├── bookings/
│   │   │   ├── get-bookings.php
│   │   │   ├── create-booking.php
│   │   │   ├── update-booking.php
│   │   │   └── delete-booking.php
│   │   ├── customers/
│   │   │   ├── get-customers.php
│   │   │   ├── add-customer.php
│   │   │   ├── update-customer.php
│   │   │   └── delete-customer.php
│   │   └── admin/
│   │       ├── dashboard-stats.php
│   │       ├── analytics.php
│   │       └── settings.php
│   ├── includes/
│   │   ├── functions.php
│   │   ├── session.php
│   │   └── validation.php
│   └── uploads/
│       ├── rooms/
│       └── profiles/
├── assets/                      # Tài nguyên tĩnh
│   ├── css/
│   ├── js/
│   │   ├── auth.js
│   │   ├── rooms.js
│   │   ├── bookings.js
│   │   └── admin.js
│   └── images/
└── database/
    └── hotel_management.sql
```

## 🔄 Cách tích hợp Frontend với Backend

### **1. Cập nhật login.html**

Thêm script API vào cuối file trước `</body>`:

```html
<script src="assets/js/auth.js"></script>
```

### **2. Cập nhật admin/admin.html**

Thêm script API vào cuối file:

```html
<script src="../assets/js/rooms.js"></script>
<script src="../assets/js/bookings.js"></script>
<script src="../assets/js/admin.js"></script>
```

### **3. Cập nhật index.html**

Thêm script để load rooms từ API:

```html
<script src="assets/js/rooms.js"></script>
```

### **4. Cập nhật room-list.html**

Thêm script để load rooms từ API:

```html
<script src="assets/js/rooms.js"></script>
```

### **5. Cập nhật chitietphong.html**

Thêm script để xử lý booking:

```html
<script src="assets/js/bookings.js"></script>
```

## 📝 Các file Backend cần tạo

### **1. config/database.php**
```php
<?php
class Database {
    private $host = "localhost";
    private $db_name = "hotel_management";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
```

### **2. api/auth/login.php**
```php
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)) {
    $result = $user->login($data->username, $data->password);
    
    if($result) {
        http_response_code(200);
        echo json_encode(array("message" => "Login successful", "user" => $result));
    } else {
        http_response_code(401);
        echo json_encode(array("message" => "Invalid credentials"));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Username and password are required"));
}
?>
```

### **3. api/rooms/get-rooms.php**
```php
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config/database.php';
include_once '../../models/Room.php';

$database = new Database();
$db = $database->getConnection();
$room = new Room($db);

$rooms = $room->getAllRooms();

if($rooms) {
    http_response_code(200);
    echo json_encode(array("rooms" => $rooms));
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No rooms found"));
}
?>
```

## 🎯 Các bước thực hiện

### **Bước 1: Tạo cấu trúc thư mục**
```bash
mkdir backend
mkdir backend/config
mkdir backend/models
mkdir backend/api
mkdir backend/api/auth
mkdir backend/api/rooms
mkdir backend/api/bookings
mkdir backend/api/customers
mkdir backend/api/admin
mkdir backend/includes
mkdir backend/uploads
mkdir backend/uploads/rooms
mkdir backend/uploads/profiles
mkdir assets
mkdir assets/js
mkdir assets/css
mkdir assets/images
mkdir database
```

### **Bước 2: Tạo database**
1. Tạo database `hotel_management` trong MySQL
2. Import file `database/hotel_management.sql`

### **Bước 3: Cập nhật các file HTML**
1. Thêm script tags cho API calls
2. Cập nhật form actions để gọi API
3. Thêm loading states và error handling

### **Bước 4: Test integration**
1. Test login/register
2. Test room management
3. Test booking system
4. Test admin dashboard

## 🔧 Cấu hình Server

### **Apache (.htaccess)**
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^api/(.*)$ backend/api/$1 [L]
```

### **Nginx**
```nginx
location /api/ {
    try_files $uri $uri/ /backend/api/$uri;
}
```

## 📊 API Endpoints

### **Authentication**
- `POST /api/auth/login.php` - Login
- `POST /api/auth/register.php` - Register
- `POST /api/auth/logout.php` - Logout

### **Rooms**
- `GET /api/rooms/get-rooms.php` - Get all rooms
- `POST /api/rooms/add-room.php` - Add room
- `PUT /api/rooms/update-room.php` - Update room
- `DELETE /api/rooms/delete-room.php` - Delete room

### **Bookings**
- `GET /api/bookings/get-bookings.php` - Get all bookings
- `POST /api/bookings/create-booking.php` - Create booking
- `PUT /api/bookings/update-booking.php` - Update booking
- `DELETE /api/bookings/delete-booking.php` - Delete booking

### **Customers**
- `GET /api/customers/get-customers.php` - Get all customers
- `POST /api/customers/add-customer.php` - Add customer
- `PUT /api/customers/update-customer.php` - Update customer
- `DELETE /api/customers/delete-customer.php` - Delete customer

### **Admin**
- `GET /api/admin/dashboard-stats.php` - Dashboard statistics
- `GET /api/admin/analytics.php` - Analytics data
- `POST /api/admin/settings.php` - Update settings

## 🚀 Deployment

### **Local Development**
1. XAMPP/WAMP/MAMP
2. Place files in `htdocs/sdrc/`
3. Access via `http://localhost/sdrc/`

### **Production**
1. Upload to web server
2. Configure database connection
3. Set up SSL certificate
4. Configure domain

## 🔒 Security Considerations

1. **Input Validation** - Validate all user inputs
2. **SQL Injection** - Use prepared statements
3. **XSS Protection** - Sanitize outputs
4. **CSRF Protection** - Implement CSRF tokens
5. **Password Hashing** - Use bcrypt/Argon2
6. **Session Management** - Secure session handling
7. **File Upload Security** - Validate file types and sizes

## 📱 Responsive Design

Tất cả các file HTML hiện tại đã có responsive design với Tailwind CSS. Chỉ cần đảm bảo:

1. Meta viewport tag
2. Responsive images
3. Mobile-friendly forms
4. Touch-friendly buttons

## 🎨 UI/UX Improvements

1. **Loading States** - Show loading spinners
2. **Error Handling** - User-friendly error messages
3. **Success Feedback** - Confirmation messages
4. **Form Validation** - Real-time validation
5. **Auto-save** - Save form data automatically

## 📈 Performance Optimization

1. **Image Optimization** - Compress images
2. **CSS/JS Minification** - Minify assets
3. **Caching** - Implement browser caching
4. **CDN** - Use CDN for static assets
5. **Database Indexing** - Optimize database queries

## 🔄 Migration Strategy

### **Phase 1: Setup Backend**
- [ ] Create database structure
- [ ] Set up PHP environment
- [ ] Create basic API endpoints

### **Phase 2: Integrate Authentication**
- [ ] Update login.html
- [ ] Test login/register
- [ ] Implement session management

### **Phase 3: Integrate Room Management**
- [ ] Update admin dashboard
- [ ] Test CRUD operations
- [ ] Add image upload

### **Phase 4: Integrate Booking System**
- [ ] Update booking forms
- [ ] Test booking flow
- [ ] Add payment integration

### **Phase 5: Testing & Optimization**
- [ ] Comprehensive testing
- [ ] Performance optimization
- [ ] Security audit

## 📞 Support

Nếu gặp vấn đề trong quá trình tích hợp:

1. Kiểm tra console errors
2. Verify API endpoints
3. Check database connection
4. Review server logs
5. Test with Postman/Insomnia

---

**Lưu ý:** Đây là hướng dẫn cơ bản. Tùy theo yêu cầu cụ thể, bạn có thể cần điều chỉnh và mở rộng thêm.

