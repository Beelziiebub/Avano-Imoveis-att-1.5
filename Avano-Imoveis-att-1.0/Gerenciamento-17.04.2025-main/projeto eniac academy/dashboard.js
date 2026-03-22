document.addEventListener("DOMContentLoaded", () => {
    const userList = document.getElementById("user-list");
    const logoutButton = document.getElementById("Logout") || document.getElementById("logout");
    const temaSelect = document.getElementById("tema");
    const exportButton = document.getElementById("export");

    // Verifica se o usuário está autenticado
    function checkAuth() {
        fetch("verificar_autenticacao.php", { credentials: "include" })
            .then(response => response.json())
            .then(data => {
                if (!data.autenticado) {
                    alert("Você precisa estar logado para acessar o Dashboard!");
                    window.location.href = "login.html";
                } else {
                    fetchUsers();
                    carregarConfiguracoes();
                }
            })
            .catch(error => {
                console.error("Erro na verificação de autenticação:", error);
                alert("Erro ao verificar autenticação. Tente novamente.");
            });
    }

    // Busca a lista de usuários
    function fetchUsers() {
        fetch("dashboard.php?users=true", {
            credentials: "include",
            headers: { "Accept": "application/json" }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderUsers(data.users);
                } else {
                    console.error("Erro ao buscar usuários:", data);
                }
            })
            .catch(error => {
                console.error("Erro ao buscar usuários:", error);
            });
    }

    // Renderiza os usuários na tabela
    function renderUsers(users) {
        if (!userList) return;
        userList.innerHTML = "";

        if (users.length === 0) {
            userList.innerHTML = "<tr><td colspan='3'>Nenhum usuário encontrado.</td></tr>";
            return;
        }

        users.forEach(user => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${user.id}</td>
                <td>${user.name}</td>
                <td>${user.email}</td>
            `;
            userList.appendChild(tr);
        });
    }

    // Botão de logout
    if (logoutButton) {
        logoutButton.addEventListener("click", () => {
            fetch("logout.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                credentials: "include"
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert("Você saiu da conta.");
                        window.location.href = "login.html";
                    } else {
                        alert("Erro ao sair. Tente novamente.");
                    }
                })
                .catch(error => {
                    console.error("Erro ao fazer logout:", error);
                    alert("Erro ao fazer logout. Tente novamente.");
                });
        });
    }

    // Carrega o tema salvo no banco
    function carregarConfiguracoes() {
        fetch("configuracoes.php", { method: "GET" })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.configuracoes?.tema) {
                    aplicarTema(data.configuracoes.tema);
                    if (temaSelect) temaSelect.value = data.configuracoes.tema;
                }
            })
            .catch(error => {
                console.error("Erro ao carregar configurações:", error);
            });
    }

    // Salva o tema escolhido
    function salvarConfiguracoes() {
        const tema = temaSelect?.value || "claro";
        fetch("configuracoes.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "tema=" + encodeURIComponent(tema)
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    aplicarTema(tema);
                }
            })
            .catch(error => {
                console.error("Erro ao salvar configurações:", error);
            });
    }

    // Aplica tema claro ou escuro
    function aplicarTema(tema) {
        document.body.classList.toggle("dark-mode", tema === "escuro");
        localStorage.setItem("dashboardTema", tema);
    }

    // Listener para mudança de tema
    if (temaSelect) {
        temaSelect.addEventListener("change", salvarConfiguracoes);
    }

    // Exporta a lista de usuários para CSV
    if (exportButton) {
        exportButton.addEventListener("click", () => {
            const rows = [["ID", "Nome", "Email"]];
            const userRows = document.querySelectorAll("#user-list tr");

            userRows.forEach(row => {
                const cols = row.querySelectorAll("td");
                if (cols.length === 3) {
                    const rowData = [
                        cols[0].innerText,
                        cols[1].innerText,
                        cols[2].innerText
                    ];
                    rows.push(rowData);
                }
            });

            const csvContent = rows.map(e => e.map(field => `"${field}"`).join(",")).join("\n");
            const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });

            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "usuarios.csv";
            link.style.display = "none";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    // Inicializa tudo
    checkAuth();
});
