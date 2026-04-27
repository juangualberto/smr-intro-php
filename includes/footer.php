  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.bundle.min.js"
    integrity="sha512-U1FqZMBCB6t2mQVYkhUEEA+S4mE8P8a0p0w7ZVveuk2K9L4YVFnRz7Qkh7pGNfL5D0q4OPM0pFOsXJ8EXB4m4w=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    const navbarCollapse = document.querySelector('#navbarBuscaminas');
    document.querySelectorAll('.navbar-nav a').forEach((link) => {
      link.addEventListener('click', () => {
        if (!window.bootstrap || !navbarCollapse) {
          return;
        }
        const collapse = bootstrap.Collapse.getInstance(navbarCollapse);
        if (collapse) {
          collapse.hide();
        }
      });
    });
  </script>
</body>
</html>
