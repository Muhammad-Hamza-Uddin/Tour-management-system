<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="packages.css">
</head>
<style>  
         .booking {
            padding: 5rem 5%;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.8), rgba(102, 16, 242, 0.8));
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .booking::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1fff968d-27cb-409c-9a87-6781f9fdaa95.png') no-repeat center center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        
        .booking-container {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            align-items: center;
        }
        
        .booking-text {
            max-width: 500px;
        }
        
        .booking-text h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .booking-form {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .booking-btn {
            width: 100%;
            padding: 1rem;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .booking-btn:hover {
            background-color: #ebecefff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
body {
  font-family: "Lato", sans-serif;
  transition: background-color .5s;
}

.sidenav {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #111;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
.style {
  font-family: Arial, sans-serif;
  color: #333;
  text-align: center;
  margin-top: 20px;
}
</style>
</head>
<body>
<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <a href="home.html">Home</a>
  <a href="packages.html">Package</a>
  <a href="Features.html">Features</a>
  <a href="booking.php">booking</a>
  <a href="contact.html">Contact us</a>
</div>

<div id="main">
  <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776;</span>


<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
  document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
  document.body.style.backgroundColor = "white";
}
</script>
         <section class="booking" id="booking">
        <div class="booking-container">
            <div class="booking-text">
                <h2>Ready for Your Next Adventure?</h2>
                <p>Fill out the form to book your dream vacation or get a personalized quote. Our travel experts will contact you with the best options for your needs and budget.</p>
            </div>
            
            <div class="booking-form">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // Form processing logic would go here
                    $name = htmlspecialchars($_POST['name'] ?? '');
                    $email = htmlspecialchars($_POST['email'] ?? '');
                    $phone = htmlspecialchars($_POST['phone'] ?? '');
                    $tour = htmlspecialchars($_POST['tour'] ?? '');
                    $date = htmlspecialchars($_POST['date'] ?? '');
                    $people = htmlspecialchars($_POST['people'] ?? '');
                    
                    echo '<div style="padding: 1rem; background-color: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 1rem;">
                        Thank you for your booking request, '.$name.'! We have received your details for the '.$tour.' tour. Our team will contact you soon at '.$email.' or '.$phone.' to confirm your booking.
                    </div>';
                }
                ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tour">Select Tour</label>
                        <select id="tour" name="tour" class="form-control" required>
                            <option value="">-- Choose a Tour --</option>
                            <option value="Greek Island Hopping">Greek Island Hopping</option>
                            <option value="Bali Adventure">Bali Adventure</option>
                            <option value="Kenyan Safari">Kenyan Safari</option>
                            <option value="Japanese Spring">Japanese Spring</option>
                            <option value="Swiss Alps Explorer">Swiss Alps Explorer</option>
                            <option value="American Southwest">American Southwest</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Preferred Travel Date</label>
                        <input type="date" id="date" name="date" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="people">Number of People</label>
                        <input type="number" id="people" name="people" min="1" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="booking-btn">Submit Booking Request</button>
                </form>
            </div>
        </div>
    </section>
    
</body>
</html>