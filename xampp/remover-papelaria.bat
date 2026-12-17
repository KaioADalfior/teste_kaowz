@echo off
setlocal
chcp 65001 >nul
title ERP Kaowz - remover arquivos da papelaria
cd /d "%~dp0.."

echo Este script apaga os arquivos que sobraram do sistema da papelaria.
echo O ERP Kaowz não usa mais nenhum deles (rotas, menu e tabelas já foram removidos).
echo.
echo Arquivos:
echo   app\Http\Controllers\CategoriaController.php
echo   app\Http\Controllers\ComposicaoProdutoController.php
echo   app\Http\Controllers\DespesaController.php
echo   app\Http\Controllers\EstoqueController.php
echo   app\Http\Controllers\FinanceiroController.php
echo   app\Http\Controllers\FornecedorController.php
echo   app\Http\Controllers\MarcaController.php
echo   app\Http\Controllers\PdvController.php
echo   app\Http\Controllers\PedidoController.php
echo   app\Http\Controllers\ProdutoController.php
echo   app\Http\Controllers\RelatorioController.php
echo   app\Http\Controllers\SubcategoriaController.php
echo   app\Http\Controllers\VendaController.php
echo   app\Models\Categoria.php
echo   app\Models\ComposicaoProduto.php
echo   app\Models\Despesa.php
echo   app\Models\Estoque.php
echo   app\Models\Marca.php
echo   app\Models\MovimentacaoEstoque.php
echo   app\Models\Pedido.php
echo   app\Models\PedidoItem.php
echo   app\Models\Produto.php
echo   app\Models\Subcategoria.php
echo   app\Models\Venda.php
echo   app\Models\VendaItem.php
echo   database\seeders\AdminUserSeeder.php
echo   database\seeders\TestUserSeeder.php
echo   database\seeders\EstoqueTesteSeeder.php
echo   database\seeders\ResetarProdutosSeeder.php
echo   resources\views\welcome.blade.php
echo   public\css\kaowz-tema.css
echo   public\images\logo-papelaria.png
echo   database.zip
echo   ScriptBanco.zip
echo.
echo Pastas inteiras:
echo   app\Services\
echo   resources\views\categorias\
echo   resources\views\estoque\
echo   resources\views\financeiro\
echo   resources\views\fornecedores\
echo   resources\views\marcas\
echo   resources\views\pdv\
echo   resources\views\pedidos\
echo   resources\views\produtos\
echo   resources\views\relatorios\
echo   resources\views\subcategorias\
echo   resources\views\vendas\
echo   public\sounds\
echo   ScriptBanco\
echo.
echo ATENÇÃO: database.zip, ScriptBanco.zip e a pasta ScriptBanco são cópias do banco da papelaria.
echo Se quiser guardar alguma, copie para outro lugar antes de confirmar.
echo.
choice /C SN /M "Apagar tudo isso"
if errorlevel 2 (echo Nada foi apagado.& pause & exit /b 0)

if exist "app\Http\Controllers\CategoriaController.php" del /q "app\Http\Controllers\CategoriaController.php"
if exist "app\Http\Controllers\ComposicaoProdutoController.php" del /q "app\Http\Controllers\ComposicaoProdutoController.php"
if exist "app\Http\Controllers\DespesaController.php" del /q "app\Http\Controllers\DespesaController.php"
if exist "app\Http\Controllers\EstoqueController.php" del /q "app\Http\Controllers\EstoqueController.php"
if exist "app\Http\Controllers\FinanceiroController.php" del /q "app\Http\Controllers\FinanceiroController.php"
if exist "app\Http\Controllers\FornecedorController.php" del /q "app\Http\Controllers\FornecedorController.php"
if exist "app\Http\Controllers\MarcaController.php" del /q "app\Http\Controllers\MarcaController.php"
if exist "app\Http\Controllers\PdvController.php" del /q "app\Http\Controllers\PdvController.php"
if exist "app\Http\Controllers\PedidoController.php" del /q "app\Http\Controllers\PedidoController.php"
if exist "app\Http\Controllers\ProdutoController.php" del /q "app\Http\Controllers\ProdutoController.php"
if exist "app\Http\Controllers\RelatorioController.php" del /q "app\Http\Controllers\RelatorioController.php"
if exist "app\Http\Controllers\SubcategoriaController.php" del /q "app\Http\Controllers\SubcategoriaController.php"
if exist "app\Http\Controllers\VendaController.php" del /q "app\Http\Controllers\VendaController.php"
if exist "app\Models\Categoria.php" del /q "app\Models\Categoria.php"
if exist "app\Models\ComposicaoProduto.php" del /q "app\Models\ComposicaoProduto.php"
if exist "app\Models\Despesa.php" del /q "app\Models\Despesa.php"
if exist "app\Models\Estoque.php" del /q "app\Models\Estoque.php"
if exist "app\Models\Marca.php" del /q "app\Models\Marca.php"
if exist "app\Models\MovimentacaoEstoque.php" del /q "app\Models\MovimentacaoEstoque.php"
if exist "app\Models\Pedido.php" del /q "app\Models\Pedido.php"
if exist "app\Models\PedidoItem.php" del /q "app\Models\PedidoItem.php"
if exist "app\Models\Produto.php" del /q "app\Models\Produto.php"
if exist "app\Models\Subcategoria.php" del /q "app\Models\Subcategoria.php"
if exist "app\Models\Venda.php" del /q "app\Models\Venda.php"
if exist "app\Models\VendaItem.php" del /q "app\Models\VendaItem.php"
if exist "database\seeders\AdminUserSeeder.php" del /q "database\seeders\AdminUserSeeder.php"
if exist "database\seeders\TestUserSeeder.php" del /q "database\seeders\TestUserSeeder.php"
if exist "database\seeders\EstoqueTesteSeeder.php" del /q "database\seeders\EstoqueTesteSeeder.php"
if exist "database\seeders\ResetarProdutosSeeder.php" del /q "database\seeders\ResetarProdutosSeeder.php"
if exist "resources\views\welcome.blade.php" del /q "resources\views\welcome.blade.php"
if exist "public\css\kaowz-tema.css" del /q "public\css\kaowz-tema.css"
if exist "public\images\logo-papelaria.png" del /q "public\images\logo-papelaria.png"
if exist "database.zip" del /q "database.zip"
if exist "ScriptBanco.zip" del /q "ScriptBanco.zip"
if exist "app\Services\" rmdir /s /q "app\Services"
if exist "resources\views\categorias\" rmdir /s /q "resources\views\categorias"
if exist "resources\views\estoque\" rmdir /s /q "resources\views\estoque"
if exist "resources\views\financeiro\" rmdir /s /q "resources\views\financeiro"
if exist "resources\views\fornecedores\" rmdir /s /q "resources\views\fornecedores"
if exist "resources\views\marcas\" rmdir /s /q "resources\views\marcas"
if exist "resources\views\pdv\" rmdir /s /q "resources\views\pdv"
if exist "resources\views\pedidos\" rmdir /s /q "resources\views\pedidos"
if exist "resources\views\produtos\" rmdir /s /q "resources\views\produtos"
if exist "resources\views\relatorios\" rmdir /s /q "resources\views\relatorios"
if exist "resources\views\subcategorias\" rmdir /s /q "resources\views\subcategorias"
if exist "resources\views\vendas\" rmdir /s /q "resources\views\vendas"
if exist "public\sounds\" rmdir /s /q "public\sounds"
if exist "ScriptBanco\" rmdir /s /q "ScriptBanco"

echo.
echo Pronto. Arquivos da papelaria removidos.
pause
