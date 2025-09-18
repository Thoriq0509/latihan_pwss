<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $text = "Assalamualaikum warahmatullahi wabarokatuh, 
        Selamat datang di website resmi Smk Ypc Tasikmalaya.
        Dengan penuh rasa syukur, kami hadir sebagai lembaga pendidikan yang berkomitmen untuk mencetak generasi muda  yang kompeten, berkarakter.";

        echo str_replace("Smk Ypc Tasikmalaya", "SMK YPC TASIKMALAYA" , $text);
        echo substr(str_replace("Smk Ypc Tasikmalaya", "SMK YPC TASIKMALAYA" ,$text), 46, 60);
    ?>
</body>
</html>