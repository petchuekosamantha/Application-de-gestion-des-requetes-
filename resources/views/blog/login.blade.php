<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="h-screen flex justify-between font-sans ">
  @dump($errors)
  @csrf


  <div class="w-1/3 flex flex-col justify-center  px-12 bg-white border-solid" >
    
    <div class="mb-8 flex flex-col justify-center items-center">
      <div class="flex items-center space-x-2 r">
        <img src="\image\453de85f-59ad-47aa-a4db-e0a80d975541.jpeg" alt="Logo" class="w-8 h-8">
        <span class="text-3xl font-bold text-gray-800 text-center">SeedProd</span>
      </div>
      <div>
      <h2 class="mt-2 text-2xl text-black-600 flex text-center">Login</h2>
      </div>
    </div>



    <form class="space-y-5" method="post" action="{{ route('do_login') }}">
      @csrf

      <div>
        <label class="block text-sm font-medium text-gray-700">Email Address</label>
        <div class="relative mt-1">
          <input type="email" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="you@example.com" name="email">
          <img src="\image\sugge.jpeg" alt="icon" class="absolute right-3 top-2.5 w-5 h-5 opacity-60">
        </div>
      </div>


      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <div class="relative mt-1">
          <input type="password" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="entrez votre password" name="password"> 
          <img src="icon-password.png" alt="icon" class="absolute right-3 top-2.5 w-5 h-5 opacity-60">
        </div>
      </div>


      <div class="flex items-center">
        <input id="remember" type="checkbox" class="h-4 w-4 text-orange-600 border-gray-300 rounded">
        <label for="remember" class="ml-2 block text-sm text-gray-700">Remember Me</label>
      </div>


      <button type="submit" class="w-full bg-[#16344C] hover:bg-[#6C99C3] text-white font-semibold py-2 rounded-md">
        Log In
      </button>


      <div class=" text-center">
        <a href="#" class="text-sm text-[#16344C] hover:underline">Forgot Your Password?</a>
      </div>
    </form>


    <p class="mt-10 text-xs text-gray-500 ext-xs text-center leading-5">
      Copyright © 2025 Glotelho.<br>
      <a href="#" class="hover:underline  justify-center">Terms of Service</a> | 
      <a href="#" class="hover:underline  justify-center">Privacy Policy</a>
    </p>
  </div>


  <div class="w-auto h-full border-solid-black" >
    <img src="\image\jeune-femme-afro-americaine-pointant-pour-copier-l-espace-sur-fond-bleu.jpg" alt="Login Image" class="object-cover w-full h-full">
  </div>

</body>
</html>
