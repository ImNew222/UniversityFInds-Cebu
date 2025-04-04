<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/sidebar.css'])
</head>

<body>
    <button id="menu-toggle">&#9776;</button>

    <!-- Sidebar -->
    <div id="sidebar">
        <ul>
            <h2>Cebu Universities Finders</h2>
            <li><a href="{{ url('main') }}">Home</a></li>
            <li><a href="{{ url('school') }}">Find Universities</a></li>
            <li><a href="#">Find a Course</a></li>
            <li><a href="#">Customized</a></li>
        </ul>

        <ul>
            <li><a href="#">About</a></li>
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
