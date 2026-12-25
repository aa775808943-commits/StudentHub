(function () {
    "use strict";

    const path = window.location.pathname.toLowerCase();
    const isAuth = path.endsWith("login.html") || path.endsWith("register.html");
    const appPages = ["dashboard.php", "admin.php", "students.php", "add_student.php", "edit_student.php"];
    const isApp = appPages.some((page) => path.endsWith(page));

    if (isAuth) {
        document.body.classList.add("auth-page");
        const card = document.createElement("div");
        card.className = "auth-card";
        card.append(...Array.from(document.body.childNodes));
        document.body.appendChild(card);
    }

    if (isApp) {
        document.body.classList.add("app-page");

        const brandTitle = path.endsWith("students.php")
            ? "Students"
            : path.endsWith("add_student.php")
                ? "Add Student"
                : path.endsWith("edit_student.php")
                    ? "Edit Student"
                    : path.endsWith("admin.php")
                        ? "Admin"
                        : "StudentHub";

        const nav = document.createElement("nav");
        nav.className = "app-nav";
        nav.setAttribute("aria-label", "Primary navigation");
        nav.innerHTML =
            '<div class="app-brand"><span class="app-brand-mark" aria-hidden="true">S</span><span>' +
            brandTitle +
            "</span></div>";

        const actions = document.createElement("div");
        actions.className = "nav-actions";

        if (!path.endsWith("dashboard.php")) {
            const dashboardLink = document.createElement("a");
            dashboardLink.href = "./dashboard.php";
            dashboardLink.textContent = "Dashboard";
            actions.appendChild(dashboardLink);
        }

        if (!path.endsWith("admin.php") && document.body.querySelector('a[href="./admin.php"]')) {
            const adminLink = document.querySelector('a[href="./admin.php"]');
            const existingLink = document.createElement("a");
            existingLink.href = "./admin.php";
            existingLink.textContent = "Admin";
            adminLink.replaceWith(existingLink);
            actions.appendChild(existingLink.cloneNode(true));
        }

        const logoutForm = document.querySelector('form[action="logout.php"], form[action="./logout.php"]');
        if (logoutForm) {
            const formMove = logoutForm.cloneNode(true);
            const button = formMove.querySelector("button");
            if (button) button.textContent = "Log out";
            actions.appendChild(formMove);
            logoutForm.remove();
        }

        nav.appendChild(actions);
        document.body.insertBefore(nav, document.body.firstChild);
    }

    const h1 = document.querySelector("h1");
    if (h1 && isApp) {
        const card = document.createElement("main");
        card.className = "page-card";

        let cursor = h1;
        const nodes = [];
        while (cursor && cursor !== document.querySelector(".app-nav")) {
            nodes.push(cursor);
            cursor = cursor.nextSibling;
        }

        if (nodes.length) {
            h1.parentNode.insertBefore(card, h1);
            nodes.forEach((node) => card.appendChild(node));
        }
    }

    if (document.querySelector("table")) {
        const table = document.querySelector("table");
        table.removeAttribute("border");
        table.removeAttribute("cellpadding");
        const wrap = document.createElement("div");
        wrap.className = "table-wrap";
        table.parentNode.insertBefore(wrap, table);
        wrap.appendChild(table);

        const headers = Array.from(table.querySelectorAll("thead th")).map((th) => th.textContent.trim());
        table.querySelectorAll("tbody tr").forEach((row) => {
            Array.from(row.querySelectorAll("td")).forEach((cell, index) => {
                cell.setAttribute("data-label", headers[index] || "");
                if (headers[index] === "Actions") cell.classList.add("actions-cell");
            });
        });

        const count = document.querySelector(".student-count");
        if (!count) {
            const paragraphs = Array.from(document.querySelectorAll("p"));
            const countParagraph = paragraphs.find((p) => /total student/i.test(p.textContent));
            if (countParagraph) {
                countParagraph.className = "student-count";
            }
        }
    }

    if (document.querySelector("form") && (path.endsWith("add_student.php") || path.endsWith("edit_student.php"))) {
        const form = document.querySelector("form");
        form.classList.add("form-grid");
        Array.from(form.querySelectorAll("label")).forEach((label) => {
            const control = label.nextElementSibling;
            if (control && (control.matches("input") || control.matches("select"))) {
                const field = document.createElement("div");
                field.className = "form-field";
                label.parentNode.insertBefore(field, label);
                field.appendChild(label);
                field.appendChild(control);
            }
        });

        form.querySelectorAll("br").forEach((breakTag) => breakTag.remove());
        const backLink = Array.from(document.querySelectorAll("a")).find((link) =>
            /back to/i.test(link.textContent)
        );
        if (backLink) {
            const actions = document.createElement("div");
            actions.className = "form-actions full-width";
            const submit = form.querySelector('button[type="submit"]');
            if (submit) actions.appendChild(submit);
            const movedLink = backLink.cloneNode(true);
            actions.appendChild(movedLink);
            backLink.remove();
            form.appendChild(actions);
        }
    }

    document.querySelectorAll('input[type="password"]').forEach((password) => {
        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "password-toggle";
        toggle.setAttribute("aria-label", "Show password");
        toggle.textContent = "Show";
        toggle.addEventListener("click", () => {
            const isHidden = password.type === "password";
            password.type = isHidden ? "text" : "password";
            toggle.textContent = isHidden ? "Hide" : "Show";
            toggle.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
        });
        password.parentNode.classList.add("password-field");
        password.parentNode.appendChild(toggle);
    });
})();
