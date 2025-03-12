<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    @vite(['resources/js/app.js','resources/css/app.css'])

</head>
<body>
    <section class="bg-gray-900 h-screen">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <img class="w-12 h-12 mr-2 mb-3" src="/images/Logo-Koperasi.png" alt="logo">
            <p class="flex items-center text-xl font-bold text-white">
                Web Aplikasi Notifikasi Nasabah
            </p>
            <p class="flex items-center mb-6 text-2xl font-bold text-white">
                Koperasi Konsumen Kumbasari Badung
            </p>
            <div class="w-full bg-[#d14334] rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0  dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    {{-- <div class="p-4 loginAlert"></div> --}}
                    @if (session('status'))
                    {{-- <div class="text-center"> --}}

                        <div class="loginAlert border-red-200 bg-red-400 text-white font-bold p-4 rounded-lg text-center">
                            {{ session('status') }}
                        </div>
                    {{-- </div> --}}
                    @endif
                    <h1 class="text-xl font-bold leading-tight tracking-tight md:text-2xl text-white">
                       Login
                    </h1>
                    <form class="space-y-4 md:space-y-6 loginForm" method="post" action="/login">
                        @csrf
                        <div>
                            <label for="username" class="block mb-2 text-sm font-medium text-white">Username</label>
                            <input type="username" name="username" id="username"  class="bg-gray-200 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5  dark:placeholder-gray-400  dark:focus:ring-blue-500 dark:focus:border-blue-500"  >
                        </div>
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-white">Password</label>
                            <input type="password" name="password" id="password"  class="bg-gray-200 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5  dark:placeholder-gray-400  dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        </div>
                        <div class="flex items-center justify-between">

                            <a href="#" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-500">Forgot password?</a>
                        </div>
                        <button type="submit" class="w-full text-white bg-red-900 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 hover:bg-red-700 focus:ring-red-700">Sign in</button>

                    </form>
                </div>
            </div>
        </div>
      </section>
</body>

<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
    // $('.loginAlert').hide();
    $('.loginAlert').remove()
    }, 5000);
    // $('.loginForm').submit(function (e) {
    //     e.preventDefault();
    //     $.ajax({
    //     type: "post",
    //     url: "/login",
    //     data: $(this).serialize(),
    //     dataType: "json",
    //     success: function (response) {
    //            if (response.login == "1") {
    //                 $(".loginAlert").hide().html(response.msg).fadeIn('slow');
    //                 $('.loginAlert').attr('class', 'alert alert-success loginAlert text-center');
    //                 setTimeout(function () {
    //                     window.location.replace('/');
    //                 }, 2000);
    //             } else if (response.login == "0") {
    //                 $(".loginAlert").hide().html(response.msg).fadeIn('slow');
    //                 $('.loginAlert').attr('class', 'alert alert-danger loginAlert text-center');
    //                 setTimeout(function () {
    //                     $('.loginAlert').fadeOut();
    //                 }, 4000);
    //             }
    //         }
    // });
    // });
})
</script>
</html>
