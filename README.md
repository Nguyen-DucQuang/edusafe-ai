# EduSafe AI - PHP/MySQL MVP

## Gesture-Based Classroom Climate Measurement

Chức năng đo khí hậu lớp học sử dụng AI Computer Vision để phân tích cử chỉ, tư thế và hành vi tổng quan của học sinh trong lớp. Hệ thống không nhận diện khuôn mặt, không xác định danh tính cá nhân và chỉ dùng ID tạm thời trong phiên camera.

Stack dự kiến:

- AI Camera: Python, OpenCV, YOLOv8/YOLOv11 Pose hoặc MediaPipe Pose
- Gesture Recognition: rule-based logic
- Backend AI: FastAPI
- Website/Dashboard: PHP, MySQL

Service mẫu nằm tại `ai/classroom_climate_service.py`.

Chạy AI Camera service:

```bash
cd ai
pip install -r requirements.txt
uvicorn classroom_climate_service:app --host 0.0.0.0 --port 8000
```

Dùng DroidCam từ điện thoại:

1. Cài DroidCam trên điện thoại và kết nối cùng Wi-Fi với máy chạy FastAPI.
2. Mở DroidCam, lấy địa chỉ video dạng `http://PHONE_IP:4747/video`.
3. Vào `admin/school-climate/index.php`, nhập:
   - FastAPI AI Service: `http://127.0.0.1:8000`
   - DroidCam / IP Camera URL: `http://PHONE_IP:4747/video`
4. Bấm `Kết nối camera` để chuẩn bị nguồn camera.
5. Bấm `Bắt đầu camera` để xem live stream YOLO Pose.
6. Bấm `Lấy ảnh chụp AI` để xem JSON điểm hành vi.

Endpoint AI Camera:

- `GET /classroom-climate/stream?source=http://PHONE_IP:4747/video`
- `GET /classroom-climate/source-snapshot?source=http://PHONE_IP:4747/video`
- `GET /classroom-climate/camera-test?source=http://PHONE_IP:4747/video`

Đây là bản website MVP theo cấu trúc PHP + MySQL để chạy bằng XAMPP.

## Cấu Trúc File

```text
edusafe-ai/
├── index.php
├── report.php
├── safety_map.php
├── peer_support.php
├── simulation.php
├── parent_report.php
├── admin_login.php
├── admin_dashboard.php
├── logout.php
├── config.php
├── style.css
└── database.sql
```

## Chức Năng

- Học sinh/sinh viên gửi khảo sát cảm xúc và mức độ an toàn học đường.
- Học sinh/sinh viên gửi phản ánh ẩn danh.
- Học sinh/sinh viên đánh dấu khu vực không an toàn để tạo heatmap.
- Học sinh/sinh viên gửi yêu cầu Peer Support.
- Học sinh/sinh viên làm mô phỏng tình huống bắt nạt.
- Hệ thống tự tính điểm nguy cơ và phân loại mức độ.
- Admin đăng nhập để xem dashboard khí hậu học đường, lớp nguy cơ cao, heatmap, phản ánh, Peer Support và kết quả mô phỏng.
- Admin tạo báo cáo tổng quan cho phụ huynh, không lộ dữ liệu nhạy cảm cá nhân.

## Cách Chạy Trên XAMPP

1. Cài và mở XAMPP.
2. Bật `Apache` và `MySQL`.
3. Tạo thư mục:

```text
C:\xampp\htdocs\edusafe-ai
```

4. Chép các file PHP/CSS/SQL trong thư mục dự án này vào:

```text
C:\xampp\htdocs\edusafe-ai
```

5. Mở `phpMyAdmin`:

```text
http://localhost/phpmyadmin
```

6. Vào tab `Import`, chọn file `database.sql`, rồi bấm `Go`.
   Nếu đã từng import bản cũ, hãy import lại file `database.sql` để bổ sung bảng/cột mới.
7. Mở form khảo sát:

```text
http://localhost/edusafe-ai/index.php
```

8. Mở trang admin:

```text
http://localhost/edusafe-ai/admin_login.php
```

Tài khoản admin mặc định:

```text
admin
123456
```

## Ghi Chú

Bản này dùng `MD5` cho đúng MVP bạn gửi. Khi làm bản thật nên đổi sang `password_hash()` / `password_verify()` và bổ sung phân quyền, xuất báo cáo, biểu đồ và bảo vệ dữ liệu cá nhân.
