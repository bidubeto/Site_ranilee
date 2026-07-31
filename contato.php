<?php include 'header.php'; ?>

<link rel="stylesheet" href="contato.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<main>
    <section class="contact-hero">
        <h3>Contacto</h3>
        <p class="editorial-italic">Nos encantaría saber de vos.</p>
    </section>

    <section class="contact-section">
        <div class="contact-grid">
            <div class="contact-info">
                <div class="info-item">
                    <p>¿Tienes alguna duda sobre tratamientos de belleza o querés consultar sobre nuestros servicios?</p>
                    <p>No dudes en comunicarte con nosotros. Puedes llamarnos para citas urgentes o completar el formulario.</p>
                </div>
                
                <div class="info-details">
                    <p><i class="fas fa-map-marker-alt"></i> Calle del maestro Casi Trifion Benitez vera, 1941, Barrio San Cristóbal, Asunción</p>
                    <p><i class="fas fa-phone"></i> +595 993 453946</p>
                    <p><i class="fas fa-envelope"></i> ranileeaniceto@gmail.com</p>
                </div>
            </div>

            <form class="contact-form">
                <div class="form-group">
                    <label for="name">Nombre completo *</label>
                    <input type="text" id="name" name="name" placeholder="Tu nombre" required>
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono *</label>
                    <div class="input-container">
                        <input type="tel" id="phone" name="phone" placeholder="Tu número" required>
                        <i class="fas fa-phone"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <div class="input-container">
                        <input type="email" id="email" name="email" placeholder="tucorreo@electronico.com">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label for="message">Mensaje</label>
                    <textarea id="message" name="message" placeholder="Escribí tus mensajes con detalles..."></textarea>
                </div>
                <button type="submit" class="button submit-button">Enviar Mensaje</button>
            </form>
        </div>

        <div class="map-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3606.843644023249!2d-57.5684334!3d-25.2926719!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x940d3b0704040405%3A0x4040404040404040!2sDel%20Maestro%201941%2C%20Asunci%C3%B3n!5e0!3m2!1spt-BR!2spy!4v1700000000000" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>