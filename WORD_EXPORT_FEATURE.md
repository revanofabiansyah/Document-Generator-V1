# Fitur Download Dokumen sebagai Word (.docx) - Format A4

## Deskripsi
Telah diimplementasikan fitur untuk mengunduh dokumen yang sudah diisi user sebagai file Word (.docx) dengan format A4, mempertahankan struktur dan styling yang sama seperti di preview A4 di aplikasi.

## Library yang Digunakan
- **PHPOffice/PHPWord** (v1.3.0) - Library untuk generate dokumen Word

## Perubahan yang Dibuat

### 1. Service Class Baru
**File:** `app/Services/WordDocumentGenerator.php`

- Class yang menangani konversi Document model menjadi Word document
- Mendukung:
  - Format A4 dengan margin default
  - Kop Surat (dengan styling: bold, italic, underline, font size)
  - Header (Judul, Nomor, Perihal, dll)
  - Body (Paragraf dengan formatting)
  - Footer (Tandatangan dengan layout 2 kolom)

**Method Utama:**
- `generate()` - Generate dokumen Word
- `download($filename)` - Output dokumen untuk di-download client

### 2. Update Controller
**File:** `app/Http/Controllers/UserDocumentController.php`

- Menambahkan import: `use App\Services\WordDocumentGenerator;`
- Update method `download($user, $document)` untuk:
  - Validasi ownership dokumen
  - Generate Word document menggunakan WordDocumentGenerator
  - Stream dokumen ke client untuk download

### 3. Update View
**File:** `resources/views/user/document-wizard.blade.php`

- Update function JavaScript `downloadAsWord()`
- Mengubah dari client-side HTML-to-Word menjadi server-side dengan PHPWord
- Tombol download akan mengirim GET request ke route download dengan automatic file delete setelah download

## Cara Penggunaan

### Untuk User:
1. Isi form dokumen di wizard hingga step 5 (Review)
2. Klik tombol "Download & Simpan" (berwarna hijau)
3. Pilih "Download sebagai Word"
4. File Word (.docx) akan langsung ter-download ke komputer

### Struktur Dokumen yang Di-generate:
```
[Kop Surat - Centered]
[Header - Centered]
[Body - Left Aligned]
[Footer - 2 Kolom untuk Tandatangan]
```

## Fitur Styling yang Dipertahankan
- **Font Size**: Custom font size untuk setiap bagian
- **Text Formatting**: Bold, Italic, Underline
- **Alignment**: Center untuk Kop/Header, Left untuk Body
- **Layout**: A4 dengan margin 0.75 inci
- **Line Spacing**: Proper spacing untuk readability

## Teknologi
- **PHPOffice/PhpWord** - Untuk generate .docx files
- **Temporary File Handling** - File di-generate di temp directory dan langsung dihapus setelah download
- **Laravel Response** - Menggunakan response()->download() dengan deleteFileAfterSend(true)

## Catatan Penting
1. File generator di server saja - lebih reliable daripada client-side
2. Struktur Word yang di-generate mengikuti exact structure dari preview A4
3. Temporary files otomatis dihapus setelah user download
4. Format filename: `{Document Title}_{Date}.docx`

## Testing
Untuk memastikan fitur berjalan dengan baik:
1. Login sebagai user
2. Pilih template dokumen
3. Isi semua field di wizard
4. Klik "Download & Simpan" → "Download sebagai Word"
5. Verifikasi file Word yang ter-download memiliki struktur yang benar

---

**Status:** ✅ Implementasi Selesai
**Date:** 01-01-2026
**PHP Version:** 8.2+
**Laravel Version:** 11.x
