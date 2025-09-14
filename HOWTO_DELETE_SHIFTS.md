# Hướng dẫn sử dụng chức năng xóa lịch làm việc

## Các cách xóa lịch làm việc

### 1. Xóa nhanh từ lịch
- **Hover (di chuột)** vào ca làm việc trên lịch
- Nhấn vào nút **×** màu đỏ xuất hiện bên phải
- Xác nhận xóa trong hộp thoại

### 2. Xóa qua menu ngữ cảnh (chuột phải)
- **Chuột phải** vào ca làm việc trên lịch
- Chọn **"🗑️ Xóa ca làm việc"** trong menu
- Xác nhận xóa trong hộp thoại

### 3. Xóa qua chi tiết ca làm việc
- **Nhấp** vào ca làm việc để xem chi tiết
- Nhấn nút **"Xóa"** màu đỏ ở cuối modal
- Xác nhận xóa trong hộp thoại

## Lưu ý quan trọng

### ⚠️ Điều kiện xóa
- **KHÔNG thể xóa** nếu ca đã có dữ liệu chấm công (có sessions)
- **CHỈ có thể xóa** các ca có trạng thái `planned` (chưa bắt đầu)
- Một khi đã bắt đầu ca làm việc, chỉ có thể hủy (cancel) thay vì xóa

### 🔒 Bảo mật
- Chỉ chủ sở hữu ca làm việc mới có thể xóa
- Có xác nhận CSRF token để đảm bảo an toàn
- Thao tác được ghi log để audit

### 💡 Mẹo sử dụng
- **Xóa nhanh**: Dùng nút × khi hover cho các ca sai lịch
- **Xem trước**: Dùng chuột phải để xem menu trước khi quyết định
- **Chi tiết**: Dùng modal chi tiết để xem đầy đủ thông tin trước khi xóa

## Khắc phục sự cố

### Nếu không thể xóa:
1. Kiểm tra xem ca đã có phiên làm việc chưa
2. Đảm bảo ca ở trạng thái `planned`
3. Thử refresh trang và thử lại

### Nếu gặp lỗi:
- Kiểm tra kết nối internet
- Đảm bảo đang đăng nhập
- Liên hệ admin nếu vẫn gặp vấn đề

## API Response

### Thành công:
```json
{
  "success": true,
  "message": "Đã xóa ca làm việc thành công"
}
```

### Thất bại:
```json
{
  "success": false,
  "message": "Không thể xóa ca đã có dữ liệu chấm công"
}
```