###İçindekiler
Teknolojiler
Kurulum
Veritabanı (SQLite) ayarı
Oluşturulan migration’lar
Modeller ve ilişkiler
Rotalar
Controller (AJAX CRUD)
Görünüm (Blade) + AJAX
Demo veri (Seeder/Tinker)

##Oluşturulan migration’lar
Artisan komutları:
php artisan make:model Author -m
php artisan make:model Category -m
php artisan make:model Book -m
php artisan make:migration add_stock_count_to_books_table --table=books
php artisan make:controller Admin/BookController --resource

##Şemalar (tamamı migration ile):
authors
id, name, email (nullable, unique), birth_date (nullable), timestamps
categories
id, name, slug (unique), timestamps
books
id, title, author_id (FK), category_id (FK), published_at (nullable), status (enum: draft|published), timestamps
books tablosuna sonradan kolon ekleme
stock_count integer default 0

#Modeller ve ilişkiler
Author (1) — (N) Book
Category (1) — (N) Book
Book::$fillable:
['title','author_id','category_id','published_at','status','stock_count']

##Rotalar
routes/web.php
use App\Http\Controllers\Admin\BookController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/books','admin.books.index')->name('books.index'); // sayfa

    // AJAX CRUD
    Route::get('/books/list', [BookController::class,'list'])->name('books.list');
    Route::post('/books',      [BookController::class,'store'])->name('books.store');
    Route::put('/books/{book}',[BookController::class,'update'])->name('books.update');
    Route::delete('/books/{book}',[BookController::class,'destroy'])->name('books.destroy');
});

##Controller (AJAX CRUD)
app/Http/Controllers/Admin/BookController.php (özet):
list(Request) → GET /admin/books/list
Arama: ?search=... (başlık, yazar adı, kategori adı)
Çıkış: paginate(10) ile JSON
store(Request) → POST /admin/books
Validasyon → Book::create($data) → 201 JSON
update(Request, Book) → PUT /admin/books/{id}
destroy(Book) → DELETE /admin/books/{id}

##Görünüm (Blade) + AJAX
Sayfa: resources/views/admin/books/index.blade.php
Layout: resources/views/layouts/app.blade.php
(Bootstrap 5 + <meta name="csrf-token" content="{{ csrf_token() }}">)
Özellikler:
Listeleme, arama, sayfalama
Modal ile Ekle/Düzenle
Silme onaylı
Tamamı fetch ile application/json gövde & X-CSRF-TOKEN header

#demo veriler:
php artisan tinker --execute="App\Models\Author::create(['name'=>'Isaac Asimov','email'=>'asimov@example.com']);"
php artisan tinker --execute="App\Models\Author::create(['name'=>'Jules Verne','email'=>'verne@example.com']);"
php artisan tinker --execute="App\Models\Category::create(['name'=>'Bilim Kurgu','slug'=>'bilim-kurgu']);"
php artisan tinker --execute="App\Models\Category::create(['name'=>'Macera','slug'=>'macera']);"0


##Sık karşılaşılan hatalar & çözümler
Database file at path [database/database.sqlite] does not exist
.env içinde mutlak yol kullan:
DB_DATABASE=C:/.../kutuphane/database/database.sqlite
Sonra php artisan config:clear.
View [layouts.app] not found
resources/views/layouts/app.blade.php dosyasını oluştur (Bootstrap linkleriyle basit bir layout).
419 Page Expired (CSRF)
Layout <head> içinde: <meta name="csrf-token" content="{{ csrf_token() }}">
AJAX header’da X-CSRF-TOKEN gönder.
Sayfayı CTRL+F5 ile tazele.
pdo_sqlite / sqlite3 yok
XAMPP php.ini içinde eklentileri aktif et, Apache/PHP’yi yeniden başlat.
Kontrol: php -m | findstr /I sqlite.