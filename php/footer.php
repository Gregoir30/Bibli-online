<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h2 class="logo-text">Biblio-Online</h2>
                <p>
                    Votre source de connaissance et de divertissement. Explorez des milliers de livres et plongez dans de nouvelles aventures.
                </p>
                <div class="contact">
                    <span><i class="fas fa-phone"></i> &nbsp; 123-456-789</span>
                    <span><i class="fas fa-envelope"></i> &nbsp; info@biblio-online.com</span>
                </div>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-section links">
                <h2>Liens Rapides</h2>
                <ul>
                    <li><a href="/index.php">Accueil</a></li>
                    <li><a href="/results.php">Catalogue</a></li>
                    <li><a href="#">À Propos</a></li>
                    <li><a href="#">Contact</a></li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="/admin.php">Admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="footer-section contact-form">
                <h2>Contactez-nous</h2>
                <br>
                <form action="#" method="post">
                    <input type="email" name="email" class="text-input contact-input" placeholder="Votre adresse email...">
                    <textarea rows="4" name="message" class="text-input contact-input" placeholder="Votre message..."></textarea>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> Biblio-Online | Conçu par D-CLIC
    </div>
</footer>