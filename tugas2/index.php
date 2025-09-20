<?php
    $buahbuahan = [
        "buah" => ["Mangga", "Jeruk", "Alpukat"],
        "rasa" => ["Manis, kadang kecut", "Kecut", "Biasa Aja"]
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <span class="navbar-brand mb-3 h1">Daftar Buah -buahan</span>
        </div>
    </nav>
    <div class ="d-flex gap-3">
        <?php for($i = 0; $i < 3; $i++): ?>
         <?php echo "<br>"; ?>
          <?php if($buahbuahan["buah"][$i] == "Jeruk"): ?>
               <div class="card text-bg-warning col-2">
                    <div class="card-body">
                        <h5 class="card-text"><?php echo $buahbuahan["buah"][$i] ?> </h5>
                        <p class="card-text"><?php echo $buahbuahan["rasa"][$i] ?> </p>
                    </div>
                </div>
           <?php else: ?>
                <div class="card text-bg-light col-2">
                    <div class="card-body">
                        <h5 class="card-text"><?php echo $buahbuahan["buah"][$i] ?> </h5>
                        <p class="card-text"><?php echo $buahbuahan["rasa"][$i] ?></p>
                    </div>
                </div> 
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</body>
</html>