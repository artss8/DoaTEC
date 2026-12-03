<div align="center">

# 💚 DoaTEC

**Campanhas de doação organizadas, do pedido à entrega.**

Quem doa vê o que falta, quanto já chegou e onde entregar.
Quem organiza confirma o que realmente chegou ao ponto de coleta.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-banco%20de%20dados-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-local-FB7A24?logo=xampp&logoColor=white)
![Fatec](https://img.shields.io/badge/Fatec-Araraquara-B20000)

<img src="docs/img/painel.png" alt="Painel do DoaTEC com a Campanha do Leite" width="820">

**[▶ Vídeo do sistema funcionando](https://youtu.be/Fxr6Z4rYXNs)** · **[Manual de Utilização](docs/Manual_Utilizacao_DoaTEC.pdf)** · **[Relatório](docs/Relatorio_DoaTEC.pdf)**

</div>

---

## Sobre o projeto

O **DoaTEC** nasceu de um problema comum em campanhas solidárias: muita gente quer ajudar, mas ninguém sabe ao certo **o que ainda falta**, **quanto já foi arrecadado** e **onde entregar**. As informações ficam espalhadas em grupos de mensagem e planilhas, e o total costuma misturar o que foi prometido com o que de fato chegou.

O sistema resolve isso com uma regra simples: **só conta no total o que o organizador confirmou ter recebido**. Prometer uma doação registra a intenção, mas o número só sobe quando a entrega acontece.

O projeto foi desenvolvido para a **Curricularização da Extensão** do 4º semestre de **Análise e Desenvolvimento de Sistemas** da **Fatec Araraquara**, nas disciplinas de **Programação Web** e **Banco de Dados**. Os exemplos usam as duas campanhas que a Fatec já realizou: a **Campanha do Leite** e a **Campanha de Doação de Roupas**.

## Documentação

| Documento | Onde está |
|---|---|
| 🎬 Vídeo do sistema funcionando | [youtu.be/Fxr6Z4rYXNs](https://youtu.be/Fxr6Z4rYXNs) |
| 📘 Manual de Utilização (todas as operações, com telas) | [`docs/Manual_Utilizacao_DoaTEC.pdf`](docs/Manual_Utilizacao_DoaTEC.pdf) |
| 📄 Relatório (descrição, banco, segurança, instalação e código-fonte em anexo) | [`docs/Relatorio_DoaTEC.pdf`](docs/Relatorio_DoaTEC.pdf) |
| 🗄️ Script de criação do banco | [`database/DoaTEC.sql`](database/DoaTEC.sql) |
| 🧩 Modelo do banco de dados | [`docs/mer-der/MER_DoaTEC.pdf`](docs/mer-der/MER_DoaTEC.pdf) |

## O que dá para fazer

| Perfil | O que faz |
|---|---|
| 👀 **Visitante** | Vê as campanhas abertas, o que falta em cada item, o ponto de entrega e o horário |
| 🙋 **Doador** | Registra a intenção de doar, acompanha as próprias doações e cancela as pendentes |
| 📦 **Organizador** | Confirma o que chegou, cuida da imagem da campanha e tira o relatório de arrecadação |
| 🛠️ **Administrador** | Cria e edita campanhas, define itens e metas, pausa ou encerra e gerencia os perfis |

- Várias campanhas abertas ao mesmo tempo, com um seletor no topo do painel
- Metas por item, com barra de progresso e quanto falta
- Relatórios ordenáveis (por nome, pelo que mais falta, por data, por situação)
- Envio, troca e remoção da imagem da campanha
- Visual responsivo, que funciona também no celular

## Telas

<table>
  <tr>
    <td width="50%"><img src="docs/img/doar.png" alt="Tela de doar um item"><br><sub><b>Doar:</b> o doador escolhe a quantidade e vê onde entregar</sub></td>
    <td width="50%"><img src="docs/img/relatorio.png" alt="Relatório de arrecadação"><br><sub><b>Relatório:</b> recebido, a caminho e o que falta por item</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/img/login.png" alt="Tela de login"><br><sub><b>Entrar:</b> login com e-mail e senha</sub></td>
    <td width="50%"><img src="docs/img/admin.png" alt="Painel do administrador"><br><sub><b>Administração:</b> campanhas, entregas pendentes e imagem</sub></td>
  </tr>
</table>

## Tecnologias

- **PHP 8.2** procedural, sem orientação a objetos
- **MySQL** com `mysqli` e *prepared statements*
- **Bootstrap 5** com a paleta do protótipo feito no Figma
- **XAMPP** como ambiente local

## Como rodar

1. Instale o [XAMPP](https://www.apachefriends.org/) e coloque o projeto em `C:\xampp\htdocs\DoaTEC`.
2. Ligue o **Apache** e o **MySQL** no painel do XAMPP.
3. No phpMyAdmin, vá em **Importar** e envie `database/DoaTEC.sql`. O script cria o banco `doatec` do zero.
4. Copie `config.exemplo.php` para `config.php`. No XAMPP padrão (usuário `root` sem senha) não precisa mudar nada.
5. Acesse **http://localhost/DoaTEC/**.

> O Bootstrap e as fontes vêm de CDN, então é preciso estar conectado à internet.

### Primeiro acesso

| Perfil | Acesso |
|---|---|
| Administrador | `admin@doatec.local` / `admin2026` (troque em **Alterar senha** depois de entrar) |
| Doador | Crie pelo botão **Cadastrar**: toda conta nova nasce como Doador |
| Organizador | Cadastre uma conta e promova em **Usuários e perfis**, logado como admin |

### Roteiro rápido: o teste dos cobertores

1. **Admin:** crie uma campanha e, em **Itens e metas**, adicione *Cobertor* com meta 50.
2. **Doador:** clique em **Quero doar** e prometa 12. O total continua **0**.
3. **Organizador:** confirme o recebimento dos 12. O total vira **12**.
4. Outro doador promete 3. O total **continua 12**.
5. Uma entrega de 2 é confirmada. O total **vira 14**, e confirmar de novo não soma outra vez.
6. Painel e relatório mostram **14 recebidos e 36 faltando**.

## Como o código está organizado

```
DoaTEC/
├── index.php            → página inicial (painel que muda conforme o perfil)
├── includes/            → iniciar, segurança, componentes, topo, rodapé e painel
├── usuarios/            → login, cadastro, troca de senha e perfis
├── admin/               → campanhas, itens e metas
├── doador/              → doar e "Minhas doações"
├── organizador/         → confirmação de entregas, imagem e relatório
├── assets/              → CSS, JavaScript e ícones
├── uploads/             → imagens das campanhas (bloqueado para scripts)
├── database/DoaTEC.sql  → criação do banco
└── docs/                → relatório, manual, modelo do banco e imagens deste README
```

Cada pasta segue o mesmo padrão:

| Arquivo | Papel |
|---|---|
| Páginas (`campanha.php`, `doar.php`...) | HTML com pouco PHP: buscam os dados e montam a tela |
| `secao_painel.php` | A parte do painel daquele perfil |
| `processar_*.php` | Recebem o formulário, conferem o perfil e redirecionam com uma mensagem |
| `funcoes.php` | Regras e validações. Devolvem `'ok'` ou a frase de erro |
| `repository.php` | Só SQL, sempre com *prepared statement* |

## Segurança

- **Senhas** com SHA-256 e o e-mail como *salt* (`senha_hash()` em `includes/seguranca.php`)
- **SQL injection:** todas as consultas usam *prepared statements*; a ordenação usa lista branca
- **XSS:** todo texto vindo do banco ou do usuário passa por `e()` (`htmlspecialchars`)
- **Permissões:** `exigir_perfil()` em cada página restrita, com o perfil relido do banco a cada acesso
- **Uploads:** o tipo é conferido pelo conteúdo do arquivo, com nome aleatório e a pasta bloqueada para scripts
- **Sanitização:** ids com `(int)`, quantidades com `inteiro_entre()` e campos lidos com `post_texto()`

## Banco de dados

São 8 tabelas e uma *view*, `vw_arrecadacao_item`, que é o único lugar onde o total é calculado. O modelo completo está em [`docs/mer-der/MER_DoaTEC.pdf`](docs/mer-der/MER_DoaTEC.pdf).

## Equipe

Projeto acadêmico da Fatec Araraquara, 2026.

- Arthur dos Santos Santana
- Pedro Henrique Riva
- Rhyan dos Anjos Andrade
