# Samakan format file sebelum dibandingkan (akhir baris, spasi, dan baris change-password yang mungkin sudah dinonaktifkan)
norm() { tr -d '\r' < "$1" | sed -e 's/[[:space:]]*$//' -e 's#^[[:space:]]*//*[[:space:]]*\(Route::.*change-password\)#    \1#' | sed -e '$a\' | md5sum | cut -d' ' -f1; }
