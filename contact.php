<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous - ImmoZen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>ImmoZen</h1>
                <span class="tagline">Excellence Immobilière</span>
            </div>
            <nav class="nav">
                <ul id="nav-menu">
                    <li><a href="index.html#home">Accueil</a></li>
                    <li><a href="index.html#services">Services</a></li>
                    <li><a href="index.html#listings">Propriétés</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
                <div class="burger-menu" id="burger-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Contact Section -->
    <section class="contact-section" style="margin-top: 100px; padding: 60px 0; background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Contactez-nous</h2>
            <p style="text-align: center; margin-bottom: 3rem; color: #666; font-size: 1.1rem;">
                Entrez en contact avec nos experts immobiliers. Nous sommes là pour vous aider à trouver la maison de vos rêves.
            </p>

            <?php
            // Check if form was submitted
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Collect and sanitize form data
                $name = htmlspecialchars(trim($_POST['name']));
                $email = htmlspecialchars(trim($_POST['email']));
                $message = htmlspecialchars(trim($_POST['message']));
                
                // Basic validation
                $errors = [];
                
                if (empty($name)) {
                    $errors[] = "Le nom est requis.";
                }
                
                if (empty($email)) {
                    $errors[] = "L'email est requis.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Format d'email invalide.";
                }
                
                if (empty($message)) {
                    $errors[] = "Le message est requis.";
                }
                
                // Display results
                if (empty($errors)) {
                    echo '<div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 10px; margin-bottom: 2rem; border: 1px solid #c3e6cb;">';
                    echo '<h3 style="margin-bottom: 1rem;">Merci de nous avoir contactés!</h3>';
                    echo '<p><strong>Nom:</strong> ' . $name . '</p>';
                    echo '<p><strong>Email:</strong> ' . $email . '</p>';
                    echo '<p><strong>Message:</strong> ' . nl2br($message) . '</p>';
                    echo '<p style="margin-top: 1rem; font-style: italic;">Nous vous répondrons dans les 24 heures.</p>';
                    echo '</div>';
                } else {
                    echo '<div style="background: #f8d7da; color: #721c24; padding: 20px; border-radius: 10px; margin-bottom: 2rem; border: 1px solid #f5c6cb;">';
                    echo '<h3 style="margin-bottom: 1rem;">Veuillez corriger les erreurs suivantes:</h3>';
                    echo '<ul>';
                    foreach ($errors as $error) {
                        echo '<li>' . $error . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                }
            }
            ?>

            <!-- Contact Form -->
            <form class="contact-form" method="POST" action="contact.php" onsubmit="return validateForm(this)">
                <div class="form-group">
                    <label for="name">Nom Complet *</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                           placeholder="Entrez votre nom complet">
                </div>
                
                <div class="form-group">
                    <label for="email">Adresse Email *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           placeholder="Entrez votre adresse email">
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required 
                              placeholder="Parlez-nous de vos besoins immobiliers..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Envoyer le Message</button>
            </form>

            <!-- Contact Information -->
            <div style="margin-top: 4rem; text-align: center;">
                <h3 style="margin-bottom: 2rem; color: #333;">Autres Moyens de Nous Contacter</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <h4 style="color: #667eea; margin-bottom: 1rem;">📧 Email</h4>
                        <p>info@immozen.com</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <h4 style="color: #667eea; margin-bottom: 1rem;">📞 Téléphone</h4>
                        <p>(555) 123-4567</p>
                    </div>
                    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <h4 style="color: #667eea; margin-bottom: 1rem;">📍 Adresse</h4>
                        <p>123 Avenue Immobilière<br>Ville, Province 12345</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>ImmoZen</h3>
                    <p>Votre partenaire de confiance pour trouver la maison parfaite.</p>
                </div>
                <div class="footer-section">
                    <h4>Informations de Contact</h4>
                    <p>📧 info@immozen.com</p>
                    <p>📞 (555) 123-4567</p>
                    <p>📍 123 Avenue Immobilière, Ville, Province 12345</p>
                </div>
                <div class="footer-section">
                    <h4>Liens Rapides</h4>
                    <ul>
                        <li><a href="index.html#home">Accueil</a></li>
                        <li><a href="index.html#services">Services</a></li>
                        <li><a href="index.html#listings">Propriétés</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ImmoZen Immobilier. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
