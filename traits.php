   <?php
   trait VideoPlayer {
      public function playVideo(){
      echo "Playing Video";
      }
   }
   trait PhotoTaker{
      public function takePhoto(){
      echo "Taking photo";
      }
   }
   class TV {
      use VideoPlayer;
   }
   class Camera{
      use PhotoTaker;
   }

   class SmartPhone{
      use VideoPlayer,PhotoTaker;
   }

   $tv = new TV();
   $tv->playVideo();

   $camera = new Camera();
   $camera->takePhoto();

   $smartPhone = new SmartPhone();
   $smartPhone->takePhoto();
   $smartPhone->playVideo();

   ?>