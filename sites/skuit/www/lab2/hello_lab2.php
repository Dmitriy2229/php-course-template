<?
$name = 'Дмитрий Денисович Тюшков';
$age = 17;
?>
<title><?= $name?></title>
<?for ($age; $age > 0; $age-- ):?>
    <p> <?= $age?> флип флап </?>
<?endfor;?>

<div> 
    <p>Меня зовут: <?= $name?></p>
    <p>Мой возраст: <?= $age?></p>
<div> 
