 <?php
    session_start();

 
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="description" content="Transfer SQL data effortlessly with the SQL Data Transfer Bot. Automate your data transfers and save time.">
  <meta name="keywords" content="SQL data transfer, data transfer bot, SQL data migration, automated data transfer">
  <meta name="author" content="ABU SALEH">
  <title>SQL Data Transfer Bot - Transfer SQL Data Effortlessly</title>
  
  <!-- Open Graph meta tags -->
  <meta property="og:title" content="SQL Data Transfer Bot - Transfer SQL Data Effortlessly">
  <meta property="og:description" content="Transfer SQL data effortlessly with the SQL Data Transfer Bot. Automate your data transfers and save time.">
   <meta property="og:url" content="<?php echo base();?>/">
  
  <!-- Twitter meta tags -->
   <meta name="twitter:title" content="SQL Data Transfer Bot - Transfer SQL Data Effortlessly">
  <meta name="twitter:description" content="Transfer SQL data effortlessly with the SQL Data Transfer Bot. Automate your data transfers and save time.">
 
  
  <!-- Favicon -->
      <link rel="sitemap" type="application/xml" title="Sitemap" href="<?php echo base();?>/sitemap.xml">

  <link rel="icon" href="favicon.png">  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .chat-container {
   
        
       <?php if(isMobile()){
    
    
?>
     max-width: 385px;
        margin: 50px auto;
        text-align: center;
        background-color: #ffffff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 5px solid #ccc; /* Add border styling */ 
        
        <?}else{?>
   max-width: 800px;
        margin: 50px auto;
        text-align: center;
        background-color: #ffffff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 5px solid #ccc; /* Add border styling */
            <?}?>
        }

      

    .message {
      margin-bottom: 20px;
    }

    .user-message {
      text-align: right;
    }

    .bot-message {
      text-align: left;
    }

    .user-message .message-bubble {
      background-color: #007bff;
      color: #fff;
    }

    .bot-message .message-bubble {
      background-color: #eee;
      color: #333;
    }

    .message-bubble {
      padding: 10px;
      border-radius: 5px;
      display: inline-block;
      max-width: 80%;
      word-wrap: break-word;
    }

  
  </style>
  
</head>

<body>
  <div id="containers" class="chat-container">
    <!-- Dynamic text -->
    <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text">I am a SQL TRANSFER BOT</span>
      </div>
    </div>
    <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text">I can Transfer Your Data Table To Table</span>
      </div>
    </div>
    <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text">I can also Transfer Data Columns To Columns</span>
      </div>
    </div>


    <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text">I am Free For Use</span>
      </div>
    </div>
     <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text"><?php
     $jsonData = file_get_contents('recordofwork.json');
$data = json_decode($jsonData, true);

$transferCount = $data[0]['value'];

$transferText = 'I have transferred ' . $transferCount . ' data so far.';

echo $transferText;

        ?></span>
      </div>
    </div>
        <div class="message bot-message" style="display: none;">
      <div class="message-bubble">
        <span class="text">Click On Start Button</span>
      </div>
    </div>
     <a href="/start" class="btn btn-primary btn-block">Start</a>

    <!-- Start button -->
  </div>
 <div id="blockPage" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: white; z-index: 9999;">
        <h2 id="blockMessage" style="text-align: center; margin-top: 40vh;"></h2>
    </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
  
    const textElements = document.querySelectorAll('.text');
    const synth = window.speechSynthesis;
        var blockExpires = localStorage.getItem('blockExpires');
if (blockExpires && Date.now() < blockExpires) {
        blockPage('Your session is blocked due to security. Please try again later.');
 
    }

     window.addEventListener('DOMContentLoaded', () => {
      setTimeout(() => {
        document.querySelectorAll('.message.bot-message').forEach((element, index) => {
          setTimeout(() => {
            element.style.display = 'block';
            playTextToSpeech(element.innerText);
          }, index * 2000);
        });
      }, 2000);
    });
function blockPage(message) {
            $('#blockMessage').text(message);
            $('#blockPage').show();
            $('#containers').empty();
            $('#containers').append($('#blockPage'));
        }

    function playTextToSpeech(text) {
      const voice = new SpeechSynthesisUtterance(text);
      voice.lang = "en-US";
      voice.volume = 1;
      voice.rate = 1;
      voice.pitch = 1; // Can be 0, 1, or 2
      synth.speak(voice);
    }
  </script>
</body>

</html>
