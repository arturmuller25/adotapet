# 🐾 AdotaPet — Sistema de Gestão de Adoção de Animais

Aplicação base desenvolvida em **Laravel 10** (compatível com **PHP 8.1+**) + **SQLite**.

## Como executar o projeto localmente

Siga os passos abaixo no terminal após criar seu repositório a partir deste template e cloná-lo na sua máquina:

1. **Instale as dependências do PHP:**
```bash
   composer install

```

2. **Configure o arquivo de ambiente e gere a chave da aplicação:**
```bash
cp .env.example .env
php artisan key:generate

```

3. **Crie as tabelas e popule o banco de dados SQLite:**
```bash
php artisan migrate --seed

```

*(Caso o terminal pergunte se deseja criar o arquivo `database.sqlite`, digite `yes` ou pressione `Enter`).*
4. **Inicie o servidor local:**
```bash
php artisan serve

```

Acesse no navegador: **http://127.0.0.1:8000**

---

## Checklist de Entregas da Avaliação

- [x] Criar repositório a partir deste template e montar quadro Kanban.

- [x] Preencher a seção Documentação da Evolução abaixo (2 Requisitos Funcionais, 1 Regra de Negócio e DER).

- [x] Criar Model, Migration e Controller para Adocao com relacionamento 1:N (Pet -> Adocao).

- [ ] Implementar registro de solicitações de adoção com validação (adotante_idade >= 18), bloqueio para pets indisponíveis e contagem de solicitações na listagem.

---

Documentação da Evolução (Preencher durante a prova)
1. Requisitos Funcionais (RF)
RF01: O sistema deve registrar a solicitação de adoção com validação por maior idade.

RF02: O sistema deve mostrar a contagem de solicitações na listagem por pet.

2. Regra de Negócio (RN)
RN01: Só devem ser registradas solicitações em que o solicitante tem idade igual ou superior a 18.

3. Diagrama Entidade-Relacionamento (DER)
(Atualize o diagrama abaixo incluindo a entidade ADOCAO e seu relacionamento com PET)

```
erDiagram
    PET ||--o { Adocao:recebe
    PET {
        int id PK
        string nome
        string especie
        int idade_meses
        boolean disponivel
    }
    ADOCAO {
        int id PK
        int pet_id FK
        int adotante_idade 
        string adotante_nome
    }
    }
```
