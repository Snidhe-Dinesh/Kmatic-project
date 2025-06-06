<footer>
  <div class="footer-container">
    <div class="footer-logo">
    <img src="bootstrap/images/logo-kmatic.png">
      <p>Travelling in different direction and exploring unknown spots is the new sensation building</p>
      <div class="social-icons">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-twitter"></i></a>
        <a href="#"><i class="bi bi-youtube"></i></a>
      </div>
    </div>

    <div class="footer-links">
      <div class="footer-section">
        <h4>Quick Link</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Devices</a></li>
          <li><a href="contact.php">contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Support</h4>
        <ul>
          <li><a href="#">Customer Support</a></li>
          <li><a href="#">Disclaimers</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Contact Us</h4>
        <ul>
          <li><i class="bi bi-telephone"></i> +91 9876543210</li>
          <li><i class="bi bi-envelope"></i> kmaticcabs@gmail.com</li>
        </ul>
        <h4 class="mt-3">OUR OFFICE</h4>
        <ul>
        <li><i class="bi bi-geo-alt-fill"></i> Market Place, Alsa Bazar 78712</li>

        </ul>


      </div>

     

      <div class="footer-section-large">
      <h4>Cities</h4>
      <div class="d-footer-flex">
        <div>
        <ul>
          <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Satara</a></li>
          <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Shirdi</a></li>
          <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Kolhapur</a></li>
          <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Ratnagiri</a></li>
          <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Sambhajinagar</a></li>




        </ul></div>
        <div>
        <ul>
        <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Pune</a></li>
        <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Nashik</a></li>
        <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Mumbai</a></li>
        <li><img class="me-2" src="bootstrap/images/footer-icon.png" alt=""> Mandeshi Cabs in <a class="footer-link" href="">Mahabaleshwar</a></li>




          
        </ul></div></div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
  Copyright © 2025 - All right reserved by Kmatic Cabs Ltd | Design and Marketing
  </div>
</footer>
<script>
    function showTab(tabId) {
      const tabs = document.querySelectorAll('.tab');
      const panes = document.querySelectorAll('.tab-pane');
      tabs.forEach(tab => tab.classList.remove('active'));
      panes.forEach(pane => pane.classList.remove('active'));
      document.querySelector(`.tab[onclick="showTab('${tabId}')"]`).classList.add('active');
      document.getElementById(tabId).classList.add('active');
    }
    document.addEventListener("DOMContentLoaded", () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      console.log("Observed:", entry.target);
      if (entry.isIntersecting) {
        console.log("Showing:", entry.target); 
        entry.target.classList.add('show');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1
  });

  document.querySelectorAll('.fade-in-on-scroll').forEach(el => {
    observer.observe(el);
  });
});
// -----
const counters = document.querySelectorAll('.about-cards .card h3');
    let started = false;

    function startCount(counter) {
      const target = parseFloat(counter.getAttribute('data-value'));
      const suffix = counter.getAttribute('data-suffix');
      let current = 0;

      const increment = target > 10 ? target / 100 : 0.1;

      const interval = setInterval(() => {
        current += increment;

        if (current >= target) {
          counter.innerText = (Math.round(target * 10) / 10) + suffix;
          clearInterval(interval);
        } else {
          counter.innerText =
            (target > 10
              ? Math.round(current)
              : current.toFixed(1)) + suffix;
        }
      }, 20);
    }

    window.addEventListener('scroll', () => {
      const top = counters[0].getBoundingClientRect().top;
      if (top < window.innerHeight && !started) {
        counters.forEach(c => startCount(c));
        started = true;
      }
    });
  </script>
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>


</body>
</html>