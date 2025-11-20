<?php
    //Renzo D. Nengasca
    //WD-201
    $title = "Restart";
    $artist = "Ozma";
    $mood = "somber";
    $nouns = ["off", "debt", "restart", "heart"];
    $verbs = ["owe","paid"];
    $adjective = ["slowly"];
    $chor1= [
        "line1" => "I'm stuck in a square, becoming one too", 
        "line2" => "Three stories above I hear there's a view",
        "line3" => "Long way to the ground",
        "line4" => "But i'll probably stick around"
    ];
    $chor2= [
        "line1" => "Slowly the stories start to unbind",
        "line2" => "And tell me the years spent never were mine",
        "line3" => "I'm always to owe a debt to my heart",
        "line4" => "Unless I can find a way to restart and take control"
    ];
    $chor3= [
        "line1" => "Slowly the edge gets closer to you",
        "line2" => "You've got the most space with the greatest of views",
        "line3" => "You've paid off the debt you owe to your heart",
        "line4" => "You've paid off the debt, now go and restart"
    ];
    $verse1 = [
        "See me at my desk",
        "Rested and well dressed",
        "Always there on time",
        "Funny how the clock",
        "That i used to watch",
        "Now never seems to mind"
    ];
    $verse2 = [
        "line1" => "Tried hard to collect interest and respect",
        "line2" => "By cutting out some things I thought didn't matter",
        "line3" => "Turned off all my whines into 'doing fines'",
        "line4" => "It saves me so much time"
    ];
    $verse3 =[
        "line1" => "Now I've got a view",
        "line2" => "miles to the ocean",
        "line3" => "But I can't see you and maintain devotion",
        "line4" => "I wish I could say 'I'll be there'"
    ];
    $verseCount = 3;
    $chorusCount = 3;
    $verse1Count = count($verse1); //counting how many of the lines they have
    $verse2Count = count($verse2);
    $verse3Count = count($verse3);
    $chorus1Count = count($chor1);
    $chorus2Count = count($chor2);
    $chorus3Count = count($chor3);
    $linecountTotal = ($verse1Count+$verse2Count+$verse3Count+$chorus1Count+$chorus2Count+$chorus3Count); //adding everything together
    $songCount = ($verseCount + $chorusCount);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset= "utf-8">
    <meta name = "viewport" content="width=device-width, initial-scale=1">
    <title>Restart</title>
</head>
<body>
    <h1>Song Title: <?php echo $title; ?> </h1>
    <h2>Song Artist: <?= $artist ?></h2>
    <ul>
        <?php echo implode('<br>', $verse1) ?> <!-- implode lets me display array contents -->
    </ul>
    <ul>
        <?= implode('<br>',$verse2) ?>
    </ul>
    <ul>
        <?= implode('<br>',$chor1) ?>
    </ul>
    <ul>
        <?= implode('<br>',$verse3) ?>
    </ul>
    <ul>
        <?= implode('<br>',$chor2) ?>
    </ul>
    <ul>
        <?= implode('<br>',$chor3) ?>
    </ul>
    <p> Total Lines: <?= $linecountTotal ?></p>
    <p> Total Verses and Chorus: <?= $songCount ?></p>
    <p> Most used Nouns: <?= implode(', ',$nouns)?></p>
    <p> Most used Verbs: <?= implode(', ',$verbs)?></p>
    <p> Most used Adjectives: <?= implode($adjective)?></p>
    <img src = "https://f4.bcbits.com/img/a0887979110_10.jpg" alt="ozma" width="160" height="160" style="display:block;margin-left:auto;margin-right:auto;">
</body>
</html>