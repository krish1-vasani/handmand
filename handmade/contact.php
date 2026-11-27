<?php require 'includes/header.php';
$sent=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
 if(strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($subject)<3||strlen($message)<10) flash('Please complete every field with valid information.');
 else {
  try {
   q("INSERT INTO contact_messages(name,email,subject,message) VALUES(?,?,?,?)",[$name,$email,$subject,$message]);
   $sent=true;
  } catch(Throwable $ex) {
   error_log('Contact form submission failed: '.$ex->getMessage());
   flash('We could not save your message right now. Please try again later.');
  }
 }
}
head('Contact Us'); ?>
<section class="page-hero compact"><span class="eyebrow">WE'RE HERE TO HELP</span><h1>Let's talk <em>craft.</em></h1><p>Questions about an order, an artisan, or joining the marketplace? Send us a message.</p></section>
<div class="contact-layout"><div class="contact-aside box"><span class="eyebrow">GET IN TOUCH</span><h2>Good things start with a conversation.</h2><p>Use the form to prepare your enquiry. Connect your preferred email or support service before deploying this project publicly.</p><div class="contact-point"><span>✉</span><div><b>Customer support</b><small>Order and account questions</small></div></div><div class="contact-point"><span>✦</span><div><b>Artisan support</b><small>Products, profiles and onboarding</small></div></div><div class="notice">Demo note: messages are saved to the contact_messages table for the site administrator to review. Email notifications are not configured in this local demo.</div></div>
<div class="box contact-form"><?php if($sent): ?><div class="success-panel"><div class="success-icon">✓</div><h2>Message checked</h2><p>Thanks for reaching out. Your message has been saved for the marketplace team to review. Email notifications are not configured in this local demo.</p><a class="btn2" href="<?=BASE?>contact.php">Write another message</a></div><?php else: ?><h2>Send an enquiry</h2><form method="post" novalidate><?=csrf()?><label for="name">Your name</label><input id="name" name="name" required minlength="2" value="<?=e($_POST['name']??'')?>"><label for="email">Email address</label><input id="email" name="email" type="email" required value="<?=e($_POST['email']??'')?>"><label for="subject">Subject</label><input id="subject" name="subject" required minlength="3" value="<?=e($_POST['subject']??'')?>"><label for="message">How can we help?</label><textarea id="message" name="message" required minlength="10"><?=e($_POST['message']??'')?></textarea><button type="submit">Validate message →</button></form><?php endif; ?></div></div><?php foot(); ?>