# Casa em Ordem — contexto para continuação

## Objetivo do projeto

O Casa em Ordem é uma aplicação web responsiva para organizar tarefas domésticas de uma família. Há dois perfis: **administrador**, que gerencia membros, cômodos e tarefas e revisa comprovações; e **filho**, que consulta e realiza apenas as tarefas atribuídas a ele.

O projeto está sendo desenvolvido de forma simples com PHP, HTML, CSS e JavaScript. A interface visual de referência está no arquivo Figma do grupo e também foi exportada para a pasta `Figma` que contém este projeto. Ao consultar o protótipo, considerar apenas as seções **“filho”** e **“admin”** da página **“admin”**; ignorar “page 1” e “page 2”.

## Divisão das funcionalidades

| Requisito | Responsável | Escopo |
|---|---|---|
| R1 — Login e controle de acesso | Nicolas | Entrada com identificador e senha; distinguir administrador e filho. |
| R2 — Perfil e membros da família | Nicolas | Visualizar/editar o próprio perfil e cadastrar/editar familiares. |
| R3 — Cadastro de cômodos | Matheus Augusto | Criar e editar cômodos da residência. |
| R4 — Cadastro e edição de tarefas | Matheus Augusto* | Criar, editar e excluir tarefas com título, descrição, cômodo, responsável e prazo. |
| R5 — Atribuição e agendamento | Emmanuel | Escolher o filho responsável e definir data ou horário. |
| R6 — Lista e filtros de tarefas | Emmanuel | Listar tarefas para o administrador e filtrar por pessoa, cômodo, prazo e estado. |
| R7 — Acompanhamento, progresso e lembretes | Pires | Mostrar progresso diário da família e de cada filho e avisar sobre tarefas pendentes ou próximas do prazo. |
| R8 — Envio de comprovação por foto | Pires | Permitir que o filho tire ou envie uma foto após concluir a atividade. |
| R9 — Aprovação e rejeição de tarefas | Yuri | Administrador aprova ou rejeita a comprovação. Estados: Pendente, Aguardando aprovação, Concluída e Rejeitada. Após rejeição, o filho pode enviar novamente. |
| R10 — Área de tarefas do filho | Yuri | Mostrar somente tarefas atribuídas ao filho, com detalhes e instruções. |

\* O nome foi registrado como “Maheus Augusto” na lista original de funcionalidades e como “Matheus Augusto” na divisão; confirmar a grafia com a equipe.

## Estado atual

- `index.php` apresenta a tela demonstrativa do perfil filho (R10), com cartões, filtros por estado, progresso, detalhes e fluxo visual para envio de foto.
- `admin.php` apresenta a tela demonstrativa de revisão do administrador (R9), com fila, detalhes, aprovação e rejeição com motivo.
- `assets/css/filho.css` contém estilos compartilhados e da área do filho; `assets/css/admin.css` contém ajustes da área administrativa; `assets/css/font-fallbacks.css` contém fontes alternativas.
- `assets/js/filho.js` controla interações da tela do filho; `assets/js/admin.js` controla revisão e decisão do administrador; `assets/js/task-store.js` mantém o estado compartilhado entre as duas telas.
- Os dados atuais são exemplos. A autenticação e as permissões não são reais ainda.
- O estado das tarefas e fotos fica em `localStorage` neste navegador. A chave usada pelo armazenamento de demonstração é `casaemordem.demo.tasks.v1`.
- Não há banco de dados, API, upload permanente de arquivos, envio de lembretes nem persistência compartilhada entre usuários/dispositivos. A opção de foto de demonstração existe apenas para facilitar a visualização local.

## Estrutura de dados demonstrativa

Os objetos de tarefa injetados pelas páginas incluem:

```text
id, titulo, filho, comodo, prazo, status, icone, descricao, passos
```

O fluxo de demonstração também pode acrescentar campos como `foto`, `enviada` e `motivoRejeicao`. A chave de estado é compartilhada no navegador, não é um contrato definitivo de API ou banco de dados. Antes de integrar os módulos, a equipe deve combinar identificadores estáveis e nomes/formato dos campos.

### Estados e transições esperadas

```text
Pendente → Aguardando aprovação → Concluída
                                  ↘ Rejeitada → Aguardando aprovação (novo envio)
```

Uma rejeição deve guardar e apresentar ao filho o motivo informado pelo administrador. Ao reenviar a foto, a tarefa volta para **Aguardando aprovação**. Definir com a equipe se uma nova atribuição/edição pelo administrador altera o estado ou preserva o histórico.

## Pontos para a próxima implementação

1. Integrar R1 antes de proteger telas: validar credenciais no servidor, manter sessão segura e verificar o perfil em toda rota/ação. Esconder links na interface não é controle de acesso.
2. Definir com a equipe um banco e um esquema compartilhado para família, usuários, cômodos, tarefas, atribuições, prazos, estados e histórico de revisões. O armazenamento do navegador atual serve apenas para demonstração.
3. Conectar R3 e R4 ao cadastro persistente de cômodos e tarefas; alinhar a atribuição/agendamento de R5 com quem assumir essa parte.
4. Fazer a consulta do filho filtrar no servidor por usuário autenticado (R10), sem confiar em um identificador recebido do navegador.
5. Implementar envio de imagem com validação de tipo/tamanho e armazenamento adequado (R8); guardar referência segura da imagem para a revisão de R9.
6. Persistir aprovações/rejeições e o motivo, permitir novo envio depois da rejeição e atualizar listas/progresso (R6/R7) a partir dos dados persistidos.
7. Validar acessibilidade, responsividade e estados vazios/erro nas telas com base no Figma.

## Como abrir localmente

Com PHP instalado, na pasta do projeto:

```powershell
php -S localhost:8000
```

Depois, abrir `http://localhost:8000/index.php` para a área do filho ou `http://localhost:8000/admin.php` para a revisão administrativa. Essas rotas são atalhos de demonstração; em produção, ambas precisam de autenticação e autorização no servidor.
