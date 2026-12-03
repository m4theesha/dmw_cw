<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Medicare</title>
    <link rel="stylesheet" href="style.css">
    <!--Tailwind cdn import-->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!--Google fonts api for icons-->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>

<body>
    <!--the sidebar-->
    <div class="main flex w-full">
        <div id="sidebar1" class="flex fixed items-center w-fit h-svh z-50 p-6 pr-0">
            <?php include 'partials/extra/sidebar.html'; ?>
        </div>
        <div id="header1" class="flex absolute w-full h-fit z-49 p-6 pl-24">
            <?php include 'partials/extra/header.html'; ?>
        </div>
        <!--sections-->
        <div class="w-svw h-svh pt-24 pl-24 pb-6 pr-6 bg-[#f3f3f3]">
            <section class="w-full h-full"></section>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>