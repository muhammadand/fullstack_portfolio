# API Scalify Office: Jual Jasa Website, Automation & Konten Autopilot

Semua request memakai header `Authorization: Bearer <SCALIFY_OFFICE_TOKEN>` (token yang sama dengan API review card).
Base URL: `https://scalifyintellegence.my.id/api/scalify-office`

## Alur closing di WhatsApp

1. Prospek tanya harga → `GET /services`, kirim paket yang cocok.
2. Prospek tertarik → `POST /service-quotes`, kirim `wa_message` (sudah berisi fitur, total, DP, dan ajakan "kabari saja" — pelanggan tidak disuruh mengetik kata tertentu).
3. Prospek setuju (dengan kata apa pun) → `POST /service-orders`, kirim gambar QRIS dari `invoice.qris_payload`.
4. Owner cek uang masuk → `POST /service-orders/{order_id}/confirm` → status `dp_paid` (atau `paid` kalau lunas).
5. Project selesai → `POST /service-orders/{order_id}/settlement`, kirim `wa_message` + QRIS pelunasan → owner cek → `confirm` lagi → `paid`.

## Aturan harga (sumber: `app/Support/ServiceCatalog.php`)

| Kode | Setup | Berulang |
|---|---|---|
| `website_silver` | Rp700.000 | Rp500rb/tahun |
| `website_gold` | Rp1.600.000 | Rp600rb/tahun |
| `website_diamond` | Rp2.000.000 | Rp1jt/tahun |
| `website_platinum` | Rp3.000.000 | 50%/tahun |
| `automation_starter` | Rp1.500.000 | Rp300rb/bulan |
| `automation_growth` | Rp3.500.000 | Rp750rb/bulan |
| `automation_business` | Rp7.500.000 | Rp1,5jt/bulan |
| `automation_custom` | mulai Rp15jt | konsultasi (tidak bisa dipesan lewat API) |
| `konten_starter` | Rp1.500.000 | Rp1,5jt/bulan (kontrak min. 3 bulan) |
| `konten_growth` | Rp3.000.000 | Rp3,5jt/bulan (kontrak min. 3 bulan) |
| `konten_custom` | mulai Rp7,5jt | mulai Rp6jt/bulan, konsultasi (tidak bisa dipesan lewat API) |

- Maks. 1 paket per kategori (website, automation, konten autopilot) per order.
- Konten Autopilot = sistem Scalify Office untuk brand klien: konten AI harian + autopost semua platform + bot WA + laporan.
- Paket juga tampil di website (beranda `#paket-autopilot` dan `/service`) dari sumber yang sama.
- Website Gold/Diamond/Platinum + automation → diskon 20% biaya setup automation.
- `extra_discount_percent` (opsional) maks. 10% untuk closing.
- `payment_type`: `dp` (50%, dibulatkan ke atas per Rp1.000; default) atau `full`.

## Contoh

```bash
curl -X POST "https://scalifyintellegence.my.id/api/scalify-office/service-quotes" \
  -H "Authorization: Bearer $SCALIFY_OFFICE_TOKEN" -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"business_name":"Klinik Sehat","packages":["website_gold","automation_growth"]}'
```

```bash
curl -X POST "https://scalifyintellegence.my.id/api/scalify-office/service-orders" \
  -H "Authorization: Bearer $SCALIFY_OFFICE_TOKEN" -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"business_name":"Klinik Sehat","customer_name":"Bu Rina","phone":"081234567890","packages":["website_gold","automation_growth"],"payment_type":"dp"}'
```

Respons order (ringkas):

```json
{
  "success": true,
  "data": {
    "order_id": "SVC-261130-AB12C",
    "total": 4400000,
    "paid_amount": 0,
    "remaining": 4400000,
    "payment_status": "pending",
    "invoice": { "stage": "dp", "amount": 2200000, "status": "pending", "qris_payload": "000201...", "expires_at": "..." },
    "wa_message": "*Penawaran Scalify Intelligence untuk Klinik Sehat* ..."
  }
}
```

```bash
curl -X POST "https://scalifyintellegence.my.id/api/scalify-office/service-orders/SVC-261130-AB12C/confirm" \
  -H "Authorization: Bearer $SCALIFY_OFFICE_TOKEN" -H "Accept: application/json"
```

`confirm` aman dipanggil berulang (tidak menghitung pembayaran dua kali). QRIS memakai nominal pas tanpa kode unik
karena pembayaran dicek manual oleh owner.

## Demo website untuk prospek

`POST /demo-websites` — body: `business_name`, `phone` (wajib), `business_type`, `city`, `rating`, `reviews`, `address`, `maps_url` (opsional).
Jenis usaha dicocokkan ke template kategori (`cafe`, `klinik`, `lpk`, `parfum`, `rental-mobil`, `sport`, `travel`, `wedding`, `skripsi-ecommerce`);
kalau tidak ada yang cocok dipakai template `umum` (company profile netral yang diisi data Google Maps) dan respons `matched: false`.
Satu demo per nomor + nama usaha (dipanggil ulang = dipakai ulang). Respons: `landing_url` (contoh website), `proposal_url` (paket & harga).
