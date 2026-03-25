<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body {
        background-color: rgba(140, 184, 212, 1);
        color: #152a41ff;
    }

    /*navbar*/

    * {
        margin: 0;
        padding: 0;
    }

    header {
        background-color: rgba(115, 168, 203, 1);
        height: 50px;
        position: sticky;
        top: 0;
        display: flex;
        justify-content: space-between;
        padding: 0px 15px;
        z-index: 100;
    }

    nav {
        position: sticky;
        display: flex;
        line-height: 50px;
        gap: 20px;
    }

    a {
        text-decoration: none;
        font-family: Georgia, 'Times New Roman', Times, serif;
        color: #152a41ff;
    }

    .search {
        margin-top: 8px;
    }

    #searchbutton {
        position: sticky;
        background-color: rgba(159, 208, 239, 1);
        border: outset rgba(67, 109, 136, 1);
        border-radius: 7px;
        align-items: center;
        font-family: Georgia, 'Times New Roman', Times, serif;
        color: #152a41ff;
        height: 35px;
        transition: background-color 0.3 ease;
    }

    #searchbutton:hover {
        background-color: rgba(85, 149, 191, 1);
        cursor: pointer;
    }

    h1 {
        text-align: center;
        font-size: xxx-large;
    }

    p {
        text-align: center;
        font-size: larger;
    }

/*contacts*/
    .contacts {
        background: rgba(115, 168, 203, 1);
        margin: 60px;
        margin-left: 350px;
        padding: 100px;
        border: outset rgba(67, 109, 136, 1);
        border-radius: 10px;
        border-width: 5px;
        box-shadow: 0 0 10px black;
        width: 30%;
    }

    .feedback {
        background: rgba(115, 168, 203, 1);
        font-family: Georgia, 'Times New Roman', Times, serif;
        font-size: larger;
        padding: 50px;
        box-shadow: 0 0 10px black;
    }

    input[type="text"] {
        padding: 7px;
        width: 50%;
        border: 4px outset rgba(67, 109, 136, 1);
        background-color: rgb(192, 228, 250);
    }

    input[type="textfield"] {
        padding: 30px;
        width: 47%;
        border: 4px outset rgba(67, 109, 136, 1);
        background-color: rgb(192, 228, 250);
        text-align: left;
    }

    h2 {
        text-align: left;
        font-size: xxx-large;
    }

    .submit {
        background-color: rgba(159, 208, 239, 1);
        color: #152a41ff;
        font-family: Georgia, 'Times New Roman', Times, serif;
        border: outset rgba(67, 109, 136, 1);
        border-radius: 10px;
        transition: background-color 0.3 ease;
        padding: 10px;
        width: 6%;
    }

    .submit:hover {
        background-color: rgba(85, 149, 191, 1);
        cursor: pointer;
    }

    footer {
        margin-top: 50px;
        font-family: Georgia, 'Times New Roman', Times, serif;
        text-align: center;
        font-size: larger;
    }
</style>

<body>

    <header>
        <nav>
            <a href="yeyeyeye.php"> Home </a>
            <a href="about.php"> About </a>
            <a href="products.php"> Products </a>
            <a href="contactus.php "> Contact Us </a>
            <a href="admin.php"> Admin </a>

        </nav>
    </header>
    </div>
    <br>

    <div class="contacts">

        <h1> CONTACT US </h1>
        <br>
        <p> Email: yeyeye@gmail.com </p>
        <p> Phone: +098 765 4321 </p>
        <p> Location: QC </p>

    </div>
    <br><br>

    <form class="feedback">
        <h2> Give Us a Feedback! </h2> <br><br>
        <label> <b>Name:</b> </label><br>
        <input type="text">
        <br><br>
        <label> <b>Email/Contact No:</b> </label><br>
        <input type="text">
        <br><br>
        <label> <b>Feedback:</b> </label><br>
        <input type="textfield">
        <br><br>
        <button class="submit"> Submit </button>
    </form>

    <footer>
        <h5 align="center"><b> © 2026 MyKaeyaSantuary Shop — All Rights Reserved </b></h5>
    </footer>
</body>

</html>