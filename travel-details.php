<?php include 'includes/header.php' ?>
<div class="header">
    <img src="bootstrap/images/back-img.jpg" alt="Pune to Mumbai" />
    <h2 class="header-title">Pune To Mumbai</h2>
</div>
<section class="container-div fade-in-on-scroll">

    <div class="top-bar">
        <button class="top-bar-button" onclick="history.back()">Back to home</button>
        <div class="result-count">Showing 4 results</div>
    </div>
    <div class="container-new">
        <div class="sidebar">
            <div>
                <h3>Pickup from</h3>
                <ul>

                    <li><i class="bi bi-geo-alt-fill green me-3"></i>Pune</li>
                </ul>
            </div>
            <hr>
            <div>
                <h3>Drop to</h3>
                <ul>
                    <li><i class="bi bi-geo-alt-fill red me-3"></i>Mumbai</li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="car-card">
                <div class="car-info">
                    <img src="bootstrap/images/card-details.png" alt="Mini" />
                    <div class="car-details">
                        <h4>Mini</h4>
                        <hr>
                        <p>4 Seater | AC</p>
                    </div>
                </div>
                <div class="car-price">
                    <div class="amount">₹2,500.00</div>
                    <a class="btn-slide" href="booking.php">Book Now</a>
                </div>
            </div>

            <div class="car-card">
                <div class="car-info">
                    <img src="bootstrap/images/card-details.png" alt="Mini" />
                    <div class="car-details">
                        <h4>Mini</h4>
                        <hr>
                        <p>4 Seater | AC</p>
                    </div>
                </div>
                <div class="car-price">
                    <div class="amount">₹2,500.00</div>
                    <a class="btn-slide" href="booking.php">Book Now</a>
                </div>
            </div>
            <div class="car-card">
                <div class="car-info">
                    <img src="bootstrap/images/card-details.png" alt="Mini" />
                    <div class="car-details">
                        <h4>Mini</h4>
                        <hr>
                        <p>4 Seater | AC</p>
                    </div>
                </div>
                <div class="car-price">
                    <div class="amount">₹2,500.00</div>
                    <a class="btn-slide">Book Now</a>
                </div>
            </div>
            <div class="car-card">
                <div class="car-info">
                    <img src="bootstrap/images/card-details.png" alt="Mini" />
                    <div class="car-details">
                        <h4>Mini</h4>
                        <hr>
                        <p>4 Seater | AC</p>
                    </div>
                </div>
                <div class="car-price">
                    <div class="amount">₹2,500.00</div>
                    <a class="btn-slide">Book Now</a>
                </div>
            </div>

        </div>
    </div>
</section>
<?php include 'includes/footer.php' ?>