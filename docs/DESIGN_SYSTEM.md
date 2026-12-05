# SI-TANI Design System

Panduan resmi token visual, tipografi, grid, aset, dan komponen antarmuka untuk seluruh halaman **SI-TANI**.

---

## 1. Palet Warna Resmi

### Brand / Primary (Forest Green)

- `brand-900` (`#163D2B`) — Hover tombol utama & aksen gelap
- `brand-800` (`#205438`) — Primary brand & focus ring
- `brand-600` (`#438B5D`) — Aksen sekunder brand
- `brand-100` (`#EAF2EC`) — Latar lembut brand

### Konteks Petani / Penjual (Olive)

- `farmer-700` (`#526F35`) — Primary Petani (hover `#3F5728`)
- `farmer-500` (`#6B9B45`) — Aksen Petani
- `farmer-100` (`#EAF0E2`) — Latar banner/panel Petani

### Konteks Pedagang / Pembeli (Blue)

- `trader-800` (`#245C83`) — Primary Pedagang (hover `#1B4664`)
- `trader-500` (`#3478A8`) — Aksen Pedagang
- `trader-100` (`#EAF2FA`) — Latar banner/panel Pedagang

### Neutral

- `neutral-900` (`#202923`) — Teks utama
- `neutral-700` (`#46514A`) — Teks sekunder
- `neutral-500` (`#737D75`) — Teks tersier / placeholder
- `neutral-200` (`#E4E8E3`) — Border default
- `neutral-50` (`#F5F7F4`) — Latar halaman default
- `neutral-0` (`#FFFFFF`) — Permukaan kartu / modal

### Functional / Semantic

- `success` (`#23834B`) — Status berhasil / aktif / disetujui / lunas
- `warning` (`#B7791F`) — Status menunggu / peringatan
- `error` (`#C43D3D`) — Status ditolak / ditutup / aksi destruktif
- `info` (`#3478B9`) — Status informatif / siap dimulai

---

## 2. Tipografi

- **Heading (`font-heading`):** `Plus Jakarta Sans` (weight `600`, `700`)
    - `H1`: `40px` / line-height `120%` (`text-[40px] leading-[1.2]`)
    - `H2`: `32px` / line-height `125%` (`text-[32px] leading-[1.25]`)
    - `H3`: `24px` / line-height `130%` (`text-[24px] leading-[1.3]`)
    - `H4`: `20px` / line-height `130%` (`text-[20px] leading-[1.3]`)
    - `H5`: `18px` / line-height `140%` (`text-[18px] leading-[1.4]`)
    - `H6`: `16px` / line-height `140%` (`text-[16px] leading-[1.4]`)
- **Body & Tombol (`font-sans`):** `Inter` (weight `400`, `500`, `600`)
    - `Large`: `18px` (`text-[18px]`)
    - `Paragraph`: `16px` (`text-[16px]`)
    - `Small`: `14px` (`text-[14px]`)
    - `X-Small`: `12px` (`text-[12px]`)
- **Angka Bobot & Nominal (`tabular-nums`):** Seluruh angka bobot (`kg`) dan nominal Rupiah (`Rp`) wajib menggunakan `tabular-nums` agar kolom dan angka sejajar presisi.

---

## 3. Grid Responsif

| Breakpoint                |  Kolom   |   Margin Samping    |       Gutter        |
| :------------------------ | :------: | :-----------------: | :-----------------: |
| Mobile (`< 640px`)        | 4 kolom  |   `16px` (`px-4`)   |  `16px` (`gap-4`)   |
| Tablet (`640px – 1023px`) | 8 kolom  | `32px` (`sm:px-8`)  | `20px` (`sm:gap-5`) |
| Desktop (`>= 1024px`)     | 12 kolom | `80px` (`lg:px-20`) | `24px` (`lg:gap-6`) |

---

## 4. Aset Visual & Komponen UI (`resources/views/components/ui/`)

### Logo (`public/images/logo/`)

- Horizontal: `Horizontal_Emerald.png`, `Horizontal_Dark.png`, `Horizontal_Reversed.png`
- Vertikal: `Vertical_Emerald.png`, `Vertical_Dark.png`, `Vertical_Reversed.png`
- Ikon/Mark: `Logo_Emerald.png`, `Logo_Dark.png`, `Logo_Reversed.png`

### Ikon (`<x-ui.icon />`)

- Memuat SVG dari `public/icons/flaticon/fi-br-{nama}.svg` secara inline dengan pewarnaan `currentColor` (`text-*`) dan ukuran `w-* h-*`.
- Contoh: `<x-ui.icon name="leaf" class="w-5 h-5 text-brand-800" />`

### Tombol (`<x-ui.button />`)

- `context`: `brand` (`#205438` -> `#163D2B`), `farmer` (`#526F35` -> `#3F5728`), `trader` (`#245C83` -> `#1B4664`)
- `variant`: `primary` (solid) | `secondary` (outline `#E4E8E3`, latar `#FFFFFF`, hover `#F5F7F4`) | `danger` (`#C43D3D`)
- `size`: `lg` (`h-10 px-4 rounded-[6px] text-[14px]`, ikon `18px`), `md` (`h-8 px-3 rounded-[6px] text-[14px]`, ikon `16px`), `sm` (`h-6 px-2 rounded-[4px] text-[12px]`, ikon `14px`)
- Font `Inter` Medium (`font-medium`), jarak ikon-teks `gap-2` (`8px`), focus ring `#205438`, dan dukungan state `disabled`.

### Badge Status (`<x-ui.status-badge />`)

- **Komoditas (`type="commodity"`):** `open` (`#23834B`), `closed` (`#C43D3D`)
- **Tawaran:** `pending` (`#B7791F`), `approved` (`#23834B`), `rejected` (`#C43D3D`)
- **Periode Rekap:** `ready` (`#3478B9`), `active` (`#23834B`), `closed` (`#B7791F`), `paid` (`#23834B`)

### Kartu (`<x-ui.card />`)

- Latar `#FFFFFF` (`bg-neutral-0`), border `1px solid #E4E8E3` (`border border-neutral-200`), sudut `rounded-xl`.

### Input & Text Area (`<x-ui.input />` & `<x-ui.textarea />`)

- Prop: `label`, `name`, `placeholder`, `value`, `error`, `disabled`, `required` (ditambah `type` pada `input`, `rows` pada `textarea`).
- Label `Inter` 12px `#46514A`; kotak `bg-[#FFFFFF] rounded-[6px] border-[#E4E8E3]`, hover `#737D75`, focus `ring-2 ring-[#205438]/20 border-[#205438]`, error `#C43D3D` beserta pesan error `#C43D3D` di bawah, disabled `bg-[#E4E8E3] text-[#737D75]`.

### Dropdown / Select (`<x-ui.select />`)

- Prop: `label`, `name`, `options`, `selected`, `placeholder`, `error`, `disabled`, `required`.
- Ikon panah `<x-ui.icon name="angle-down" />`, mendukung state Default, Hover (`#737D75`), Focused (`#205438`), Open (`#FFFFFF` + hover `#E4E8E3` + item terpilih `#EAF2EC`), Error (`#C43D3D`), dan Disabled (`#E4E8E3`).

### Checkbox, Radio & Toggle (`<x-ui.checkbox />`, `<x-ui.radio />`, `<x-ui.toggle />`)

- **Checkbox:** sudut `rounded-[4px]`, unchecked `#737D75`, checked `#205438` + centang putih, focus ring `#205438`/20, disabled `#9CA3AF`.
- **Radio:** lingkaran penuh, unchecked `#737D75`, checked border & titik tengah `#205438`, focus ring `#205438`/20.
- **Toggle Switch:** pill kecil, off `#E4E8E3` + bulatan putih, on `#205438` + bulatan putih, focus ring `#205438`/20.

### Breadcrumb, Underline Tabs, Segmented Pills & Pagination

- **Breadcrumb (`<x-ui.breadcrumb />`):** Link sebelumnya `#205438`, pemisah `/` `#737D75`, halaman aktif `#46514A`.
- **Underline Tabs (`<x-ui.tabs />`):** Label + counter badge (`00`). Default `#46514A` / badge `#9CA3AF`, hover `#438B5D` / badge `#438B5D`, active `#205438` + garis bawah `#205438` + badge `#205438` teks putih.
- **Segmented Pills (`<x-ui.pills />`):** Wadah `#E4E8E3` (`rounded-[6px] p-1`), aktif `#FFFFFF` teks `#202923` dan badge `#205438`.
- **Pagination (`<x-ui.pagination />`):** Panah `angle-left` / `angle-right`, nomor default `#202923`, hover `#EAF2EC` teks `#205438`, aktif `#205438` teks `#FFFFFF` (`rounded-[6px]`).

### Date Picker (`<x-ui.date-picker />`)

- Komponen Alpine.js dengan mode `day`, `month`, `year`, dan `range` (2 bulan berdampingan).
- Tanggal terpilih `#205438` teks putih (`rounded-[6px]`), rentang di antaranya `#EAF2EC` teks `#202923`, navigasi `<x-ui.icon name="angle-left" />` dan `<x-ui.icon name="angle-right" />`.
