# Sistema_seguro
Implementação de paginas web com adição de recursos de segurança baseado nos princípio de segurança - OWASP Top 10.

Utilizado para criação das paginas a linguagem de marcação html 5 basico com artificio de php basico para conexão com a estrutura de banco de dados MySQL phpMyadmin que também deverá ser criada para recebimento das informações.

Mecanismos de segurança para prevenir ataques de injeção por meio das entradas fornecidas pelo usuário nas páginas de "login" e de "cadastro de usuários" da aplicação (ex.: uso de consultas parametrizadas, validações e sanitizações de entrada, etc);

Mecanismos de segurança para prevenir ataques de CSRF em todas as páginas da aplicação (ex.: uso tokens CSRF, cookies com atributo SameSite, etc);

Mecanismos de controle de acesso para prevenir que usuários não autenticados acessem as páginas de acesso restrito (páginas em "/cadastro", "/administradores" e "/usuarios"), para prevenir que usuários administradores acessem a página em "/usuarios" e para prevenir que usuários comuns acessem as páginas em "/administradores" e "/cadastro" (ex.: controle de acesso baseado em papéis, negar o acesso por padrão, etc);

Mecanismos para prevenir ataques nas sessões dos usuários (ex.: regenerar ID de sessão após login, expirar sessão após um período de inatividade, etc);

Funções de hash seguras para as senhas dos usuários (ex.: Argon2, yescrypt, etc), armazenando hashes de senhas no banco de dados;

Mecanismos para tratar todos os erros da aplicação e não exibir mensagens de erro detalhadas para o usuário (ex.: uso de blocos try/catch e similares, mensagens de erro genéricas, etc);

•	Centralizado a implementação de todos os mecanismos de segurança da aplicação em um "único ponto" (ex.: arquivo único, módulo ou classe única, etc).
