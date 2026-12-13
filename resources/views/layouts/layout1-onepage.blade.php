<!DOCTYPE html>
<html lang="en">
<x-head />

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <x-loader />


    <div class="page-wrapper">

        @yield('content')

        <x-mobile-nav />
        <x-scroll-to-top />
        <x-scripts />

</body>

</html>