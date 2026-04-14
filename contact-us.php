<?php include("common/header-inner.php");?>
  <div class="inner-hero">
    <div class="container">
      <ul class="breadcrumb">
        <li> <a href="index.php">Home</a> </li>
        <li> Contact Us</li>
      </ul>
      <h1>Have Questions? Let’s Connect</h1>  
      <p class="content-para">We’d love to hear from you! Whether you have a question, need more details, or want to <br>discuss your next project, our team is here to help.</p>  
    </div>
  </div>
 
  <section class="about-2 bgnone">
    <div class="container">
      <h2>Worldwide Presence, Local Expertise</h2>
      <p class="content-para">With operations in India and Germany, we bring world-class technology expertise to businesses across the globe. Our global footprint ensures seamless collaboration, faster delivery, and industry-specific insights — wherever you are.</p>
      <div class="inner">
        <div class="item">
          <div class="country-title">
            <div class="icon">
              <img src="img/india-pin.png" alt="" class="w-100">
            </div>
            <div>
              <h3>Development Office (India)</h3>
              <h4>AbstractIT Group</h4>
            </div>
          </div>
          <ul class="address">
            <li>
              <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
              <p>Gajanan Dham, Khamla Road, Nagpur, Maharashtra, India. 440025</p>
            </li>
            <li>
              <div class="icon"><i class="fa-solid fa-phone"></i></div>
              <p> +91-9923290693 / +91-9096300320</p>
            </li>
            <li>
              <div class="icon"><i class="fa-solid fa-envelope"></i></div>
              <p> contact@abstractitgroup.com</p>
            </li>
          </ul>
        </div>
        <div class="item">
          <div class="country-title">
            <div class="icon">
              <img src="img/germany-pin.png" alt="" class="w-100">
            </div>
            <div>
              <h3>Germany</h3>
              <h4>AbstractIT Group</h4>
            </div>
          </div>
          <ul class="address">
            <li>
              <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
              <p>Dimbeck Mulheim as der Ruhr - 45470</p>
            </li>
            <li>
              <div class="icon"><i class="fa-solid fa-phone"></i></div>
              <p> +49-1625956500</p>
            </li>
            <li>
              <div class="icon"><i class="fa-solid fa-envelope"></i></div>
              <p> contact@abstractitgroup.com</p>
            </li>
          </ul>
        </div>

        <div class="item">
          <h3>Send Us a Message</h3>
          <p>Fill out the form below and we'll get back to you within 24 hours.</p>
          <form id="contact-form" method="post" action="submit_contact.php" role="form" class="contactForm">
            <div class="messages" id="contact"></div>
            <?php if($_REQUEST['msg']=="success"){?>
                <div class="alert alert-success">Your request has been posted successfully. </div>
            <?php }?>
            <div class="form-group">
              <input  id="form_name" type="text" name="name" placeholder="Name" class="form-control" required data-error="Firstname is required.">
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group">
              <input id="form_email" type="email" name="email" placeholder="Email" class="form-control" required data-error="Valid email is required.">
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group">
              <input  id="form_phone" type="tel" name="phone" placeholder="Phone" class="form-control" required>
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group">
              <input type="text" name="ser" placeholder="Service Intrested In" class="form-control">
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group">
              <textarea id="form_message" name="message" class="form-control" placeholder="Message" required data-error="Please,leave us a message."></textarea>
              <div class="help-block with-errors"></div>
            </div>
            <button type="submit" class="contactsubmitBtn">Send Message</button>
          </form>
        </div>

        <div class="item">
          <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d553.3150444541279!2d79.05328652249993!3d21.102792413914315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1763968355845!5m2!1sen!2sin" width="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>

<?php include("common/footer.php");?>