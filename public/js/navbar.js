$(document).ready(function () {
    const normalizePath = (path) => path.replace(/\/+$/, "") || "/";
    const currentPath = normalizePath(window.location.pathname);

    $("#navbarNav a.nav-link").each(function () {
        const linkPath = normalizePath(new URL(this.href, window.location.origin).pathname);
        const isActive = currentPath === linkPath || currentPath.startsWith(linkPath + "/");

        $(this).toggleClass("active, text-primary", isActive);
        if (isActive) {
            $(this).attr("aria-current", "page");
        } else {
            $(this).removeAttr("aria-current");
        }
    });
});
