<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunter</title>
    <link rel="stylesheet" href="/CSS/style.css">
    <link rel="stylesheet" href="/CSS/volunteer.css">
</head>

<body>
    <header class="header-page">
        <nav class="info">
            <span class="logo"> <strong>Servio</strong></span>
            <ul>
                <li><a href="Homepage.html">Home</a></li>
                <li><a href="">Login</a></li>
                <li><a href=""> sign up</a></li>
            </ul>

        </nav>
    </header>

    <main>


        <div class="search">
            <input type="text" placeholder=" search your Commyunity">
            <button>
                <search> search</search>
            </button>
        </div>

        <section class="missions">

            <!-- First Maission-->
             <?php  foreach( $missions as $mission) : ?>
            <article class="carte">
                <span class="Gategory  Environment  <?php if($mission ['category'] =='Social' ):?> Social
                 <?php elseif($mission ['category'] =='Education'):?> Education 
                    <?php elseif($mission ['category'] =='Health'):?> Health 
                    <?php endif;?>"> <?= htmlspecialchars($mission['category'])?> </span>
                <h2><?= htmlspecialchars($mission['titre']) ;?></h2>
                <p><?= htmlspecialchars($mission['Organization']);?></p>
                <p><?= htmlspecialchars($mission['city']);?> </p>
                <p><?= date('d M Y' , strtotime($mission['date']));?></p>
                <a class="details" href="details.html?id=<?=$mission['id']?>" >View details..</a>
            </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>

</html>