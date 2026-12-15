# Corpo & Movimento Studio

Sistema web e API REST para gerenciamento de alunos, instrutores, catálogo e agendamentos de um studio de Pilates e treinamento personalizado.

## Cenário

**Cenário 09 — Studio de Personal Trainer / Pilates (SENAI-SP).** O sistema cadastra alunos com CPF, objetivo e restrições médicas; administra serviços e produtos; e agenda sessões vinculadas a um aluno, instrutor e itens do catálogo.

## Tecnologias

- PHP 8.3 ou superior
- Laravel 13
- PostgreSQL 16 ou superior
- Blade e Eloquent ORM
- Laravel Sanctum para autenticação da API
- Composer

## Regras de negócio

- O CPF do aluno é obrigatório, único e validado pelos dígitos verificadores.
- Cada item do catálogo é produto ou serviço. Serviços exigem duração; produtos exigem estoque.
- O valor do agendamento é calculado no servidor usando os preços atuais dos itens selecionados. O cliente não define o total.
- A duração é a soma dos serviços selecionados.
- De segunda a sexta, o studio funciona das 06:00 às 20:00; sábado, das 08:00 às 16:00; domingo, fechado.
- Os horários disponíveis são oferecidos em intervalos de 10 minutos, respeitando duração, fechamento e agenda do instrutor.
- Não são permitidas datas passadas nem sobreposição de agendamentos ativos para o mesmo instrutor. Agendamentos cancelados não bloqueiam horários.
- Os status possíveis são `pendente`, `confirmado`, `concluido` e `cancelado`.
- A presença/conclusão é registrada atualizando o status para `concluido`.

## Instalação local

1. Instale PHP 8.3+, Composer, PostgreSQL 16+ e Node.js (caso vá compilar os assets).
2. Crie um banco PostgreSQL chamado `corpo_e_movimento`.
3. Instale as dependências:

   ```bash
   composer install
   ```

4. Crie o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```

   No Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Configure no `.env` o acesso ao PostgreSQL (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD`). Não compartilhe esse arquivo.
6. Gere a chave e crie as tabelas com os dados de demonstração:

   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

   **Atenção:** `migrate:fresh` apaga as tabelas do banco configurado. Use apenas no banco local de demonstração.
7. Inicie a aplicação:

   ```bash
   php artisan serve
   ```

8. Acesse `http://127.0.0.1:8000`.

### Usuário de demonstração

- E-mail: valor definido em `ADMIN_EMAIL` (padrão: `admin@corpomovimento.com`)
- Senha: valor definido por você em `ADMIN_PASSWORD` no `.env`.

## Módulos web

- **Alunos:** cadastro, listagem paginada, busca, visualização, edição e exclusão protegida quando há agendamentos vinculados.
- **Instrutores:** cadastro, listagem, busca, edição e controle de ativo/inativo.
- **Catálogo:** cadastro e manutenção de produtos/serviços, filtros por nome, tipo e categoria, situação e paginação.
- **Agendamentos:** criação, consulta, edição, confirmação, conclusão e cancelamento, com cálculo de duração e valor e verificação de disponibilidade.

As telas administrativas exigem login. Os formulários Blade usam proteção CSRF e exibem validações em português.

## API REST

Todas as rotas abaixo, exceto `POST /api/login`, exigem o cabeçalho:

```http
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

| Método | Endpoint | Finalidade |
|---|---|---|
| POST | `/api/login` | Autenticar e emitir token Sanctum |
| POST | `/api/logout` | Revogar o token atual |
| GET | `/api/user` | Consultar usuário autenticado |
| GET/POST | `/api/alunos` | Listar e cadastrar alunos |
| GET/PUT/PATCH/DELETE | `/api/alunos/{aluno}` | Consultar, atualizar e excluir aluno |
| GET/POST | `/api/instrutores` | Listar e cadastrar instrutores |
| GET/PUT/PATCH/DELETE | `/api/instrutores/{instrutor}` | Consultar, atualizar e excluir instrutor |
| GET/POST | `/api/catalogo` | Listar e cadastrar itens |
| GET/PUT/PATCH/DELETE | `/api/catalogo/{item}` | Consultar, atualizar e excluir item |
| GET | `/api/agendamentos/disponibilidade` | Consultar horários livres por instrutor, data e serviços |
| GET/POST | `/api/agendamentos` | Listar e criar agendamentos |
| GET/PUT/PATCH/DELETE | `/api/agendamentos/{agendamento}` | Consultar, atualizar e excluir agendamento |
| PATCH | `/api/agendamentos/{agendamento}/confirmar` | Confirmar agendamento |
| PATCH | `/api/agendamentos/{agendamento}/concluir` | Registrar presença/conclusão |
| PATCH | `/api/agendamentos/{agendamento}/cancelar` | Cancelar agendamento |

Para criar/atualizar agendamento, envie `aluno_id`, `instrutor_id`, `data` (`YYYY-MM-DD`), `horario_inicio` (`HH:MM`), `servicos_catalogo` (array de IDs), opcionalmente `produtos_catalogo` (array de IDs) e `quantidade_produto` (objeto de quantidades por ID). O servidor calcula duração, horário final e valor total. Não envie `horario_fim` ou `valor_total` como fonte de verdade.

### Exemplo de criação de agendamento

```json
{
  "aluno_id": 1,
  "instrutor_id": 1,
  "data": "2027-01-15",
  "horario_inicio": "09:00",
  "servicos_catalogo": [1],
  "produtos_catalogo": [5],
  "quantidade_produto": {"5": 2},
  "status": "pendente",
  "observacoes": "Primeira sessão"
}
```

Respostas usam API Resources e códigos HTTP semânticos: `200`, `201`, `204`, `401`, `404`, `409` e `422`.

## Testes

Configure o banco de testes `corpo_e_movimento_test` no PostgreSQL e execute:

```bash
php artisan test
```

Os testes usam `RefreshDatabase` e o banco separado definido em `phpunit.xml`. Não configure o banco de produção/desenvolvimento como banco de testes.

## Arquivos de apoio

- `postman/Corpo-Movimento.postman_collection.json`: coleção de requisições para login e endpoints protegidos da API.
- `.env.example`: modelo de configuração sem senha.

## Segurança e versionamento

- `.env`, `vendor`, `node_modules`, logs e arquivos locais são ignorados pelo Git.
- Senhas são armazenadas com hash.
- A API usa tokens Bearer do Sanctum.
- Consultas são feitas com Eloquent/Query Builder e validação via Form Requests.
- O Blade usa `{{ }}` para escapar a saída e formulários com `@csrf`.



