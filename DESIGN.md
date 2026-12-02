# DESIGN.md - ClassTime

## Direction

- **Product**: ClassTime, ruang belajar digital untuk jadwal pelajaran, ujian, kalender akademik, dan admin sekolah.
- **Audience**: Siswa dan admin sekolah di lingkungan pendidikan Indonesia; perlu jelas, tenang, dan cepat dipindai.
- **Visual language**: Clean academic interface dengan nuansa biru laut yang tenang, permukaan putih, dan hierarki informasi yang tegas.
- **Dial**: ENERGY 2 / RHYTHM 2 / MOTION 1

## Identity

- **Palette (2 core + 1 accent + neutrals)**: Core `#10294b` (ink/navy), `#eef5fb` (soft surface). Accent `#1f7bc4` (action/link). Neutrals white/gray untuk latar dan teks.
- **Typography**: DM Sans. Alasan: sans-serif humanis yang mudah dibaca di ukuran UI, ramah untuk konteks sekolah, dan tetap rapi untuk data/jadwal.
- **Mood**: Teratur, dapat dipercaya, ringan, tidak ramai.

## Decision Reasons (R-31)

- **Palette**: Biru navy + biru aksi memberi nuansa akademik yang tenang dan kontras jelas untuk navigasi/status.
- **Layout**: Sidebar tetap + konten berbasis panel karena pengguna sering berpindah antar modul jadwal/ujian/admin.
- **Typography**: DM Sans dipilih karena keterbacaan tinggi di label, tabel, dan teks Indonesia.
- **Spacing**: Skala jarak 8/12/16/24/32px untuk ritme konsisten dan scanability.
- **Cards/panels**: Panel dipakai untuk mengelompokkan data operasional; bukan dekorasi, tapi wadah konten.
- **Icons/initials**: Inisial huruf dipakai saat tidak ada ikon produk nyata, agar tetap informatif tanpa aset palsu.
- **Motion**: MOTION 1, hanya hover/focus/transition singkat untuk feedback; tanpa animasi dekoratif berulang.