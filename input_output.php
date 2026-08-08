<?php
// Initialize the form values.
$name = "";
$birthdate = "";
$favoriteColor = "";
$favoritePlace = "";
$nickname = "";

// Determine whether the form was submitted.
$formSubmitted = $_SERVER["REQUEST_METHOD"] === "POST";

if ($formSubmitted) {
    // Retrieve and clean the values entered by the user.
    $name = trim($_POST["name"] ?? "");
    $birthdate = trim($_POST["birthdate"] ?? "");
    $favoriteColor = trim($_POST["favorite_color"] ?? "");
    $favoritePlace = trim($_POST["favorite_place"] ?? "");
    $nickname = trim($_POST["nickname"] ?? "");
}

// Protect values before displaying them on the page.
function safeOutput($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frank Solomon Wk 2 Performance Assessment</title>
</head>
<body>
    <h1>Frank Solomon Wk 2 Performance Assessment</h1>

    <form method="post">
        <p>
            <label for="name">Enter your name:</label>
            <input type="text" id="name" name="name"
                   value="<?= safeOutput($name) ?>">
        </p>

        <p>
            <label for="birthdate">Enter your date of birth:</label>
            <input type="text" id="birthdate" name="birthdate"
                   value="<?= safeOutput($birthdate) ?>">
        </p>

        <p>
            <label for="favorite_color">Enter your favorite color:</label>
            <input type="text" id="favorite_color" name="favorite_color"
                   value="<?= safeOutput($favoriteColor) ?>">
        </p>

        <p>
            <label for="favorite_place">Enter your favorite place to visit:</label>
            <input type="text" id="favorite_place" name="favorite_place"
                   value="<?= safeOutput($favoritePlace) ?>">
        </p>

        <p>
            <label for="nickname">Enter your nickname:</label>
            <input type="text" id="nickname" name="nickname"
                   value="<?= safeOutput($nickname) ?>">
        </p>

        <button type="submit">Submit Information</button>
    </form>

    <?php if ($formSubmitted): ?>
        <?php var_dump($_POST); ?>
        <h2>Your Information</h2>

        <p>
            <?= $name !== ""
                ? "Your name is " . safeOutput($name) . "."
                : "You didn't enter your name." ?>
        </p>

        <p>
            <?= $birthdate !== ""
                ? "Your date of birth is " . safeOutput($birthdate) . "."
                : "You didn't enter your date of birth." ?>
        </p>

        <p>
            <?= $favoriteColor !== ""
                ? "Your favorite color is " . safeOutput($favoriteColor) . "."
                : "You didn't enter your favorite color." ?>
        </p>

        <p>
            <?= $favoritePlace !== ""
                ? "Your favorite place to visit is " . safeOutput($favoritePlace) . "."
                : "You didn't enter your favorite place to visit." ?>
        </p>

        <p>
            <?= $nickname !== ""
                ? "Your nickname is " . safeOutput($nickname) . "."
                : "You didn't enter your nickname." ?>
        </p>
    <?php endif; ?>
</body>
</html>