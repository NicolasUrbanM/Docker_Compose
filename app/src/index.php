<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cadastro de Pessoas</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, -apple-system, sans-serif;
      background: #f5f5f4;
      color: #1c1c1c;
      min-height: 100vh;
      padding: 2rem 1rem;
    }

    .wrapper { max-width: 700px; margin: 0 auto; }

    h1 { font-size: 1.4rem; font-weight: 600; margin-bottom: 0.2rem; }

    .subtitle { font-size: 0.85rem; color: #6b6b6b; margin-bottom: 2rem; }

    .card {
      background: #fff;
      border: 1px solid #e4e4e4;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .card-label {
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #9a9a9a;
      margin-bottom: 1rem;
    }

    .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .field { display: flex; flex-direction: column; gap: 0.3rem; }
    .field.full { grid-column: 1 / -1; }

    label { font-size: 0.78rem; font-weight: 500; color: #444; }

    input[type="text"] {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 0.55rem 0.75rem;
      font-size: 0.9rem;
      font-family: inherit;
      color: #1c1c1c;
      background: #fafafa;
      transition: border-color 0.15s, box-shadow 0.15s;
      outline: none;
    }

    input[type="text"]:focus {
      border-color: #555;
      box-shadow: 0 0 0 3px rgba(0,0,0,0.06);
      background: #fff;
    }

    input::placeholder { color: #bbb; }

    button.btn-cadastrar {
      margin-top: 1rem;
      width: 100%;
      padding: 0.7rem;
      background: #1c1c1c;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 500;
      font-family: inherit;
      cursor: pointer;
      transition: background 0.15s;
    }

    button.btn-cadastrar:hover { background: #333; }

    #msg { font-size: 0.82rem; margin-top: 0.75rem; min-height: 1.2rem; text-align: center; }
    #msg.ok  { color: #1a7f4b; }
    #msg.err { color: #b91c1c; }

    table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }

    thead th {
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: #9a9a9a;
      text-align: left;
      padding: 0 0.75rem 0.6rem;
      border-bottom: 1px solid #eee;
    }

    tbody tr { border-bottom: 1px solid #f0f0f0; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fafafa; }

    tbody td { padding: 0.65rem 0.75rem; color: #2c2c2c; vertical-align: middle; }
    td.id-col { color: #bbb; font-size: 0.78rem; }

    button.btn-rem {
      background: none;
      border: 1px solid #e4e4e4;
      border-radius: 6px;
      padding: 0.3rem 0.6rem;
      font-size: 0.75rem;
      color: #888;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.15s;
    }

    button.btn-rem:hover { border-color: #f87171; color: #b91c1c; background: #fff5f5; }

    .empty { text-align: center; padding: 2rem; color: #bbb; font-size: 0.85rem; }

    @media (max-width: 500px) { .fields { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<div class="wrapper">

  <h1>Cadastro de Pessoas</h1>
  <p class="subtitle">Nome, sobrenome e endereço — salvo em banco de dados.</p>

  <div class="card">
    <div class="card-label">Novo cadastro</div>
    <div class="fields">
      <div class="field">
        <label for="nome">Nome</label>
        <input type="text" id="nome" placeholder="João"/>
      </div>
      <div class="field">
        <label for="sobrenome">Sobrenome</label>
        <input type="text" id="sobrenome" placeholder="Silva"/>
      </div>
      <div class="field full">
        <label for="endereco">Endereço</label>
        <input type="text" id="endereco" placeholder="Rua das Flores, 123 – Jaraguá do Sul, SC"/>
      </div>
    </div>
    <button class="btn-cadastrar" onclick="cadastrar()">Cadastrar</button>
    <div id="msg"></div>
  </div>

  <div class="card">
    <div class="card-label">Pessoas cadastradas</div>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nome</th>
          <th>Sobrenome</th>
          <th>Endereço</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="lista">
        <tr><td colspan="5"><div class="empty">Carregando...</div></td></tr>
      </tbody>
    </table>
  </div>

</div>

<script>
  const API = 'api.php';

  function msg(texto, tipo) {
    const el = document.getElementById('msg');
    el.textContent = texto;
    el.className = tipo;
    if (texto) setTimeout(() => el.textContent = '', 3000);
  }

  async function listar() {
    try {
      const res = await fetch(API + '?action=listar');
      const dados = await res.json();
      const tbody = document.getElementById('lista');

      if (!dados.length) {
        tbody.innerHTML = '<tr><td colspan="5"><div class="empty">Nenhum cadastro ainda.</div></td></tr>';
        return;
      }

      tbody.innerHTML = dados.map(p => `
        <tr>
          <td class="id-col">${p.id}</td>
          <td>${esc(p.nome)}</td>
          <td>${esc(p.sobrenome)}</td>
          <td>${esc(p.endereco)}</td>
          <td><button class="btn-rem" onclick="remover(${p.id})">Remover</button></td>
        </tr>
      `).join('');
    } catch (e) {
      document.getElementById('lista').innerHTML =
        '<tr><td colspan="5"><div class="empty">Erro ao carregar.</div></td></tr>';
    }
  }

  async function cadastrar() {
    const nome      = document.getElementById('nome').value.trim();
    const sobrenome = document.getElementById('sobrenome').value.trim();
    const endereco  = document.getElementById('endereco').value.trim();

    if (!nome || !sobrenome || !endereco) { msg('Preencha todos os campos.', 'err'); return; }

    const res  = await fetch(API + '?action=cadastrar', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nome, sobrenome, endereco })
    });
    const data = await res.json();

    if (data.sucesso) {
      msg('Cadastrado com sucesso!', 'ok');
      document.getElementById('nome').value = '';
      document.getElementById('sobrenome').value = '';
      document.getElementById('endereco').value = '';
      listar();
    } else {
      msg(data.erro || 'Erro ao cadastrar.', 'err');
    }
  }

  async function remover(id) {
    if (!confirm('Remover este cadastro?')) return;
    const res  = await fetch(API + '?action=deletar&id=' + id, { method: 'DELETE' });
    const data = await res.json();
    if (data.sucesso) listar();
  }

  function esc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  listar();
</script>
</body>
</html>
