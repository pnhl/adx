# Hướng dẫn sử dụng chức năng xóa ca làm việc với Passcode

## 🔐 Giới thiệu chức năng mới

Hệ thống đã được nâng cấp để cho phép **xóa ca làm việc đã chấm công** bằng cách sử dụng **passcode bảo mật**. Điều này giúp bảo vệ dữ liệu quan trọng khỏi việc xóa nhầm.

## 📋 Quy trình sử dụng

### 1. Thiết lập Passcode (Bắt buộc)

1. **Truy cập trang hồ sơ**: Click vào menu "Hồ sơ" trên thanh navigation
2. **Nhập passcode**: Tạo passcode có ít nhất 4 ký tự
3. **Lưu passcode**: Click "Cập nhật passcode"

> ⚠️ **Lưu ý**: Passcode này sẽ được mã hóa và lưu trữ an toàn trong database

### 2. Xóa ca làm việc thường (chưa chấm công)

- **Hover** vào ca → Click nút **×**
- **Chuột phải** → Chọn "🗑️ Xóa ca làm việc" 
- **Click vào ca** → Chi tiết → Nút "Xóa"

➡️ **Xóa ngay lập tức** (không cần passcode)

### 3. Xóa ca làm việc đã chấm công

Khi cố gắng xóa ca đã có dữ liệu chấm công:

1. **Hệ thống phát hiện** ca đã có sessions
2. **Modal passcode hiện ra** yêu cầu xác nhận
3. **Nhập passcode** của bạn
4. **Click "Xác nhận xóa"** 
5. **Ca và tất cả dữ liệu chấm công bị xóa**

## 🛡️ Các tính năng bảo mật

### Xác thực nhiều lớp
- ✅ Kiểm tra quyền sở hữu ca làm việc
- ✅ Xác minh CSRF token
- ✅ Xác thực passcode (đối với ca đã chấm công)
- ✅ Ghi log tất cả hành động xóa

### Thông báo rõ ràng
- 🔴 **Ca thường**: Xóa trực tiếp
- 🟡 **Ca đã chấm công**: Yêu cầu passcode
- 🔵 **Chưa có passcode**: Hướng dẫn thiết lập

## 📱 Giao diện người dùng

### Modal nhập passcode
```
⚠️ Xác nhận xóa ca làm việc

Ca làm việc này đã có dữ liệu chấm công.
Việc xóa sẽ xóa luôn tất cả dữ liệu chấm công liên quan.
Vui lòng nhập passcode để xác nhận.

[_____________] ← Nhập passcode
              Chưa có passcode? Thiết lập tại đây

[Hủy] [Xác nhận xóa]
```

## 🔧 Xử lý lỗi

### Trường hợp thường gặp:

1. **"Chưa thiết lập passcode"**
   - ➡️ Chuyển đến trang hồ sơ để thiết lập

2. **"Passcode không đúng"**
   - ➡️ Kiểm tra lại passcode đã nhập
   - ➡️ Hành động bị ghi log để audit

3. **"Không tìm thấy ca làm việc"**
   - ➡️ Ca đã bị xóa hoặc không thuộc quyền sở hữu

## 📊 Log và Audit

Hệ thống ghi log các hành động:
- `shift_deleted` - Xóa ca thường
- `shift_deleted` (with `deleted_with_passcode: true`) - Xóa ca bằng passcode
- `sessions_deleted_with_passcode` - Xóa dữ liệu chấm công
- `delete_shift_failed_passcode` - Thử xóa với passcode sai

## 🚀 API Endpoints

### POST `/api/passcode.php`
**Thiết lập passcode:**
```json
{
  "passcode": "your_new_passcode"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Đã cập nhật passcode thành công"
}
```

### POST `/api/shifts.php`
**Xóa ca với passcode:**
```json
{
  "action": "delete_shift",
  "shift_id": 123,
  "passcode": "your_passcode"
}
```

## 💡 Mẹo sử dụng

1. **Passcode mạnh**: Sử dụng ít nhất 6-8 ký tự, kết hợp số và chữ
2. **Backup dữ liệu**: Cân nhắc kỹ trước khi xóa ca đã chấm công
3. **Kiểm tra log**: Admin có thể theo dõi các hành động xóa qua audit log
4. **Test trước**: Thử nghiệm với ca test trước khi sử dụng thực tế

## 🆘 Khắc phục sự cố

### Quên passcode
- Liên hệ admin để reset hoặc tự đặt lại passcode mới trong trang hồ sơ

### Lỗi kỹ thuật
- Refresh trang và thử lại
- Kiểm tra console browser để xem lỗi chi tiết
- Liên hệ support nếu vấn đề tiếp tục

---

> 🎉 **Hoàn thành!** Bạn đã có thể xóa ca làm việc một cách linh hoạt và an toàn!