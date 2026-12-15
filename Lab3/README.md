# Lab 3 — PHP & MySQL (hoàn thành các phần A–F)

Thư mục bài: `D:/xampp/htdocs/TrinhQuangThuan_2124110106_LTW1/Lab3/`  
Mở qua XAMPP: `http://localhost/TrinhQuangThuan_2124110106_LTW1/Lab3/`

## Các trang

- `index.php`: trang chủ, hai mảng sản phẩm (mỗi mảng 10 phần tử) và bảng dùng lại hàm.
- `about.php`: trang giới thiệu dùng chung header/footer.
- `test_include.php`: thử include, require, include_once, require_once với file có/không có và nạp lặp.
- `index2.php`: bảng 10 đối tượng sinh viên, tính tuổi, tổng điểm, trung bình, xếp loại và học bổng.
- `form-get.php`: biểu mẫu GET, hiển thị thông tin nhận được.
- `form-post.php`: biểu mẫu POST kèm kiểm tra dữ liệu phía máy chủ.
- `includes/`: header/footer và file nội dung mẫu; `functions/common.php`: hàm dùng chung; `classes/Student.php`: lớp sinh viên; `assets/style.css`: giao diện; `assets/images/`: chỗ đặt ảnh nếu cần.

## Phần A — cấu trúc trang và include/require

Header gom phần mở đầu HTML, thẻ head, menu; footer gom chân trang, script và thẻ đóng. Các trang gọi lại chúng bằng `require`. Nhờ vậy menu và phần chân trang chỉ cần sửa ở một nơi, giao diện các trang nhất quán hơn.

Kết quả quan sát ở `test_include.php`:

- `include` và `require` in nội dung khi file tồn tại.
- `include` nạp lặp sẽ in nội dung mỗi lần gọi; `include_once` chỉ nạp một lần.
- `require_once` cũng chỉ nạp một lần.
- File không tồn tại làm `include` phát cảnh báo và chương trình có thể tiếp tục; `require` phát lỗi nghiêm trọng và dừng phần thực thi hiện tại. Trang demo chuyển cảnh báo thành ngoại lệ để có thể trình bày kết quả an toàn trên cùng một trang.

## Phần B — hàm

`formatPrice()` định dạng tiền và nhận tham số mặc định `đ`, 0 chữ số thập phân. Bảng thứ hai truyền `VNĐ`, 2 chữ số để minh họa tùy biến. `getTotalQuantity()` cộng số lượng; `getTotalPrice()` cộng số lượng nhân đơn giá; `showProductTable()` trình bày danh sách và dùng lại ba hàm trên.

- **Lợi ích của hàm:** chia chương trình thành phần nhỏ có tên, tránh lặp mã, dễ đọc, sửa và tái sử dụng.
- **Loại hàm đã dùng:** hàm do người lập trình định nghĩa; hàm nhận tham số và trả về kết quả; hàm tạo nội dung bảng và xuất bằng `echo`.
- **Parameter và Argument:** parameter là biến khai báo trong định nghĩa hàm; argument là giá trị truyền vào khi gọi hàm.
- **Tham số mặc định:** giá trị dự phòng được dùng khi lời gọi không truyền argument tương ứng, như `formatPrice($amount)`.
- **`return` và `echo`:** `return` trả dữ liệu để nơi gọi tiếp tục tính toán/sử dụng; `echo` ghi nội dung trực tiếp ra đầu ra.
- **File hàm dùng chung:** gom hàm ở một nơi để nhiều trang nạp lại, tránh định nghĩa trùng và đơn giản hóa bảo trì.

## Phần C — lớp và đối tượng

`Student` đóng gói dữ liệu và hành vi của sinh viên. Mỗi đối tượng giữ mã, họ tên, giới tính, năm sinh, điểm HTML/CSS/PHP và cung cấp phương thức tính điểm tổng, tuổi, trung bình, xếp loại, điều kiện học bổng, rồi xuất một hàng bảng.

- **Khi dùng hàm hay lớp:** dùng hàm cho một thao tác độc lập; dùng lớp khi cần nhóm dữ liệu liên quan với các thao tác trên dữ liệu đó và tạo nhiều đối tượng cùng cấu trúc.
- **`$this`:** tham chiếu tới đối tượng hiện tại bên trong phương thức, ví dụ `$this->scoreHtml`.
- **Toán tử `->`:** truy cập thuộc tính hoặc gọi phương thức của đối tượng.
- **Tái sử dụng phương thức:** mỗi sinh viên là một đối tượng cùng lớp; vòng lặp gọi `showInfo()` và các phép tính được định nghĩa một lần.
- **Ngưỡng xếp loại:** Xuất sắc ≥ 9; Giỏi ≥ 8; Khá ≥ 6,5; Trung bình ≥ 5; dưới 5 là Yếu.
- **Quy tắc học bổng được chọn cho bài:** điểm trung bình ≥ 8 và không môn nào dưới 6,5.

## Phần D — biểu mẫu GET

Biểu mẫu có họ tên, tuổi, email, giới tính, lớp học, nút gửi và nhập lại. Kết quả dùng Bootstrap Card và Table. Khi gửi, trình duyệt đưa các trường lên query string của URL; PHP nhận chúng trong `$_GET`. Trang ánh xạ mã giới tính/lớp sang nhãn thân thiện và escape dữ liệu trước khi hiển thị.

## Phần E — biểu mẫu POST

`form-post.php` dùng cùng bộ trường với GET nhưng đặt `method="post"`, `action="form-post.php"` và nhận dữ liệu từ `$_POST`. Kết quả hợp lệ được trình bày trong Bootstrap Card và Table.

- **GET và POST:** GET truyền dữ liệu trong URL dưới dạng query string; POST truyền dữ liệu trong phần thân (Request Body) của yêu cầu HTTP.
- **Vị trí dữ liệu:** dữ liệu GET hiện trên thanh địa chỉ; dữ liệu POST nằm trong Request Body, có thể xem trong Developer Tools → Network → Payload.
- **Nên dùng GET:** tìm kiếm, lọc, tra cứu khi muốn URL có thể đánh dấu hoặc chia sẻ.
- **Nên dùng POST:** gửi biểu mẫu làm thay đổi dữ liệu hoặc có nhiều trường. POST không tự mã hóa dữ liệu, nên vẫn cần HTTPS cho dữ liệu nhạy cảm.

## Phần F — kiểm tra dữ liệu (Validation)

`form-post.php` kiểm tra phía máy chủ sau khi nhận POST: họ tên không rỗng và tối thiểu 5 ký tự; tuổi là số nguyên 18–60; email đúng định dạng; giới tính và lớp thuộc danh sách giá trị cho phép. Nếu có lỗi, trang liệt kê tất cả bằng Bootstrap Alert và giữ lại dữ liệu đã nhập; nếu hợp lệ, trang hiển thị thông tin sinh viên trong Card và Table. Các giá trị được escape bằng `htmlspecialchars` trước khi đưa ra HTML.

Kiểm tra thủ công: gửi dữ liệu hợp lệ, sau đó bỏ thuộc tính `required` bằng Developer Tools và gửi tên quá ngắn, tuổi ngoài khoảng, email sai định dạng, hoặc bỏ lựa chọn giới tính/lớp; các thông báo lỗi phía máy chủ cần hiện cùng lúc.
