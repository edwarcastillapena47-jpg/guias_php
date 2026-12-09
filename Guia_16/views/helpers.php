<?php
function e(mixed $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function headerView(string $title): void { ?>
<!doctype html><html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<style>
body{font-family:Arial,sans-serif;max-width:1050px;margin:30px auto;padding:0 16px;color:#222}
nav a{margin-right:18px} table{border-collapse:collapse;width:100%;margin-top:18px}
th,td{border:1px solid #bbb;padding:9px;text-align:left} th{background:#eee}
input,select,textarea{padding:7px;margin:5px 0 12px;max-width:100%}
button{padding:7px 12px;cursor:pointer}.error{color:#a00}.ok{color:#176b2c}
form.inline{display:inline}
</style></head><body><nav><a href="index.php?mod=categorias">Categorías</a>
<a href="index.php?mod=productos">Productos</a></nav><hr><h1><?= e($title) ?></h1>
<?php }
function footerView(): void { ?></body></html><?php }
