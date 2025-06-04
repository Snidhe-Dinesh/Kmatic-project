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
          <li><a href="#">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Devices</a></li>
          <li><a href="#">Blogs</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Contact Us</h4>
        <ul>
          <li><a href="#"><i class="fas fa-phone-alt"></i> +91 9876543210</a></li>
          <li><a href="#"><i class="fas fa-envelope"></i> kmaticcabs@gmail.com</a></li>
        </ul>
        <h4 class="mt-3">OUR OFFICE</h4>
        <ul>
        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Market Place, Alsa Bazar 78712</a></li>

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

      <div class="footer-section-large">
      <h4>Cities</h4>
      <div class="d-flex">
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
  </script>

</body>
</html>