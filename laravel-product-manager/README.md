# 📦 Hệ Thống Quản Lý Sản Phẩm - Laravel ORM

## 🚀 Hướng Dẫn Cài Đặt

```bash
# 1. Tạo project Laravel
composer create-project laravel/laravel product-manager
cd product-manager

# 2. Sao chép toàn bộ các file code vào đúng thư mục

# 3. Cấu hình database trong .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_manager
DB_USERNAME=root
DB_PASSWORD=

# 4. Chạy migration và seed dữ liệu mẫu
php artisan migrate
php artisan db:seed

# 5. Tạo link storage để hiển thị ảnh upload
php artisan storage:link

# 6. Chạy server
php artisan serve
```
Truy cập: http://localhost:8000

---

## 📁 Cấu Trúc File

```
app/
├── Models/
│   ├── Product.php          ← Model sản phẩm (belongsTo Category)
│   └── Category.php         ← Model danh mục (hasMany Product)
├── Http/Controllers/
│   ├── ProductController.php  ← CRUD + search + sort + upload
│   └── DashboardController.php
database/
├── migrations/
│   ├── ..._create_categories_table.php
│   └── ..._create_products_table.php
└── seeders/DatabaseSeeder.php
resources/views/
├── layouts/master.blade.php   ← Layout chung (Header + Sidebar)
├── components/alert.blade.php ← Component thông báo
├── dashboard.blade.php
└── products/
    ├── index.blade.php    ← Danh sách + search + sort + pagination
    ├── create.blade.php   ← Form thêm sản phẩm
    └── edit.blade.php     ← Form cập nhật sản phẩm
routes/web.php
```

---

## 🔑 Tính Năng Đã Implement

| Tính năng | Trạng thái |
|---|---|
| CRUD đầy đủ | ✅ |
| Quan hệ Model (hasMany / belongsTo) | ✅ |
| Blade Template + Master Layout | ✅ |
| Pagination (6 sản phẩm/trang) | ✅ |
| Dashboard (tổng sp, danh mục, 5 mới nhất) | ✅ |
| Tìm kiếm theo tên | ✅ |
| Sắp xếp theo giá tăng/giảm | ✅ |
| Upload ảnh vào storage | ✅ |
| Component thông báo | ✅ |
| Xác nhận trước khi xóa | ✅ |
| Tránh N+1 query với with() | ✅ |

---

## 📚 Câu Hỏi Lý Thuyết (Vấn Đáp)

### 1. ORM là gì?
**ORM (Object-Relational Mapping)** là kỹ thuật lập trình giúp ánh xạ giữa **đối tượng trong code** (class/object) và **bảng trong database** (table/row). Thay vì viết câu SQL thủ công, lập trình viên tương tác với database thông qua các object và method.

### 2. Eloquent khác SQL thuần như thế nào?

| SQL thuần | Eloquent ORM |
|---|---|
| `SELECT * FROM products WHERE id = 1` | `Product::find(1)` |
| Phải viết chuỗi SQL dễ lỗi | Dùng method rõ ràng, an toàn hơn |
| Không có quan hệ tự động | Quan hệ qua `hasMany`, `belongsTo` |
| Dễ bị SQL Injection nếu không cẩn thận | Tự động escape tham số |
| Gắn chặt với 1 loại database | Có thể đổi database dễ dàng |

### 3. Tại sao cần $fillable?
`$fillable` bảo vệ ứng dụng khỏi **Mass Assignment Vulnerability** — tấn công trong đó kẻ xấu gửi thêm trường dữ liệu không mong muốn (ví dụ: `is_admin = true`) vào request.

Khi khai báo `$fillable`, Laravel chỉ cho phép các trường được liệt kê được gán hàng loạt qua `create()` hoặc `update()`. Các trường khác bị bỏ qua.

```php
protected $fillable = ['name', 'price', 'quantity', 'category_id', 'image'];
// Chỉ 5 trường này được phép gán mass assignment
```

### 4. Giải thích quan hệ belongsTo và hasMany

**hasMany** (1 chiều → nhiều):
```php
// Category.php — 1 danh mục có NHIỀU sản phẩm
public function products() {
    return $this->hasMany(Product::class);
    // Laravel tự hiểu: products.category_id = categories.id
}
// Dùng: $category->products  → trả về collection các Product
```

**belongsTo** (nhiều → 1):
```php
// Product.php — mỗi sản phẩm THUỘC VỀ 1 danh mục
public function category() {
    return $this->belongsTo(Category::class);
    // Laravel tự hiểu: products.category_id = categories.id
}
// Dùng: $product->category->name  → trả về tên danh mục
```

### 5. Pagination hoạt động thế nào?
Laravel pagination chia kết quả truy vấn thành nhiều trang:

```php
// Thay vì get() trả về tất cả, paginate(6) chỉ lấy 6 bản ghi/trang
$products = Product::paginate(6);
```

Bên trong, Laravel tự động:
1. Đọc tham số `?page=2` từ URL
2. Thực hiện `LIMIT 6 OFFSET 6` trong SQL
3. Đếm tổng số bản ghi để biết có bao nhiêu trang
4. `$products->links()` render ra nút Previous/Next/số trang

Dùng `withQueryString()` để giữ nguyên các tham số tìm kiếm khi chuyển trang:
```php
$products = Product::paginate(6)->withQueryString();
// URL: /products?search=iphone&sort=price_asc&page=2
```
