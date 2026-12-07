<h1 align="center">Todo App</h1>

<table align="center">
  <tr>
    <th style="text-align: center;">NRP</th>
    <th style="text-align: center;">Nama</th>
    <th style="text-align: center;">Kelas</th>
  </tr>
  <tr>
    <td style="text-align: center;">5025251043</td>
    <td style="text-align: center;">Tri Zuyyina Rohmah</td>
    <td style="text-align: center;">PWEB A</td>
  </tr>
</table>

# [E07] The Surface Realm - Deployment

| Item | Keterangan |
|------|------------|
| **Live URL** | https://zuyyinarohmah-todo-app.great-site.net/ |
| **Tipe hosting** | Shared hosting |
| **Stack** | PHP + MySQL/MariaDB (frontend, REST API, dan database pada satu hosting) |

## Konfigurasi Environment

Seluruh kredensial dipindahkan ke file `.env` yang **tidak di-commit** (sudah masuk `.gitignore`). Template-nya ada di `.env.example`.

| Variabel | Fungsi |
|----------|--------|
| `DB_HOST` | Host database dari panel hosting |
| `DB_PORT` | Port database (default `3306`) |
| `DB_NAME` | Nama database di server |
| `DB_USER` | User database di server |
| `DB_PASS` | Password database di server |
| `TODO_API_KEY` | API key untuk REST API (gunakan string acak yang panjang) |

File `env.php` membaca `.env`, lalu `config.php` dan `auth.php` memakai nilainya. Environment variable asli dari panel hosting (jika ada) akan didahulukan.