# SGHSS - Sistema de Gerenciamento Hospitalar Simples

Este repositório contém a implementação de uma **API RESTful** desenvolvida em **PHP 8 + CodeIgniter 4**, como parte do projeto acadêmico para o curso de Análise e Desenvolvimento de Sistemas.  
O objetivo do sistema é fornecer uma estrutura básica para o gerenciamento hospitalar, permitindo o cadastro e consulta de pacientes, profissionais de saúde, prontuários, receitas digitais, consultas médicas e autenticação via API.

---

## Tecnologias utilizadas

- **PHP 8.3**
- **CodeIgniter 4 (RESTful)**
- **MySQL**
- **Laragon** (servidor local)
- **HeidiSQL** (gerenciamento do banco)
- **Git/GitHub** para versionamento

---

## Como encontrar os arquivos onde os endpoints da API foram implementados
| Tipo                                             | Diretório                |
| ------------------------------------------------ | ------------------------ |
| **Controllers (regras de acesso aos endpoints)** | `/app/Controllers/`      |
| **Models (interação com o banco de dados)**      | `/app/Models/`           |
| Rotas das APIs                                   | `/app/Config/Routes.php` |

## Como rodar a aplicação localmente

### 1. Ativar o simulador de servidor local
Eu recomendo utilizar o Laragon, mas pode ser WAMPServer, XAMP, entre outros
Depois de instalado, o projeto deve ser inserido dentro da pasta 'www' do diretório do software

### 2. Clonar o repositório na pasta 'www'
```bash
git clone https://github.com/anders0n-almeida/sghss_uninter.git
```
### 3. Criar o banco e dados
A instação completa do Laragon abrange o HeidiSQL, ferramente para gerenciamento visual de bancos e dados relacionais
A partir dela você poderá replicar o banco de dados que eu produzi para o projeto
Neste repositório, existe uma pasta nomeada "EXTRAS", e ela contém um arquivo .txt que anexa queries de contrução de toda a estrutura do banco de dados

### 4. Realizar testes
Eu recomendo utilizar o Postman para realização dos testes. As rotas serão algo mais ou menos assim: http://localhost/sghss_uninter/public/pacientes
