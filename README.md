# 💊 Sistema de Gerenciamento de Estoque de Farmácia — PharmaStock

[![Testes](https://github.com/MatheusHenrique09/pharmacy-inventory-system/actions/workflows/tests.yml/badge.svg)](https://github.com/MatheusHenrique09/pharmacy-inventory-system/actions/workflows/tests.yml)

Aplicação CRUD completa desenvolvida para gestão e controle de estoque de medicamentos, focada em alertas automatizados de validade e estoque, interface responsiva e validações sólidas no backend.

---

## 🎬 Demonstração do Projeto

![Demonstração do Sistema](assets/demo.gif)

Listagem, filtros por status, ordenação, busca, validação no backend e categorias.

| Medicamentos | Categorias | Celular |
|---|---|---|
| ![Lista](docs/capturas/lista.png) | ![Categorias](docs/capturas/categorias.png) | ![Celular](docs/capturas/celular.png) |

![Movimentações](docs/capturas/movimentacoes.png)

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.2+ / Laravel 12
- **Banco de Dados:** SQLite
- **Frontend:** Blade, Bootstrap 5.3 & Bootstrap Icons
- **Arquitetura:** MVC (Models, Views e Controllers) com Eloquent ORM

---

## 📌 Funcionalidades e Destaques Técnicos

- 🔐 **Login:** rotas protegidas; o cadastro público vem desligado (`ALLOW_REGISTRATION=true` para ligar).
- 🗃️ **Exclusão segura:** medicamentos excluídos saem da lista, mas o histórico continua disponível e eles podem ser restaurados.
- 🔄 **Movimentação de Estoque:** entradas e saídas com motivo, usuário e histórico; a saída nunca passa do saldo.
- 🗂️ **Categorias e Painel de Status:** cadastro de categorias, cards com filtros (estoque baixo, vencendo, vencidos) e ordenação por coluna.
- 💊 **Listagem e Busca Dinâmica:** Tabela responsiva com paginação nativa do Laravel e filtro dinâmico por nome de medicamento, fabricante ou lote.
- ⚠️ **Sistema Automatizado de Alertas:**
  - **Estoque Baixo:** Destaque visual automático quando a quantidade cai abaixo do estoque mínimo configurado.
  - **Validade Próxima / Vencidos:** Badges de alerta para medicamentos vencidos ou a vencer nos próximos 30 dias.
- ➕ **Cadastro e Edição Segura:** Preenchimento de dados com pré-carregamento dinâmico na edição e preservação de campos via `old()` em caso de falhas de validação.
- 🛡️ **Validação de Dados:** Validações rigorosas no servidor para tipos de dados, obrigatoriedade e limites de preço/quantidade.
- ⚡ **Feedback Amigável ao Usuário:** Mensagens de sucesso do sistema (*flash messages*) e modais de confirmação para exclusão.

---

## ⚙️ Como Executar o Projeto Localmente

### Pré-requisitos

- PHP >= 8.2
- Composer
- Extensão SQLite habilitada no PHP
- Git

### Passo a Passo

1. **Clonar o repositório:**
   ```bash
   git clone https://github.com/MatheusHenrique09/pharmacy-inventory-system.git
   cd pharmacy-inventory-system
   ```

2. **Instalar as dependências:**
   ```bash
   composer install
   ```

3. **Configurar o ambiente** (no Windows CMD, use `copy` no lugar de `cp`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Criar o banco com dados de exemplo** (confirme se o Artisan perguntar se deve criar o arquivo SQLite; o comando apaga os dados existentes):
   ```bash
   php artisan migrate:fresh --seed
   ```

Usuário de demonstração (somente para uso local): `demo@pharmastock.test` / `demo1234`.

5. **Iniciar o servidor** e acessar http://127.0.0.1:8000:
   ```bash
   php artisan serve
   ```

---

## ✅ Testes

```bash
php artisan test
```

Resultado em 31/12/2026: **40 testes passando (152 asserções)**, cobrindo login, movimentações, categorias, filtros, ordenação, listagem, busca, cadastro, edição, exclusão, validação e alertas de estoque e validade.
