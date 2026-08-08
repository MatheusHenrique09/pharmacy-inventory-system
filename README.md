# 📚 Sistema de Gerenciamento de Estoque de Farmácia — PharmaStock

Aplicação CRUD completa desenvolvida para gestão e controle de estoque de medicamentos, focada em alertas automatizados de validade e estoque, interface responsiva e validações sólidas no backend.

---

## 🎬 Demonstração do Projeto

![Demonstração do Sistema](assets/demo.gif)

> **Dica:** Se você salvou a gravação da tela como `.mp4`, basta arrastar o arquivo de vídeo diretamente na tela de edição do `README.md` no GitHub para que ele crie o player de vídeo automaticamente.

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.2+ / Laravel 12
- **Banco de Dados:** SQLite
- **Frontend:** Blade, Bootstrap 5.3 & Bootstrap Icons
- **Arquitetura:** MVC (Models, Views e Controllers) com Eloquent ORM

---

## 📌 Funcionalidades e Destaques Técnicos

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
   git clone [https://github.com/MatheusHenrique09/pharmastock.git](https://github.com/MatheusHenrique09/pharmastock.git)
   cd pharmastock
