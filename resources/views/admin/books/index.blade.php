@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Kütüphane / Kitaplar</h1>

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Arama + Yeni Ekle --}}
    <div class="d-flex gap-2 my-3">
        <input id="search" class="form-control" placeholder="Ara (kitap, yazar, kategori)">
        <button class="btn btn-primary" onclick="openCreate()">Yeni Kitap</button>
    </div>

    {{-- Tablo --}}
    <div class="table-responsive">
        <table class="table table-striped" id="booksTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Başlık</th>
                    <th>Yazar</th>
                    <th>Kategori</th>
                    <th>Durum</th>
                    <th>Stok</th>
                    <th>Yayın Tarihi</th>
                    <th>Aksiyon</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    {{-- Sayfalama --}}
    <nav><ul class="pagination" id="pagination"></ul></nav>
</div>

{{-- Modal Form --}}
<div id="modal" class="position-fixed top-0 start-0 w-100 h-100 d-none" style="background:rgba(0,0,0,.5);">
    <div class="bg-white p-3 rounded" style="max-width:600px;margin:5% auto;">
        <h5 id="modalTitle">Kitap</h5>
        <form id="bookForm" onsubmit="submitForm(event)">
            <input type="hidden" id="book_id">

            <div class="mb-2">
                <label>Başlık</label>
                <input class="form-control" id="title" required>
            </div>
            <div class="mb-2">
                <label>Yazar</label>
                <select class="form-control" id="author_id" required>
                    @foreach(\App\Models\Author::orderBy('name')->get() as $a)
                        <option value="{{ $a->id }}">{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label>Kategori</label>
                <select class="form-control" id="category_id" required>
                    @foreach(\App\Models\Category::orderBy('name')->get() as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label>Durum</label>
                <select class="form-control" id="status">
                    <option value="draft">Taslak</option>
                    <option value="published">Yayında</option>
                </select>
            </div>
            <div class="mb-2">
                <label>Stok</label>
                <input type="number" class="form-control" id="stock_count" value="0">
            </div>
            <div class="mb-2">
                <label>Yayın Tarihi</label>
                <input type="date" class="form-control" id="published_at">
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Vazgeç</button>
                <button type="submit" class="btn btn-success">Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let currentPageUrl = "{{ route('admin.books.list') }}";

function fetchList(url = currentPageUrl) {
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(drawTable);
}

function drawTable(data) {
    const tbody = document.querySelector('#booksTable tbody');
    tbody.innerHTML = '';
    data.data.forEach(row => {
        tbody.innerHTML += `
            <tr>
                <td>${row.id}</td>
                <td>${row.title}</td>
                <td>${row.author?.name ?? '-'}</td>
                <td>${row.category?.name ?? '-'}</td>
                <td>${row.status}</td>
                <td>${row.stock_count ?? 0}</td>
                <td>${row.published_at ?? ''}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick='openEdit(${JSON.stringify(row)})'>Düzenle</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteBook(${row.id})">Sil</button>
                </td>
            </tr>
        `;
    });

    const pag = document.getElementById('pagination');
    pag.innerHTML = '';
    if (data.prev_page_url) pag.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="fetchList('${data.prev_page_url}')">&laquo;</a></li>`;
    for (let i = 1; i <= data.last_page; i++) {
        pag.innerHTML += `<li class="page-item ${i === data.current_page ? 'active' : ''}"><a class="page-link" href="#" onclick="fetchList('${data.path}?page=${i}')">${i}</a></li>`;
    }
    if (data.next_page_url) pag.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="fetchList('${data.next_page_url}')">&raquo;</a></li>`;
}

document.getElementById('search').addEventListener('input', e => {
    const base = "{{ route('admin.books.list') }}";
    const s = e.target.value.trim();
    const url = s ? `${base}?search=${encodeURIComponent(s)}` : base;
    fetchList(url);
});

function openCreate() {
    document.getElementById('modalTitle').innerText = 'Yeni Kitap';
    document.getElementById('book_id').value = '';
    document.getElementById('bookForm').reset();
    openModal();
}

function openEdit(row) {
    document.getElementById('modalTitle').innerText = 'Kitap Düzenle';
    document.getElementById('book_id').value = row.id;
    title.value = row.title;
    author_id.value = row.author_id;
    category_id.value = row.category_id;
    status.value = row.status;
    stock_count.value = row.stock_count ?? 0;
    published_at.value = row.published_at ?? '';
    openModal();
}

function openModal() { document.getElementById('modal').classList.remove('d-none'); }
function closeModal() { document.getElementById('modal').classList.add('d-none'); }

function submitForm(e) {
    e.preventDefault();
    const id = document.getElementById('book_id').value;
    const payload = {
        title: title.value.trim(),
        author_id: author_id.value,
        category_id: category_id.value,
        status: status.value,
        stock_count: stock_count.value || 0,
        published_at: published_at.value || null
    };

    const url = id ? `{{ url('admin/books') }}/${id}` : `{{ route('admin.books.store') }}`;
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(() => { closeModal(); fetchList(); });
}

function deleteBook(id) {
    if (!confirm(`#${id} silinsin mi?`)) return;
    fetch(`{{ url('admin/books') }}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(() => fetchList());
}

document.addEventListener('DOMContentLoaded', fetchList);
</script>
@endsection
