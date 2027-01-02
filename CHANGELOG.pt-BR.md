# Histórico de alterações do Gamio

[English](CHANGELOG.md) · [Português (Brasil)](CHANGELOG.pt-BR.md) · [Español](CHANGELOG.es.md) · [日本語](CHANGELOG.ja.md)

## [Não lançado](https://github.com/bnacci/gamio/compare/v1.0.0...main)

As mudanças desde a v1.0.0 abrangem testes, CI e guias de contribuição. A API do pacote e a estrutura do banco de dados permanecem iguais.

### Testes e CI

- Adicionamos testes para ganhos de XP logo abaixo, exatamente no limite e logo acima do valor necessário para alcançar o nível 2. Os testes recarregam o usuário para conferir o nível, o XP restante e o XP total salvos.
- Adicionamos testes para quem sobe vários níveis de uma vez, para a preservação do saldo de quem não pode receber XP e para o tratamento do XP excedente no nível máximo.
- A CI executa o Pest com SQLite no PHP 8.4 e 8.5, valida os metadados do Composer e verifica a sintaxe do PHP. A configuração do PHPUnit define as suítes de testes unitários e funcionais e faz a execução falhar se nenhum teste for encontrado.
- Adicionamos a validação dos fluxos do GitHub Actions com `actionlint` e um arquivo de regras de proteção para a branch `main`.

### Comunidade

- Adicionamos um guia de contribuição, um código de conduta, créditos aos colaboradores, formulários de issues e uma lista de verificação para pull requests.

## [1.0.0](https://github.com/bnacci/gamio/releases/tag/v1.0.0) - 2025-09-29

### Adicionado

- Adicionamos a trait `Leveable` para modelos do Laravel. Ela permite conceder XP, acompanhar o progresso de nível, definir quem pode ganhar XP, gerenciar moedas e reiniciar o progresso.
- Adicionamos a posição de cada jogador, a classificação geral e medalhas por nível. Use `php artisan gamio:badge` para criar uma medalha.
- Incluímos configurações, migrações do banco de dados e views que podem ser publicadas com `php artisan vendor:publish`.
