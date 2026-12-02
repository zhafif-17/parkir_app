    </div><!-- /.main-content -->
</div><!-- /.flex-grow-1 -->
</div><!-- /.d-flex -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('appSidebar');
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebarClose = document.querySelector('.sidebar-close');
    const content = document.querySelector('.flex-grow-1');
    const topbar = document.querySelector('.topbar');
    const mainContent = document.querySelector('.main-content');
    const sidebarViewport = window.matchMedia('(max-width: 767.98px)');
    let isSidebarViewport = sidebarViewport.matches;

    function setSidebarOpen(open, restoreFocus) {
        const isOpen = sidebarViewport.matches && open;
        document.body.classList.toggle('sidebar-open', isOpen);
        sidebarToggle.setAttribute('aria-expanded', String(isOpen));
        sidebar.inert = sidebarViewport.matches && !isOpen;
        topbar.inert = isOpen;
        mainContent.inert = isOpen;

        if (isOpen) {
            sidebarClose.focus();
        } else if (restoreFocus && sidebarViewport.matches) {
            sidebarToggle.focus();
        }
    }

    setSidebarOpen(false, false);

    sidebarToggle.addEventListener('click', function () {
        setSidebarOpen(!document.body.classList.contains('sidebar-open'), false);
    });
    sidebarClose.addEventListener('click', function () {
        setSidebarOpen(false, true);
    });
    content.addEventListener('click', function (event) {
        if (sidebarViewport.matches && document.body.classList.contains('sidebar-open') && event.target === content) {
            setSidebarOpen(false, true);
        }
    });
    document.addEventListener('keydown', function (event) {
        if (!sidebarViewport.matches || !document.body.classList.contains('sidebar-open')) {
            return;
        }

        if (event.key === 'Escape') {
            setSidebarOpen(false, true);
            return;
        }

        if (event.key === 'Tab') {
            const focusable = sidebar.querySelectorAll('a[href], button:not([disabled])');
            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    function syncSidebarViewport() {
        const nextIsSidebarViewport = sidebarViewport.matches;
        if (nextIsSidebarViewport === isSidebarViewport) {
            return;
        }
        isSidebarViewport = nextIsSidebarViewport;
        const activeElement = document.activeElement;
        setSidebarOpen(false, false);
        if (nextIsSidebarViewport && sidebar.contains(activeElement)) {
            sidebarToggle.focus();
        } else if (!nextIsSidebarViewport && activeElement === sidebarClose) {
            sidebar.querySelector('a[href]').focus();
        }
    }

    sidebarViewport.addEventListener('change', syncSidebarViewport);
    window.addEventListener('resize', syncSidebarViewport);
</script>
</body>
</html>
