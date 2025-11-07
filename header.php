<div class="topnav">
   
   <div class="sticky">   
  <a class="active" href="index.php">Home</a>
  <a href="#news">News</a>

  <div class="dropdown">
  <button class="dropbtn">Other</button>
  <div class="dropdown-content">
    <a href="other.php">Petronas</a>
    <a href="#">BMWPerformance</a>
    <a href="#">Audi Sport</a>

  </div>
  </div>
<a href="#about" class="split">Help</a>
</div>
</div>

<style>
.dropbtn {
  background-color: rgb(25, 25, 25);
  color: white;
  padding: 15px;
  font-size: 15px;
  border: none;
  transition: 0.5s;

}

.dropdown {
  position: relative;
  display: inline-block;
float: left;
}


.dropdown-content {
  display: none;
  position: absolute;
  background-color: rgb(25, 25, 25);
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  
}

.dropdown:hover .dropdown-content {
  animation-name: drop-down;
  animation-duration: 0.3s;
  animation-fill-mode: forwards;
  display: block;
  
}


.dropdown-content a {
  color: #ddd;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  
}

.dropdown-content a:hover {background-color: rgb(56, 38, 97);}

.dropdown:hover .dropdown-content {display: block;}

.dropdown:hover .dropbtn {background-color:rgb(56, 38, 97);}

@keyframes drop-down {
  from { transform: translateY(-10px); opacity: 0; }
  to { transform: translateY(0px); opacity: 1; }
}

@keyframes drop-up {
  from { transform: translateY(0px); opacity: 1; }
  to { transform: translateY(-10px); opacity: 0; }
}

.dropdown:hover .dropdown-content {
  animation-name: drop-down;
  animation-duration: 0.3s;
  animation-fill-mode: forwards;
  display: block;
}

.dropdown:not(:hover) .dropdown-content {
  animation-name: drop-up;
  animation-duration: 0.3s;
  animation-fill-mode: forwards;
  display: none;
}



</style>