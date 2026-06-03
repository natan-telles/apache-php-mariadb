<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Clientes Pro</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://w3.org viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">
    <!-- Importa o arquivo CSS local de forma limpa e offline -->
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <header>
            <div><h1>👥 Painel Administrativo de Guaratinguetá</h1></div>
            <div class="badge"><span class="pulse"></span>Ambiente Docker Ativo</div>
            <img src="bandeira.webp" alt="" width=100 height=100>
        </header>

        <div class="grid">
            <!-- Formulário -->
            <div class="card">
                <h2 class="card-title">Novo Cadastro</h2>
                <form id="clientForm">
                    <div class="form-group">
                        <label>Nome Completo</label>
                        <input type="text" id="nome" required placeholder="Ex: João Silva">
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" id="email" required placeholder="joao@empresa.com">
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="text" id="telefone" required placeholder="(11) 99999-9999">
                    </div>
                    <button type="submit">Adicionar à Lista</button>
                </form>
            </div>

            <!-- Tabela -->
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                    <h2 class="card-title" style="margin: 0;">Clientes Ativos</h2>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th style="padding-left: 1.5rem;">Perfil</th>
                                <th>Contato</th>
                                <th style="text-align: right; padding-right: 1.5rem;">Ações</th>
                            </tr>
                        </thead>
                        <tbody id="listaClientes"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function carregarClientes() {
            try {
                const res = await fetch('api.php');
                const clientes = await res.json();
                const tbody = document.getElementById('listaClientes');
                tbody.innerHTML = '';

                if (!clientes || clientes.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="3" class="empty-state"><div class="empty-icon">📂</div><div>Nenhum cliente encontrado</div></td></tr>`;
                    return;
                }

                clientes.forEach(c => {
                    tbody.innerHTML += `
                        <tr>
            <td style="padding-left: 1.5rem;">
                <div class="profile-cell">
                    <!-- A imagem agora ganha a classe avatar e a propriedade object-fit -->
                    <img src="linus.webp" class="avatar" alt="${c.nome}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    
                    <!-- Letras de segurança caso a imagem falhe ou não exista -->
                    <div class="avatar" style="display: none;">${c.nome.charAt(0)}</div>
                    
                    <div>
                        <div class="client-name">${c.nome}</div>
                        <div class="client-id">ID: #${c.id}</div>
                    </div>
                </div>
            </td>
            <td>
                <div class="client-email">${c.email}</div>
                <div class="client-phone">📞 ${c.telefone}</div>
            </td>
            <td style="text-align: right; padding-right: 1.5rem;">
                <button onclick="deletarCliente(${c.id})" class="btn-delete">Excluir</button>
            </td>
        </tr>`;
                });
            } catch (err) { console.error(err); }
        }

        document.getElementById('clientForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            btn.disabled = true; btn.innerText = 'Salvando...';
            
            const dados = {
                nome: document.getElementById('nome').value,
                email: document.getElementById('email').value,
                telefone: document.getElementById('telefone').value
            };

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dados)
                });
                if((await res.json()).status === 'success') {
                    document.getElementById('clientForm').reset();
                    await carregarClientes();
                }
            } catch(e) { alert("Erro ao salvar."); }
            finally { btn.disabled = false; btn.innerText = 'Adicionar à Lista'; }
        });

        async function deletarCliente(id) {
            if (!confirm('Excluir registro?')) return;
            try {
                const res = await fetch('api.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                if((await res.json()).status === 'success') await carregarClientes();
            } catch(e) { alert("Erro ao excluir."); }
        }

        carregarClientes();
    </script>
</body>
</html>
