<!-- js part -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

<script src="<?php echo base_url(); ?>assets/front/js/script.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const heading = document.getElementById("precisionHeading");

        document.querySelectorAll("#precisionTab button").forEach(button => {

            button.addEventListener("shown.bs.tab", function () {

                const newTitle = this.getAttribute("data-title");

                if (newTitle) {
                    heading.innerText = newTitle;
                }

            });

        });

    });
</script>
</body>

</html>