   <!DOCTYPE html>
   <html lang="en">

   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <meta http-equiv="X-UA-Compatible" content="ie=edge">
       <title>Document</title>
       @vite('resources/css/footer.css')
       

   </head>

   <body>



       <footer id="footer">
           <div class="col col1">
               <h3 class="content-h">UniversityFinds</h3>
               <div class="social">

                   <a href="#" target="_blank" class="link"><img src="https://assets.codepen.io/9051928/x.png"
                           alt="" /></a>
                   <a href="#" target="_blank" class="link"><img
                           src="https://assets.codepen.io/9051928/youtube_1.png" alt="" /></a>
               </div>
               <p style="color: #818181; font-size: smaller">2025 © All Rights Reserved</p>
           </div>
           <div class="col col2">
               <p>About</p>
               <p>Our mission</p>
               <p>Privacy Policy</p>
               <p>Terms of service</p>
           </div>
           <div class="col col3">
               <p>Services</p>
               <p>Testing</p>
               <p>Join our team</p>
               <a href="{{ route('login') }}""><p>Admin | Login</p></a>
               
           </div>
           <div class="backdrop"></div>
       </footer>

   </body>

   </html>
