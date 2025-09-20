<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form>
        <input type='text' name="a">

        <input type='text' name="b">
        <input type='submit'>
    </form>
    <?php
    // есть таблица users: id, first_name, last_name, age, groop_id    таблицца  group: id name
    //вывести вс данные пользователя у котоых группа называтся "Рога" и "Копыта"
    //сдлать по анологии с вторым, только выводить имя и фамилию пользователя 
    //+ выводить только польлзователей которым больше 18 лет

    echo $_GET['a']  + $_GET['b'];
    ?>
</body>

</html>