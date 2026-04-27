# 🚀 TaskFlow — Sistema de Gerenciamento de Tarefas

Sistema multiusuário completo para gerenciar tarefas, demandas e projetos. Construído com **CodeIgniter 4** + **MySQL**.

---

## 📋 Funcionalidades

- ✅ Autenticação completa (login, registro, recuperação de senha)
- ✅ Multiusuário com roles: Admin, Manager, Member
- ✅ Tarefas avulsas ou vinculadas a projetos
- ✅ Kanban board com drag & drop
- ✅ Prioridades: Baixa, Média, Alta, Crítica
- ✅ Status: Backlog → A fazer → Em progresso → Revisão → Concluído
- ✅ Tags personalizadas por cor
- ✅ Comentários e subtarefas
- ✅ Filtros e busca avançada
- ✅ Dashboard com métricas e atividade recente
- ✅ Controle de membros por projeto
- ✅ Log de atividades
- ✅ Interface dark mode responsiva

---

## 🛠️ Instalação Local

### 1. Pré-requisitos

```bash
PHP >= 8.1
Composer
MySQL >= 5.7 ou MariaDB >= 10.4
```

### 2. Clonar e instalar dependências

```bash
git clone https://github.com/seu-usuario/taskflow.git
cd taskflow
composer install
```

### 3. Configurar banco de dados

```bash
# Criar banco e importar schema
mysql -u root -p -e "CREATE DATABASE taskflow;"
mysql -u root -p taskflow < sql/taskflow.sql
```

### 4. Configurar .env

```bash
cp .env.example .env
```

Edite o `.env`:
```env
app.baseURL = 'http://localhost/taskflow/public/'
database.default.hostname = localhost
database.default.database = taskflow
database.default.username = root
database.default.password = sua_senha
```

### 5. Permissões

```bash
chmod -R 775 writable/
```

### 6. Acessar

```
http://localhost/taskflow/public/
```

**Login padrão:**
- E-mail: `admin@taskflow.com`
- Senha: `password` (troque imediatamente!)

---

## 🐙 Deploy no GitHub

```bash
git init
git add .
git commit -m "feat: initial taskflow project"
git remote add origin https://github.com/seu-usuario/taskflow.git
git push -u origin main
```

### .gitignore recomendado

```gitignore
vendor/
.env
writable/logs/*
writable/cache/*
writable/uploads/*
!writable/uploads/.gitkeep
```

---

## 🖥️ Deploy em VPS (Ubuntu/Debian)

### 1. Instalar dependências no servidor

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx php8.2-fpm php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-curl php8.2-intl composer mysql-server git
```

### 2. Configurar MySQL

```bash
sudo mysql_secure_installation
sudo mysql -u root -p
```
```sql
CREATE DATABASE taskflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'taskflow_user'@'localhost' IDENTIFIED BY 'senha_forte_aqui';
GRANT ALL PRIVILEGES ON taskflow.* TO 'taskflow_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Clonar projeto

```bash
cd /var/www
sudo git clone https://github.com/seu-usuario/taskflow.git
sudo chown -R www-data:www-data taskflow/
cd taskflow
sudo -u www-data composer install --no-dev --optimize-autoloader
```

### 4. Importar banco

```bash
sudo mysql -u taskflow_user -p taskflow < sql/taskflow.sql
```

### 5. Configurar .env para produção

```bash
sudo cp .env.example .env
sudo nano .env
```
```env
CI_ENVIRONMENT = production
app.baseURL = 'https://seudominio.com/'
database.default.hostname = localhost
database.default.database = taskflow
database.default.username = taskflow_user
database.default.password = senha_forte_aqui
```

### 6. Configurar Nginx

```bash
sudo nano /etc/nginx/sites-available/taskflow
```

```nginx
server {
    listen 80;
    server_name seudominio.com www.seudominio.com;
    root /var/www/taskflow/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }

    location ~ /\.(env|git|htaccess) {
        deny all;
    }

    location ~* \.(js|css|png|jpg|jpeg|gif|svg|ico|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/taskflow /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 7. SSL com Certbot

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d seudominio.com -d www.seudominio.com
```

### 8. Permissões

```bash
sudo chmod -R 775 /var/www/taskflow/writable/
sudo chown -R www-data:www-data /var/www/taskflow/writable/
```

---

## 🔄 Atualizações em produção

```bash
cd /var/www/taskflow
sudo git pull origin main
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo chmod -R 775 writable/
sudo systemctl restart php8.2-fpm
```

---

## 📁 Estrutura do Projeto

```
taskflow/
├── app/
│   ├── Config/
│   │   ├── Routes.php          # Rotas da aplicação
│   │   └── Filters.php         # Configuração de filtros
│   ├── Controllers/
│   │   ├── Auth.php            # Login, registro, senha
│   │   ├── Dashboard.php       # Painel principal
│   │   ├── Tasks.php           # Gerenciar tarefas
│   │   ├── Projects.php        # Gerenciar projetos
│   │   └── Users.php           # Gerenciar usuários (admin)
│   ├── Filters/
│   │   ├── AuthFilter.php      # Verifica autenticação
│   │   └── RoleFilter.php      # Verifica permissões
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── TaskModel.php
│   │   └── ProjectModel.php
│   └── Views/
│       ├── layouts/
│       │   ├── main.php        # Layout autenticado
│       │   └── auth.php        # Layout de autenticação
│       ├── auth/               # Login, registro, etc
│       ├── dashboard/          # Dashboard
│       ├── tasks/              # Listagem, kanban, detalhes
│       └── projects/           # Projetos
├── public/
│   ├── css/app.css             # Estilos completos
│   └── js/app.js               # JavaScript
├── sql/
│   └── taskflow.sql            # Schema + dados iniciais
└── .env                        # Configurações locais
```

---

## 🔒 Usuários e Permissões

| Role    | Dashboard | Tarefas | Projetos | Usuários |
|---------|-----------|---------|----------|----------|
| Admin   | ✅        | ✅ Todas | ✅ Todos | ✅       |
| Manager | ✅        | ✅ Suas/Equipe | ✅ Seus | ❌  |
| Member  | ✅        | ✅ Suas  | ✅ Seus  | ❌       |

---

## 💬 Suporte

Problemas? Abra uma issue no GitHub ou consulte a [documentação do CodeIgniter 4](https://codeigniter.com/user_guide/).
