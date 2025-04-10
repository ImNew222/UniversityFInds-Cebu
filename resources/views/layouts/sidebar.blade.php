<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/sidebar.css'])
    @vite(['resources/css/header.css', 'resources/css/map.css', 'resources/js/button.js', 'resources/css/info.css', 'resources/css/info-tabs.css', 'resources/css/buttonup.css', 'resources/css/mapsinfo.css', 'resources/js/infomaps.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

</head>

<body>
    @include('layouts.button')

    <button id="menu-toggle">&#9776;</button>

    <!-- Sidebar -->
    <div id="sidebar">
        <ul>
            <h2>Cebu Universities Finders</h2>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('school') }}">Find Universities</a></li>
            <li><a href="#">Find a Course</a></li>
            <li><a href="{{ route('recommendations.show') }}">Customized</a></li>
        </ul>

        <ul>
            <li><a href="{{ url('about') }}">About</a></li>
        </ul>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const menuToggle = document.getElementById("menu-toggle");
            const sidebar = document.getElementById("sidebar");

            let isResizing = false;

            // Toggle Sidebar Open/Close
            menuToggle.addEventListener("click", function() {
                sidebar.classList.toggle("show");
            });

            // Hide Sidebar When Clicking Outside
            document.addEventListener("click", function(event) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && !isResizing) {
                    sidebar.classList.remove("show");
                }
            });

            // Enable Sidebar Resizing
            const resizeHandle = document.createElement("div");
            resizeHandle.classList.add("resize-handle");
            sidebar.appendChild(resizeHandle);

            resizeHandle.addEventListener("mousedown", function(event) {
                isResizing = true;
                document.addEventListener("mousemove", resizeSidebar);
                document.addEventListener("mouseup", stopResizing);
            });

            function resizeSidebar(event) {
                const newWidth = event.clientX - sidebar.offsetLeft;
                if (newWidth > 150 && newWidth < 600) { // Limit sidebar size
                    sidebar.style.width = newWidth + "px";
                }
            }

            function stopResizing() {
                isResizing = false;
                document.removeEventListener("mousemove", resizeSidebar);
                document.removeEventListener("mouseup", stopResizing);
            }
        });
    </script>
</body>

</html>
