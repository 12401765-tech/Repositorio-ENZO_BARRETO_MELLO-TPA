# Atividade Laravel — Relacionamento 1:N (Artista → Álbuns)

## 📌 Resposta da pergunta de reflexão

> **Qual tabela deve receber a Foreign Key? Justifique.**

A **Foreign Key (`artista_id`) deve ficar na tabela `albums`**, ou seja, no lado **"Muitos"** (N) do relacionamento 1:N.

**Justificativa:** Em um relacionamento Um-para-Muitos, a chave estrangeira sempre é colocada no lado "muitos" porque cada álbum pertence a **exatamente um** artista, enquanto um artista pode possuir **vários** álbuns. Se colocássemos a FK na tabela `artistas`, precisaríamos repetir o artista para cada álbum (gerando duplicação) ou usar um array de IDs, o que violaria a Primeira Forma Normal (1FN). Mantendo `artista_id` em `albums`, cada linha referencia seu único "dono", o banco fica normalizado e o relacionamento é representado por uma única coluna indexada.

---

## 🚀 Como usar estes arquivos

Como o ambiente do Lovable não roda PHP, os arquivos abaixo foram preparados para você copiar para um projeto Laravel existente (ou recém-criado) na sua máquina.

### 1. Criar um projeto Laravel novo (se ainda não tiver)

```bash
composer create-project laravel/laravel atividade-musicas
cd atividade-musicas
```

### 2. Copiar os arquivos deste zip para dentro do projeto

Mantendo a mesma estrutura de pastas:

```
database/migrations/   → cole as migrations (renomeie o timestamp se necessário)
app/Models/            → Artista.php, Album.php
app/Http/Controllers/  → ArtistaController.php, AlbumController.php
routes/web.php         → substitua o arquivo
resources/views/       → cole as pastas artistas/, albums/, layouts/ e welcome.blade.php
```

### 3. Configurar o banco no `.env` e rodar

```bash
php artisan migrate
php artisan serve
```

Acesse `http://localhost:8000`.

---

## 🗂️ Estrutura dos arquivos entregues

- `database/migrations/2025_01_01_000001_create_artistas_table.php`
- `database/migrations/2025_01_01_000002_create_albums_table.php` ← **FK aqui**
- `app/Models/Artista.php` — método `hasMany`
- `app/Models/Album.php` — método `belongsTo`
- `app/Http/Controllers/ArtistaController.php` — CRUD básico (index, create, store)
- `app/Http/Controllers/AlbumController.php` — inclui `<select>` de artistas
- `routes/web.php` — rotas resource para artistas e álbuns
- `resources/views/welcome.blade.php` — home com links de navegação
- `resources/views/artistas/{index,create}.blade.php`
- `resources/views/albums/{index,create}.blade.php`
- `resources/views/layouts/app.blade.php` — layout base
