<script src="{{ asset('template/src') }}/assets/libs/jquery/dist/jquery.min.js"></script>
<script src="{{ asset('template/src') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('template/src') }}/assets/js/sidebarmenu.js"></script>
<script src="{{ asset('template/src') }}/assets/js/app.min.js"></script>
<script src="{{ asset('template/src') }}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
<script src="{{ asset('template/src') }}/assets/libs/simplebar/dist/simplebar.js"></script>
<script src="{{ asset('template/src') }}/assets/js/dashboard.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="//cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.4/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.4/js/dataTables.buttons.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>

<script src="{{ asset('custom.js') }}"></script>
</script>
@stack('extraJS')

<script>
    $(function () {
        let isDown = false;
        let startX, startY;
        let currentX = 0;
        const $content = $("#top-bar-content");
        const $container = $("#top-bar");
        const $ul = $("#sidebarnav");

        let isHorizontalDrag = false;

        function startDrag(x, y) {
            isDown = true;
            startX = x;
            startY = y;
            isHorizontalDrag = false;
            $container.css("cursor", "grabbing");
        }

        function stopDrag() {
            isDown = false;
            $container.css("cursor", "grab");
        }

        function moveDrag(x, y) {
            if (!isDown) return;

            const dx = x - startX;
            const dy = y - startY;

            // deteksi arah
            if (!isHorizontalDrag && Math.abs(dx) > Math.abs(dy)) {
                isHorizontalDrag = true; // kunci ke horizontal
            }

            if (isHorizontalDrag) {
                startX = x; // update posisi X
                currentX += dx;

                const containerWidth = $container.width();
                const contentWidth = $ul[0].scrollWidth;
                const minTranslate = Math.min(0, containerWidth - contentWidth);
                const maxTranslate = 0;

                if (currentX > maxTranslate) currentX = maxTranslate;
                if (currentX < minTranslate) currentX = minTranslate;

                $content.css("transform", `translateX(${currentX}px)`);
            }

            startY = y; // tetap update Y buat next deteksi
        }

        // Mouse events
        $container.on("mousedown", e => startDrag(e.pageX, e.pageY));
        $(window).on("mouseup", stopDrag);
        $(window).on("mousemove", e => moveDrag(e.pageX, e.pageY));

        // Touch events
        $container.on("touchstart", e => {
            const touch = e.touches[0];
            startDrag(touch.pageX, touch.pageY);
        });
        $(window).on("touchend", stopDrag);
        $container.on("touchmove", e => {
            const touch = e.touches[0];
            moveDrag(touch.pageX, touch.pageY);

            if (isHorizontalDrag) {
                e.preventDefault(); // cuma cegah scroll default kalau memang drag horizontal
            }
        });

        $(".topbartoggler").click(function () {
            $("#top-bar").toggleClass("active");
        });


        // const editors = new Map(); // simpan semua editor agar bisa diakses nanti

        // // 🔹 Buat semua elemen dengan class .editor jadi CKEditor
        // document.querySelectorAll('.editor').forEach((el) => {
        //     ClassicEditor
        //         .create(el)
        //         .then(editor => {
        //             editors.set(el, editor); // simpan relasi textarea ↔ editor
        //             console.log('CKEditor ready', el.name);
        //         })
        //         .catch(error => console.error(error));
        // });


        // // 🔹 Sinkron otomatis ke semua editor sebelum form dikirim
        // document.addEventListener('submit', (e) => {
        //     // ambil semua textarea yang pakai CKEditor
        //     editors.forEach((editor, el) => {
        //         el.value = editor.getData(); // isi kembali ke textarea
        //     });
        // });
    });
</script>
