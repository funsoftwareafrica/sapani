<?php
session_start();
include 'includes/header.php';
include 'includes/db.php'; // Ajout de l'inclusion de la base de données
?>

<div id="welcomeCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#welcomeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#welcomeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#welcomeCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/carousel/slide1.jpg" class="d-block w-100" alt="Image de produits agricoles frais">
            <div class="carousel-caption d-none d-md-block">
                <h1>Bienvenue chez SAPANI</h1>
                <p class="lead">Votre marché local en ligne, connectant directement les producteurs aux consommateurs. Découvrez des produits agricoles frais, de qualité, et soutenez l'économie locale.</p>
                <a href="catalogue.php" class="btn btn-success btn-lg mt-3">
                    Découvrir le catalogue <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/carousel/slide2.jpeg" class="d-block w-100" alt="Agriculteur dans son champ">
            <div class="carousel-caption d-none d-md-block">
                <h1>Soutenez les producteurs locaux</h1>
                <p class="lead">Chaque achat contribue directement au développement de notre agriculture et de nos communautés.</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images/carousel/slide3.jpeg" class="d-block w-100" alt="Produits frais dans un panier">
            <div class="carousel-caption d-none d-md-block">
                <h1>Fraîcheur et qualité garanties</h1>
                <p class="lead">Des récoltes du jour directement chez vous, sans intermédiaires.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="row text-center mt-5">
    <div class="col-md-4">
        <div class="p-3 border bg-light rounded shadow-sm">
            <i class="fas fa-tractor fa-4x text-info mb-3"></i>
            <h3>Direct Producteur</h3>
            <p>Achetez directement auprès des agriculteurs et bénéficiez de produits ultra-frais.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 border bg-light rounded shadow-sm">
            <i class="fas fa-seedling fa-4x text-success mb-3"></i>
            <h3>Qualité garantie</h3>
            <p>Nous sélectionnons les meilleurs produits locaux, cultivés avec passion et soin.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 border bg-light rounded shadow-sm">
            <i class="fas fa-heart fa-4x text-danger mb-3"></i>
            <h3>Soutien local</h3>
            <p>Chaque achat contribue directement à la communauté agricole de votre région.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>