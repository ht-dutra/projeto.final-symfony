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