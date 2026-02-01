<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Real time chat app</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
</head>
<body>

    <div class="wrapper">
        <section class="form signup">
            <header>Real Time Chat App</header>
            <form action="#">
                <div class="error-txt">this is an error message!</div>
                <div class="name-details">
                    <div class="field input">
                        <label>First Name</label>
                        <input type="text" placeholder="First Name">
                    </div>
                    <div class="field input">
                        <label>Last Name</label>
                        <input type="text" placeholder="Last Name">
                    </div>
                    </div>
                    <div class="field input">
                        <label>Email Address</label>
                        <input type="email" placeholder="Enter Your Email">
                    </div>
                    <div class="field input">
                        <label>Password</label>
                        <input type="password" placeholder="Enter Your Password">
                    </div>
                    <div class="field image">
                        <label>Select Image</label>
                        <input type="file">
                    </div>
                    <div class="feild button">
                        <input type="submit" value="continue to chat">
                    </div>
            </form>
            <div class="link">
                Already signed up? <a href="#">Login now</a>
            </div>
        </section>
    </div>
    
    <script src="pass-show-hide.js"></script>
    <script src="signup.js"></script>

</body>
</html>