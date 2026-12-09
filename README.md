# Pertemuan 6 — Kapan Memilih `abstract class` vs `interface`

## Kapan Memilih `abstract class`
- Gunakan **`abstract class`** ketika beberapa class turunan memiliki **hubungan "adalah sebuah" (`is-a`)** yang erat dan berbagi **state/properti** atau **implementasi method bawaan** yang sama.
- Contoh: `BangunDatar` cocok sebagai `abstract class` karena seluruh bangun datar berada dalam satu keluarga konsep geometri dan dapat berbagi properti atau helper method bersama, sambil mewajibkan `luas()` dan `keliling()` diimplementasikan oleh tiap bentuk.

## Kapan Memilih `interface`
- Gunakan **`interface`** ketika ingin mendefinisikan **kontrak perilaku ("bisa melakukan apa" / capability)** yang dapat diterapkan oleh berbagai class dari hierarki yang berbeda, apalagi jika sebuah class perlu mengimplementasikan **lebih dari satu kontrak** (di PHP sebuah class hanya bisa `extends` satu class, tetapi bisa `implements` banyak `interface`).
- Contoh: `Notifikasi` cocok sebagai `interface` karena `Email`, `WhatsApp`, dan `Sms` memiliki cara pengiriman berbeda, tetapi semuanya memenuhi kontrak `kirim(string $pesan): string` sehingga dapat diproses secara polimorfis oleh `kirimSemua()`.
  
