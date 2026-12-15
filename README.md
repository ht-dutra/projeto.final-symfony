# NerdDev — Loja virtual com Symfony

E-commerce do projeto final (MS Code), feito a partir do projeto de estoque.
Painel protegido por login + loja pública.

**Integrantes:** Ezequiel Silva Pires e Heitor Barros Dutra

## Funcionalidades

### Loja (pública)
- Vitrine com imagem, nome, preço e selo Disponível/Esgotado.
- Filtro por categoria e detalhe do produto.
- Carrinho na sessão: adicionar, alterar, remover e total (respeita o estoque).
- Checkout com cliente, endereço e forma de pagamento (Pix, cartão, boleto).
- Finalizar compra: salva pedido, baixa estoque e mostra a confirmação.

### Painel (/app, com login)
- CRUD de categorias e produtos, com campo de imagem.
- Controle de estoque.
- Listagem e detalhe dos pedidos.

## Tecnologias
PHP 8.4+, Symfony 8.1, MySQL, Doctrine ORM/Migrations, Twig e Bootstrap.

## Como rodar

```bash
git clone https://github.com/ht-dutra/projeto.final-symfony.git
cd projeto.final-symfony
composer install
cp .env.example .env
```

1. Configure o `DATABASE_URL` no `.env` (ex.: `mysql://usuario:senha@127.0.0.1:3306/estoque_symfony`).
2. Crie o banco: `php bin/console doctrine:database:create`
3. Aplique as migrations: `php bin/console doctrine:migrations:migrate`
4. Crie um usuário do painel: `php bin/console app:criar-usuario <email> <senha>`
5. Sirva a aplicação: `symfony serve` (ou `php -S 127.0.0.1:8000 -t public`)

## Telas

### Loja pública
- Vitrine: ![Vitrine](docs/prints/vitrine.png)
- Detalhe do produto: ![Detalhe do produto](docs/prints/produto.png)
- Carrinho: ![Carrinho](docs/prints/carrinho.png)
- Checkout (dados de cliente/endereço e resumo): ![Checkout](docs/prints/checkout.png)
- Confirmação do pedido: ![Confirmação do pedido](docs/prints/confirmacao.png)

### Painel (login)
- Login: ![Login](docs/prints/login.png)
- Pedidos: ![Pedidos](docs/prints/pedidos.png)
