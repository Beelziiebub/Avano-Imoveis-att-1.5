document.addEventListener("DOMContentLoaded", function () {
  const listaUsuarios = document.getElementById("lista-usuarios");
  const addUserForm = document.getElementById("add-user-form");

  // Carregar usuários automaticamente
  fetchUsers();

  function fetchUsers() {
    fetch("usuarios.php", { method: "GET" })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          renderUsers(data.users);
        }
      });
  }

  function renderUsers(users) {
    listaUsuarios.innerHTML = "";
    users.forEach(user => {
      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${user.id}</td>
        <td>${user.name}</td>
        <td>${user.email}</td>
        <td><button class="btn-delete" data-id="${user.id}">Excluir</button></td>
      `;
      listaUsuarios.appendChild(row);
    });
  }

  // Adicionar usuário manual
  addUserForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const nome = document.getElementById("nome").value;
    const email = document.getElementById("email").value;

    fetch("usuarios.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ add: true, name: nome, email: email })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        fetchUsers();
        addUserForm.reset();
      } else {
        alert(data.message);
      }
    });
  });

  // Excluir usuário
  listaUsuarios.addEventListener("click", function (e) {
    if (e.target.classList.contains("btn-delete")) {
      const id = e.target.dataset.id;
      fetch("usuarios.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ delete: true, id: id })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          fetchUsers();
        } else {
          alert(data.message);
        }
      });
    }
  });

  // Adicionar usuário anônimo ao abrir a página
  fetch("usuarios.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ add: true, name: "Anônimo", email: "anon@local" + Date.now() + ".com" })
  }).then(() => fetchUsers());
});
