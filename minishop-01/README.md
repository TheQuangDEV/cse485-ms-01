# cse485-ms-01 — Phiếu 01: PHP cơ bản & Catalog MiniShop

MiniShop — bắt đầu bằng PHP cơ bản: biến, mảng indexed/associative, tách `data.php` / `index.php`.

## 1. Cài đặt

1. Copy thư mục này vào `htdocs/minishop-01` (XAMPP).
2. Bật Apache.
3. Mở `http://localhost/minishop-01/` (hoặc `http://localhost/minishop-01/index.php`).

## 2. Cấu trúc file

```
minishop-01/
├── data.php     # CHỈ khai báo $categories (3) và $products (8) — không HTML
├── index.php    # require data.php → tính toán → echo HTML
└── README.md
```

## 3. Đối chiếu Nhiệm vụ trên lớp (mục 2)

- Mở trang, kiểm tra bảng hiển thị đúng cột `SKU | Ten | Gia | So luong` (+ các cột mở rộng ở bài về nhà).
- 4 SKU đầu tiên trong `data.php` đúng thứ tự trên lớp: `KB-01`, `KB-02`, `MS-01`, `MS-02`.

## 4. Đối chiếu Nhiệm vụ về nhà (mục 3)

| Nhiệm vụ | Đã làm |
|---|---|
| A — Đủ 8 sản phẩm | `data.php` có đủ `KB-01…KB-03, MS-01…MS-03, MN-01, MN-02` |
| B — Thành tiền & tổng | Cột **Thanh tien** + `Tong gia tri kho = 41380000` + `So san pham = 8` |
| C — Cột Danh mục (chữ) | Dùng `$categoryMap`, in tên (`Ban phim`/`Chuot`/`Man hinh`), không in số `1/2/3` |
| D — Debug | Cuối trang có `<pre>` + `var_dump($products)` |

## 5. Bảng kiểm tra tự chấm

| Kiểm tra | Giá trị |
|---|---|
| Số dòng | 8 |
| Tong gia tri kho | **41380000** |
| Danh muc | Ban phim / Chuot / Man hinh |

**Chi tiết từng dòng (đối chiếu CANONICAL-DATA):**

```
KB-01: 5670000
KB-02: 6450000
MS-01: 2900000
MS-02: 3960000
MS-03: 2000000
MN-01: 6400000
MN-02: 8500000
KB-03: 5500000
TONG = 41380000
```

## 6. Output máy chấm (EXPECT)

Cuối `index.php` có comment:

```html
<!-- MS_EXPECT product_count=8 inventory_value=41380000 -->
```

## 7. Rubric

| Tiêu chí | Trạng thái |
|---|---|
| Tách `data.php` / `index.php` | ✅ |
| 8 SP + danh mục hiển thị chữ | ✅ |
| Tổng = 41380000 | ✅ |
| `htmlspecialchars` khi echo tên/SKU + comment `MS_EXPECT` | ✅ |

## 8. Câu hỏi thuyết trình (video nộp bài)

1. **Mảng nhiều chiều là gì?** `$products` là mảng indexed, mỗi phần tử lại là một mảng associative (`sku`, `name`, `category_id`, `price`, `qty`) — giống hình dạng dữ liệu khi `SELECT` từ MySQL ở các buổi sau.
2. **Vì sao tách file?** `data.php` chỉ chứa dữ liệu, `index.php` chỉ xử lý + hiển thị — dễ bảo trì, dễ tái sử dụng dữ liệu ở các phiếu sau (Phiếu 02 dùng lại nguyên `data.php` này để viết hàm trong `helpers.php`).

## 9. Kịch bản quay video nộp bài

1. Mở `index.php` → thấy đủ bảng 8 dòng.
2. Chỉ vào cột "Danh muc" → chứng minh hiển thị chữ (Ban phim/Chuot/Man hinh), không phải số.
3. Cuộn xuống → `So san pham = 8`, `Tong gia tri kho = 41380000`.
4. Cuộn tiếp xuống phần Debug → `var_dump($products)` hiển thị đủ 8 phần tử.
5. Thuyết trình 2 câu hỏi ở mục 8.
