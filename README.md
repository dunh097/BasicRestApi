# REST API CRUD Sederhana - Manajemen Pengguna

Ini adalah proyek REST API sederhana untuk melakukan operasi CRUD (Create, Read, Update, Delete) pada data pengguna.

---

## 🔌 Endpoint API

Berikut adalah daftar endpoint yang tersedia pada API ini.

| Method | Endpoint              | Deskripsi                               | Contoh Body (Payload)                                                                   |
| :----- | :-------------------- | :-------------------------------------- | :-------------------------------------------------------------------------------------- |
| `GET`    | `/api/users`          | Mengambil semua data pengguna.          | -                                                                                       |
| `GET`    | `/api/users/{id}`     | Mengambil detail pengguna berdasarkan ID. | -                                                                                       |
| `POST`   | `/api/users`          | Membuat pengguna baru.                  | ```json { "name": "Adam Syahputra", "email": "addm097@gmail.com", "password": "password123" } ``` |
| `PUT`    | `/api/users/{id}`     | Memperbarui data pengguna.              | ```json { "name": "Adam Syahputra Updated", "email": "addm097@gmail.com" } ```        |
| `DELETE` | `/api/users/{id}`     | Menghapus data pengguna.                | -                                                                                       |

<br>

### Contoh Respons Sukses

**GET `/api/users/1`**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Adam Syahputra",
        "email": "addm097@gmail.com",
        "email_verified_at": null,
        "created_at": "2025-10-15T12:47:01.000000Z",
        "updated_at": "2025-10-15T12:52:42.000000Z"
    }
}
```

**POST `/api/users`**
```json
{
    "status": "success",
    "message": "User created successfully",
    "data": {
        "name": "Adam Syahputra",
        "email": "addm097@gmail.com",
        "created_at": "2025-10-15T12:47:01.000000Z",
        "updated_at": "2025-10-15T12:52:42.000000Z"
        "id": 2
    }
}
```
---

## 🌐 URL API Live

API ini telah di-deploy menggunakan Railway dan dapat diakses secara publik melalui URL berikut:

**https://basicrestapi-production-470f.up.railway.app/api/users**

Contoh Endpoint:
- `GET https://basicrestapi-production-470f.up.railway.app/api/users`
- `POST https://basicrestapi-production-470f.up.railway.app/api/users`

---
