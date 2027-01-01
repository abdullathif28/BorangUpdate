#!/bin/bash
# Menampilkan daftar dulu, lalu bertanya sebelum mengubah apa pun.
# Membatalkan:  bash ~/pasang-betulkan/jalankan.sh kembalikan
SRC="$(cd "$(dirname "$0")" && pwd)"; APP="${PROYEK:-$HOME/public_html}"; . "$SRC/norm.sh"
F="$APP/resources/views/rekapitulasi/_raport.blade.php"
[ -f "$APP/artisan" ] || { echo "BERHENTI: file artisan tidak ada di $APP"; exit 1; }
if [ "$1" = kembalikan ]; then php "$SRC/betulkan.php" "$APP" kembalikan "$HOME"; exit; fi
php "$SRC/betulkan.php" "$APP" lihat "$HOME"; k=$?
[ $k = 3 ] && exit 0; [ $k = 0 ] || exit 1
case "$(norm "$F")" in f3e339be5acc512a735c4ad7da9e011c|f72bd160cbb5ec81b1cd3d2fae151d98) ;; *) echo "BERHENTI: tampilan raport di server berbeda. Belum ada yang diubah. Kirim foto pesan ini."; exit 1;; esac
echo; echo "BELUM ADA YANG DIUBAH."
read -r -p "Ketik YA lalu Enter untuk membetulkan, atau Enter saja untuk batal: " j
[ "$j" = YA ] || [ "$j" = ya ] || [ "$j" = Ya ] || { echo "Dibatalkan. Tidak ada yang diubah."; exit 0; }
cp -p "$F" "$SRC/_raport.lama" && cat "$SRC/_raport.blade.php" > "$F" || { echo "BERHENTI: tampilan raport gagal diperbarui. Nilai belum diubah."; exit 1; }
if ! php "$SRC/betulkan.php" "$APP" terapkan "$HOME"; then cat "$SRC/_raport.lama" > "$F"; exit 1; fi
(cd "$APP" && php artisan view:clear)
