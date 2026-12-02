# Entity Relationship Diagram (ERD)
## Sistem Informasi Manajemen Parkir Kendaraan

```mermaid
erDiagram
    USERS ||--o{ PARKING_TRANSACTIONS : "mencatat (created_by)"
    USERS ||--o{ PARKING_TRANSACTIONS : "memproses keluar (closed_by)"
    USERS ||--o{ PAYMENTS : "memproses (processed_by)"
    USERS ||--o{ ACTIVITY_LOGS : "melakukan"
    USERS ||--o{ LOGIN_LOGS : "memiliki"
    VEHICLE_TYPES ||--o{ PARKING_TRANSACTIONS : "dipakai pada"
    PARKING_TRANSACTIONS ||--o| PAYMENTS : "dibayar melalui"

    USERS {
        int id PK
        varchar username UK
        varchar password
        varchar full_name
        enum role
        enum status
        datetime created_at
        datetime updated_at
    }

    VEHICLE_TYPES {
        int id PK
        varchar name UK
        decimal first_hour_rate
        decimal next_hour_rate
        enum status
        datetime created_at
        datetime updated_at
    }

    PARKING_SETTINGS {
        int id PK
        varchar setting_key UK
        varchar setting_value
        varchar description
    }

    PARKING_TRANSACTIONS {
        int id PK
        varchar police_number
        int vehicle_type_id FK
        datetime time_in
        datetime time_out
        int duration_hours
        decimal rate_first_hour
        decimal rate_next_hour
        decimal total_cost
        enum status
        int created_by FK
        int closed_by FK
        datetime created_at
    }

    PAYMENTS {
        int id PK
        int transaction_id FK, UK
        decimal total_cost
        decimal amount_paid
        decimal change_amount
        int processed_by FK
        datetime paid_at
    }

    ACTIVITY_LOGS {
        int id PK
        int user_id FK
        varchar activity_type
        text description
        varchar ip_address
        datetime created_at
    }

    LOGIN_LOGS {
        int id PK
        int user_id FK
        datetime login_time
        datetime logout_time
        varchar ip_address
    }
```

## Penjelasan Relasi

| Relasi | Kardinalitas | Keterangan |
|---|---|---|
| `users` → `parking_transactions` (created_by) | 1 : N | Satu petugas dapat mencatat banyak transaksi kendaraan masuk |
| `users` → `parking_transactions` (closed_by) | 1 : N | Satu petugas dapat memproses banyak transaksi kendaraan keluar |
| `vehicle_types` → `parking_transactions` | 1 : N | Satu jenis kendaraan dipakai pada banyak transaksi |
| `parking_transactions` → `payments` | 1 : 1 | Satu transaksi hanya memiliki satu pembayaran (enforced oleh UNIQUE KEY pada `transaction_id`) |
| `users` → `payments` (processed_by) | 1 : N | Satu petugas dapat memproses banyak pembayaran |
| `users` → `activity_logs` | 1 : N | Satu pengguna dapat memiliki banyak catatan aktivitas |
| `users` → `login_logs` | 1 : N | Satu pengguna dapat memiliki banyak sesi login/logout |

## Primary Key & Foreign Key

| Tabel | Primary Key | Foreign Key |
|---|---|---|
| `users` | `id` | — |
| `vehicle_types` | `id` | — |
| `parking_settings` | `id` | — |
| `parking_transactions` | `id` | `vehicle_type_id` → `vehicle_types.id`, `created_by` → `users.id`, `closed_by` → `users.id` |
| `payments` | `id` | `transaction_id` → `parking_transactions.id`, `processed_by` → `users.id` |
| `activity_logs` | `id` | `user_id` → `users.id` |
| `login_logs` | `id` | `user_id` → `users.id` |

## Catatan Perancangan

- **Snapshot tarif**: `rate_first_hour` dan `rate_next_hour` pada `parking_transactions` disalin dari `vehicle_types` pada saat kendaraan **masuk**. Ini memastikan bahwa jika admin mengubah tarif master setelah kendaraan sudah masuk, biaya transaksi yang sedang berjalan tidak ikut berubah (aturan bisnis #7).
- **Satu transaksi aktif per nomor polisi**: dijamin di level aplikasi (query cek status sebelum insert) karena MySQL tidak memiliki "partial unique index" native pada versi lama; divalidasi di `Transaction_model::has_active_transaction()`.
- **Kapasitas parkir**: disimpan sebagai baris di `parking_settings` (bukan hardcode) agar admin dapat menyesuaikan di kemudian hari tanpa migrasi, walau default yang dipakai sesuai skenario adalah 10.
