<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<?php wp_head(); ?>

</head>

<body <?php body_class("bg-gray-50"); ?>>

<header class="bg-white shadow-md">

<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

<!-- LOGO / NAME -->
<div class="text-2xl font-bold text-gray-900">
<a href="<?php echo home_url(); ?>">
Smile Center
</a>
</div>

<!-- NAVIGATION -->
<nav class="hidden md:flex space-x-8 text-gray-700 font-medium">

<a href="#" class="hover:text-blue-600 transition">
Home
</a>

<a href="#" class="hover:text-blue-600 transition">
Services
</a>

<a href="#" class="hover:text-blue-600 transition">
About
</a>

<a href="#" class="hover:text-blue-600 transition">
Contact
</a>

</nav>

<!-- CTA BUTTON -->
<a href="#" class="hidden md:block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
Book Appointment
</a>

<!-- MOBILE BUTTON -->
<button id="menu-btn" class="md:hidden text-gray-700 text-2xl">
☰
</button>

</div>

<!-- MOBILE MENU -->

<div id="mobile-menu" class="hidden px-6 pb-6 md:hidden">

<a href="#" class="block py-2 text-gray-700 hover:text-blue-600">
Home
</a>

<a href="#" class="block py-2 text-gray-700 hover:text-blue-600">
Services
</a>

<a href="#" class="block py-2 text-gray-700 hover:text-blue-600">
About
</a>

<a href="#" class="block py-2 text-gray-700 hover:text-blue-600">
Contact
</a>

</div>

</header>

<script>

const btn = document.getElementById('menu-btn')
const menu = document.getElementById('mobile-menu')

btn.addEventListener('click', () => {
menu.classList.toggle('hidden')
})

</script>