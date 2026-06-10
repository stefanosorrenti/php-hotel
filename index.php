    <?php

    $hotels = [

        [
            'name' => 'Hotel Belvedere',
            'description' => 'Hotel Belvedere Descrizione',
            'parking' => true,
            'vote' => 4,
            'distance_to_center' => 10.4
        ],
        [
            'name' => 'Hotel Futuro',
            'description' => 'Hotel Futuro Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 2
        ],
        [
            'name' => 'Hotel Rivamare',
            'description' => 'Hotel Rivamare Descrizione',
            'parking' => false,
            'vote' => 1,
            'distance_to_center' => 1
        ],
        [
            'name' => 'Hotel Bellavista',
            'description' => 'Hotel Bellavista Descrizione',
            'parking' => false,
            'vote' => 5,
            'distance_to_center' => 5.5
        ],
        [
            'name' => 'Hotel Milano',
            'description' => 'Hotel Milano Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 50
        ],

    ];

    
    $filterParking = $_GET["filtraParcheggio"] ? $_GET["filtraParcheggio"] : 'off';

    

    ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotels</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
    <!-- Header -->
     <header>
        <h1 class='text-danger text-center p-3'>LISTA HOTEL</h1>
     </header>


    <!-- Main -->
    <main>

        <!-- Form section -->
         <section>
            <h2>Filtri:</h2>
            <form >
                <input class="form-check-input" type="checkbox" value='on' name="filtraParcheggio">
                <label class="form-check-label" for="filtraParcheggio">
                Parcheggio disponibile
                </label>
                

                <button class=' btn btn-primary' type='submit' method='GET'>OK</button>
            </form>
         </section>

        <!-- Table -->
         <table class="table table-striped-columns">
            <thead>

                <tr>
                    <th>Nome</th>
                    <th>Descrizione</th>
                    <th>Parcheggio</th>
                    <th>Valutazione</th>
                    <th>Distanza dal centro</th>
                </tr>
                
            </thead>

            <tbody>
                <?php if($filterParking === 'off') { ?>

                <?php foreach($hotels as $hotel) { ?>

                        <tr>
                            
                            <?php foreach($hotel as $key => $value){
                                
                                if($key === 'parking' && $value === true) {
                                    echo '<td>Disponibile</td>';
                                } elseif($key === 'parking' && $value === false) {
                                    echo '<td>Non disponibile</td>';
                                };?>
                                <td><?php  echo $value ?></td>
                            <?php } ?>

                        </tr>

                    <?php } ?>
                        

                <?php } elseif($filterParking === 'on') {?>
                    
                    
                <?php foreach($hotels as $hotel) { ?>
                    
                    <tr>
                        <?php if($hotel["parking"] === true) {?>

                            <?php foreach($hotel as $key => $value){ 
                                if($key === 'parking' && $value === true) {
                                    echo '<td>Disponibile</td>';
                                }?>

                                <td><?php echo $value ?></td>
                            <?php } ?>

                        <?php }?>

                    </tr>
                <?php  } ?>
                    
                    
                <?php };?>
            </tbody>

            
         </table>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>