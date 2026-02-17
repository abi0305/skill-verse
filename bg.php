<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen overflow-y-scroll">

  <!-- Section with fixed background -->
  <section
    class="h-screen bg-fixed bg-center bg-cover"
    style="background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470');"
  >
    <div class="flex h-full items-center justify-center bg-black/50">
      <h1 class="text-4xl font-bold text-white">
        Fixed Background
      </h1>
    </div>
  </section>

  <!-- Scrollable content -->
  <section class="h-screen bg-white flex items-center justify-center">
    <p class="text-xl">Scroll down ⬇️</p>
  </section>

</body>
</html>
