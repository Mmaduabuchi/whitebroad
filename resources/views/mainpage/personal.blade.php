<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | Personal</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('../logo.png')}}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{asset('../logo.png')}}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{asset('../logo.png')}}">
  <link rel="shortcut icon" href="{{asset('../logo.png')}}">
  <meta name="theme-color" content="#215F9C">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <script>
    window.fcWidgetMessengerConfig = {
      open: false,
      // config: {
      //   headerProperty:{
      //     appName: 'Rassurexchange2',
      //     appLogo: '{{asset("../asserts/mobileLogo.svg") }}',
      //   }
      // }
    }
  </script>
  <script src='//fw-cdn.com/16096204/7073720.js' chat='true'></script>
  <style>
    body {
      color: #252525;
      padding: 0;
      margin: 0;
      overflow-x: hidden !important;
      background:
        linear-gradient(180deg, #f7fbff 0%, #ffffff 42%, #f4f7fb 100%);
    }
    html {
  scroll-behavior: smooth;
}
    .personal-hero-bg {
      position: relative;
      overflow: hidden;
      background:
        linear-gradient(135deg, rgba(8, 29, 53, 0.98), rgba(13, 61, 96, 0.94) 52%, rgba(10, 37, 62, 0.98)),
        url("../asserts/homepage/globalPayments.png");
      background-size: cover;
      background-position: center;
      isolation: isolate;
    }
    .personal-hero-bg::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: -1;
      background:
        linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px),
        linear-gradient(0deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
      background-size: 72px 72px;
      mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.8), transparent 85%);
    }
    .hero-calculator-card {
      position: relative;
      border: 1px solid rgba(255, 255, 255, 0.65);
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.97), rgba(246, 251, 255, 0.93));
      box-shadow: 0 28px 70px rgba(2, 14, 27, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(18px);
    }
    .hero-calculator-card::before {
      content: "";
      position: absolute;
      inset: 14px;
      border-radius: 24px;
      pointer-events: none;
      border: 1px solid rgba(33, 95, 156, 0.08);
    }
    .hero-card-kicker {
      color: #215f9c;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }
    .hero-money-panel {
      border: 1px solid rgba(33, 95, 156, 0.12);
      background: linear-gradient(180deg, #ffffff, #f2f7fb);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.92);
    }
    .hero-rate-pill {
      border: 1px solid rgba(123, 207, 158, 0.28);
      background: rgba(232, 248, 239, 0.86);
    }
    .hero-amount-input {
      background: transparent;
      color: #10233c;
      outline: none;
    }
    .hero-amount-input:focus {
      box-shadow: none;
    }
    .hero-currency-button {
      border: 1px solid rgba(33, 95, 156, 0.18);
      background: #ffffff;
      color: #10233c;
      box-shadow: 0 8px 20px rgba(15, 36, 61, 0.08);
      transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
    }
    .hero-currency-button:hover,
    .hero-currency-button:focus {
      border-color: rgba(33, 95, 156, 0.48);
      box-shadow: 0 12px 24px rgba(15, 36, 61, 0.12);
      transform: translateY(-1px);
      outline: none;
    }
    .hero-dropdown {
      border: 1px solid rgba(33, 95, 156, 0.14);
      box-shadow: 0 24px 48px rgba(15, 36, 61, 0.2);
    }
    .hero-dropdown-search:focus {
      box-shadow: inset 0 -1px 0 rgba(33, 95, 156, 0.35);
    }
    .hero-currency-item {
      transition: background-color 160ms ease, color 160ms ease;
    }
    .hero-currency-item:hover {
      background: #eef7ff;
      color: #0f4f86;
    }

    .personal-hero-bg {
  overflow: visible;
}

.personal-hero-bg::before {
  border-radius: inherit;
}

.hero-calculator-card {
  z-index: 30;
}

.hero-dropdown {
  z-index: 9999;
}
  </style>
</head>

<body>
  <!-- navbar  -->

  @include('mainpage.navbar')

  <!-- hero section -->

  <header class="">
    <section class="personal-hero-bg md:h-[750px] md:mx-10 md:rounded-2xl text-white">      <!-- mobile menu -->
      <section class="text-white relative top-10 md:hidden border border-[#1E5186] shadow-2xl mx-2 rounded-2xl p-2">
        <section class="flex justify-between items-center w-full">
          <div>
            <img src="../asserts/mobileLogo.png" alt="" class="w-20 h-20"/>
          </div>
          <div id="openSidebarBtn">
            <img src="../asserts/menu-icon.svg" alt="" />
          </div>
        </section>
      </section>
      <!-- Mobile Dropdown Menu -->
      <section class="md:hidden px-4 py-3 text-white w-full flex justify-center items-center">
        <!-- Dropdown Content -->
        <div id="mobileMenuContent"
          class="mt-2 absolute top-[15vh] left-0 right-0 w-full flex flex-col items-center justify-center z-50 hidden">
          <ul class="bg-[#1C3C5E] w-full rounded-2xl shadow-md p-4 text-[20px] font-medium space-y-6 ">
            <a href="{{ route('personal') }}"
              class="block px-4 py-2 text-white hover:bg-[#3B82F6] border border-[#3380C4] p-4 bg-[#1E5186] rounded-xl">
              {{ __('Personal') }}
            </a>
            <a href="{{ route('business') }}" class="block px-4 py-2 text-white hover:bg-[#1E5186]">
              {{ __('Business') }}
            </a>
            <a href="{{ url('/Coming') }}" class="block px-4 py-2 text-white hover:bg-[#1E5186]">
              {{ __('Developer') }}
            </a>
            <a href="{{ route('blog') }}" class="block px-4 py-2 text-white hover:bg-[#1E5186]">
              {{ __('Blog') }}
            </a>
            <a href="{{ route('careers')}}" class="block px-4 py-2 text-white hover:bg-[#1E5186]">
              {{ __('Career') }}
            </a>
            <a href="{{route('contactUs')}}" class="block px-4 py-2 text-white hover:bg-[#1E5186]">
              {{ __('Contact Us') }}
            </a>
            

            @php
              $flags = [
                'en' => 'gb.svg',
                'es' => 'es.svg',
                'fr' => 'fr.svg',
                'lg' => 'ug.svg',
              ];

              $currentLocale = app()->getLocale();
              $currentFlag = $flags[$currentLocale] ?? 'gb.svg';
            @endphp
            <div class="relative">
              <button onclick="toggleLang_mobile()" class="flex items-center space-x-2 border border-[#1D4ED8] rounded-full px-3 py-1 text-[#252525]">
                <span>{{ strtoupper(app()->getLocale()) }} </span>
                <img class="w-6 h-6 rounded-full object-cover" src="{{asset('../asserts/homepage/' . $currentFlag) }}" alt="Flag" />
                <i class="fas fa-chevron-down text-xs"></i>
              </button>

              <ul id="langMenu_mobile" class="absolute hidden bg-white shadow-md rounded-lg p-2 mt-2 right-0">
                <li><a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 hover:bg-gray-100">English</a></li>
                <li><a href="{{ route('lang.switch', 'es') }}" class="block px-4 py-2 hover:bg-gray-100">Spanish</a></li>
                <li><a href="{{ route('lang.switch', 'fr') }}" class="block px-4 py-2 hover:bg-gray-100">French</a></li>
                <li><a href="{{ route('lang.switch', 'lg') }}" class="block px-4 py-2 hover:bg-gray-100">Luganda</a></li>
              </ul>
            </div>
          </ul>
        </div>
      </section>


      <div class="max-w-7xl mx-auto px-6 py-12 rounded-[40px]">
        <div class="text-center max-w-3xl mx-auto">
          <p class="text-[14px] text-[#7bcf9e] font-medium mb-2">
            {{ __('Welcome To Rassurexchange') }}
          </p>
          <h1 class="font-extrabold text-[40px] leading-[48px] mb-4">
            {{ __('BRIDGE THE DISTANCE IN SECONDS') }}
            {{-- <br />
            {{ __('Your Money') }} --}}
          </h1>
          <p class="text-[14px] max-w-[520px] mx-auto mb-8">
            {{ __('Whether youre supporting family, paying school fees, or helping loved ones back home, Rassurexchange makes every transfer fast, secure, and affordable.') }}
          </p>
          <div class="flex flex-col md:flex-row justify-center gap-4 flex-wrap">
            <a href="#get-app">
                <button
                    class="bg-[#215F9C] hover:bg-[#1f4a7a] transition-colors rounded-full px-6 py-2 text-[14px] font-semibold">
                    {{ __('Download The App Now') }}
                </button>
            </a>

            <a href="{{ route('register.saveStepData') }}">
              <button
                class="border border-[#2a5ea8] hover:border-[#1f4a7a] transition-colors rounded-full px-6 py-2 text-[14px] font-semibold">
                {{ __('Register Business Account') }}
              </button>
            </a>

          </div>
        </div>
        <div class="mt-12 flex flex-col md:flex-row md:justify-center md:gap-8 gap-8 items-center">
         <!-- First card - Exchange Rate Calculator -->
          <div class="hero-calculator-card relative rounded-3xl md:max-w-[340px] mx-auto md:mx-0 text-[#252525] p-6 w-full">
              <div class="flex items-center justify-between mb-5">
                  <p class="hero-card-kicker text-[11px] font-bold">{{ __('Calculate your transfer') }}</p>
                  <span class="rounded-full bg-[#e8f8ef] px-3 py-1 text-[11px] font-semibold text-[#217a4c]">{{ __('Live rate') }}</span>
              </div>

              <!-- YOU SEND -->
              <div class="hero-money-panel rounded-2xl p-4 mb-3 relative">
                  <p class="text-xs text-gray-500 mb-1">{{ __('You send') }}</p>
                  <div class="flex items-center justify-between gap-2 flex-nowrap">
                      <div class="flex items-center text-xl font-semibold gap-1 min-w-0 flex-1">
                          <span id="heroSenderSymbol" class="shrink-0">£</span>
                          <input id="heroSendAmount" type="number" value="100"
                              class="hero-amount-input min-w-0 flex-1 border-0 focus:ring-0 p-0 text-xl font-semibold">
                      </div>
                      <button onclick="heroToggleDropdown('sender')"
                          class="hero-currency-button flex items-center gap-2 px-3 py-2 rounded-full text-sm shrink-0 whitespace-nowrap">
                          <img id="heroSenderFlag" src="https://flagcdn.com/w20/gb.png" class="w-4 h-4 rounded-full shrink-0">
                          <span id="heroSenderCode">GBP</span>
                          <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                      </button>
                  </div>

                  <div id="heroSenderDropdown" class="hero-dropdown hidden absolute left-0 mt-3 w-full bg-white rounded-2xl z-50 overflow-hidden">
                      <input type="text" placeholder="{{ __('Search currency...') }}" class="w-full p-3 border-b outline-none hero-dropdown-search">
                      <div class="max-h-52 overflow-y-auto">
                          @foreach($currencies as $code => $currency)
                              <div class="hero-currency-item flex items-center gap-3 p-3 hover:bg-gray-100 cursor-pointer"
                                  data-target="sender"
                                  data-code="{{ $code }}"
                                  data-symbol="{{ $currency['symbol'] }}"
                                  data-flag="{{ $currency['countrycode'] }}">
                                  <img src="https://flagcdn.com/w20/{{ $currency['countrycode'] }}.png" class="w-5 h-5 rounded-full">
                                  <span class="text-sm">{{ ucfirst($currency['country'] ?? $code) }} ({{ $code }})</span>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>

                <!-- EXCHANGE -->
                <div class="hero-rate-pill rounded-2xl p-3 mb-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">{{ __('Exchange rate') }}</span>
                        <span id="heroExchangeText" class="font-semibold text-[#174f31]">—</span>
                    </div>
                    <div class="flex justify-between mt-1">
                        <span class="text-gray-500">{{ __('Transfer fee') }}</span>
                        <span id="heroFeeText" class="font-semibold text-[#174f31]">—</span>
                    </div>
                    <div class="flex justify-between mt-1 pt-1 border-t border-[#bfe4cd]">
                        <span class="text-gray-500">{{ __('Total to pay') }}</span>
                        <span id="heroTotalText" class="font-semibold text-[#174f31]">—</span>
                    </div>
                </div>

              <!-- YOU RECEIVE -->
              <div class="hero-money-panel rounded-2xl p-4 relative">
                    <p class="text-xs text-gray-500 mb-1">{{ __('Recipient gets') }}</p>
                  <div class="flex items-center justify-between gap-2 flex-nowrap">
                      <div class="flex items-center text-xl font-semibold gap-1 min-w-0 flex-1">
                          <span id="heroReceiverSymbol" class="shrink-0">€</span>
                          <input id="heroReceiveAmount" type="number" value="0.00"
                              class="hero-amount-input min-w-0 flex-1 border-0 focus:ring-0 p-0 text-xl font-semibold">
                      </div>
                      <button onclick="heroToggleDropdown('receiver')"
                          class="hero-currency-button flex items-center gap-2 px-3 py-2 rounded-full text-sm shrink-0 whitespace-nowrap">
                          <img id="heroReceiverFlag" src="https://flagcdn.com/w20/ng.png" class="w-4 h-4 rounded-full shrink-0">
                          <span id="heroReceiverCode">NGN</span>
                          <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                      </button>
                  </div>

                  <div id="heroReceiverDropdown" class="hero-dropdown hidden absolute left-0 mt-3 w-full bg-white rounded-2xl z-50 overflow-hidden">
                      <input type="text" placeholder="{{ __('Search currency...') }}" class="w-full p-3 border-b outline-none hero-dropdown-search">
                      <div class="max-h-52 overflow-y-auto">
                          @foreach($currencies as $code => $currency)
                              <div class="hero-currency-item flex items-center gap-3 p-3 hover:bg-gray-100 cursor-pointer"
                                  data-target="receiver"
                                  data-code="{{ $code }}"
                                  data-symbol="{{ $currency['symbol'] }}"
                                  data-flag="{{ $currency['countrycode'] }}">
                                  <img src="https://flagcdn.com/w20/{{ $currency['countrycode'] }}.png" class="w-5 h-5 rounded-full">
                                  <span class="text-sm">{{ ucfirst($currency['country'] ?? $code) }} ({{ $code }})</span>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>
          </div>
          <div class="relative rounded-3xl overflow-hidden max-w-[360px] w-full mx-auto md:mx-0 block md:inline-block">
            <img src="../asserts/image 2 (1).png" alt="" class="w-full h-auto" />
          </div>
          <!-- Third card -->
          <div class="relative rounded-3xl overflow-hidden max-w-[320px] mx-auto md:mx-0 hidden md:inline-block">
            <img src="../asserts/image 3.png" alt="" />
          </div>
        </div>

        <div class="mt-16 flex flex-col md:flex-row md:justify-between items-center gap-6 md:gap-0 mx-auto">
          <div class="flex items-center gap-10">
            
          </div>
        </div>
      </div>
    </section>
  </header>

  <main class="right-0 left-0 mx-auto space-y-10 md:space-y-20 overflow-x-hidden">
    <!-- about us  -->
    <section class="max-w-7xl mx-auto w-full px-6 py-12 md:py-20">
      <div class="flex flex-col md:flex-row items-center md:items-start gap-10 md:gap-20">
        <img alt="Two people fist bumping over a wooden table with charts and laptop in background"
          class="w-full max-w-md md:max-w-lg rounded-3xl object-cover" height="400"
          src="../asserts/Personal/about_us.png" width="600" />
        <div class="max-w-xl pt-4">
          <h1 class="text-3xl md:text-4xl font-semibold leading-tight mb-6">
            Rassurexchange – Do More with Your Money
          </h1>
          <p class="text-gray-600 text-base md:text-lg leading-relaxed mb-12">
            Experience effortless money transfers and multi-currency accounts
            tailored for your financial needs. With Rassurexchange, you can send and
            receive money at lower costs across 190+ countries in over 40
            currencies.
          </p>
        </div>
      </div>
    </section>
    <!-- about us end-->

    <!-- blog section -->
    <section class="w-full">
      <section class="md:mx-auto px-4 md:px-6 pt-4 pb-16 text-center">
        <p class="text-[#777777] text-sm mb-2">{{ __('Our Services') }}</p>
        <h1 class="md:text-4xl text-3xl font-medium mb-3 text-gray-900">
          {{ __('Sync Your Finances') }}
        </h1>
        <p class="text-[#777777] max-w-xl mx-auto text-sm md:text-base">
          {{ __('Effortlessly control your money across multiple scenarios in different currencies, ensuring smooth and secure financial transactions anytime, anywhere.') }}
        </p>
      </section>

      <section class="md:max-w-7xl md:mx-auto grid grid-cols-1 md:grid-cols-2 md:gap-6 gap-y-10 pb-16 px-4">
        <!-- Card 1 -->
        <article class="bg-[#F2F2F2] rounded-3xl flex flex-col">
          <section class="flex flex-col justify-start items-start w-full px-10 pt-10">
            <h2 class="font-semibold text-lg mb-2">{{ __('Secure Transactions') }}</h2>
            <p class="text-gray-600 text-sm mb-4">
              {{ __('Enjoy fast, safe, and reliable financial services.') }}
            </p>
            <a href="{{ env('APP_PLAYSTORE_LINK') }}" target="_blank">
                <button
                    class="inline-flex items-center justify-center border border-gray-400 rounded-full px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-200 w-max mb-4"
                    type="button">
                    {{ __('Download The App Now') }}
                    <span>
                        <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
                    </span>
                </button>
            </a>

          </section>
          <section class="flex justify-start items-start w-full">
            <img alt="Blue digital lock surrounded by futuristic circular interface representing secure transactions"
              class="rounded-2xl flex-grow px-6" src="../asserts/homepage/blog_img1.png" />
          </section>
        </article>
        <!-- Card 2 -->
        <article class="bg-[#F2F2F2] rounded-3xl flex flex-col">
          <section class="flex flex-col justify-start items-start w-full px-10 pt-10">
            <h2 class="font-semibold text-lg mb-2">{{ __('Currency Exchange') }}</h2>
            <p class="text-gray-600 text-sm mb-4">
              {{ __('Convert money effortlessly and send in your preferred currency.') }}
            </p>
            <button
                onclick="window.location.href='{{ env('APP_PLAYSTORE_LINK') }}'"
                class="inline-flex items-center justify-center border border-gray-400 rounded-full px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-200 w-max mb-4"
                type="button">
                {{ __('Download The App Now') }}
                <span>
                    <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
                </span>
            </button>

          </section>

          <section>
            <img
              alt="Businessman hand interacting with digital world map and network connections representing currency exchange"
              class="rounded-t-xl w-full flex-grow px-10" height="200px" src="../asserts/homepage/blog_img2.png"
              width="200px" />
          </section>
        </article>
        <!-- Card 3 -->
        <article class="bg-[#F2F2F2] rounded-3xl flex flex-col relative">
          <section class="flex flex-col justify-start items-start w-full px-10 pt-10">
            <h2 class="font-semibold text-lg mb-2">{{ __('Local Business Finance') }}</h2>
            <p class="text-gray-200px text-sm mb-4">
              Convert money effortlessly and send in your preferred currency.
            </p>
            <a href="{{ env('APP_PLAYSTORE_LINK') }}" target="_blank" rel="noopener noreferrer">
                <button
                    class="inline-flex items-center justify-center border border-gray-400 rounded-full px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-200 w-max mb-4"
                    type="button">
                    {{ __('Download The App Now') }}
                    <span>
                        <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
                    </span>
                </button>
            </a>

          </section>

          <section class="flex justify-start items-start w-full absolute bottom-0">
            <img
              alt="Smiling chef in restaurant kitchen with customers in background representing local business finance"
              class="rounded-t-xl w-full flex-grow px-10" height="200px" src="../asserts/homepage/blog_img3.png"
              width="200px" />
          </section>
        </article>
        <!-- Card 4 -->
        <article class="bg-[#F2F2F2] rounded-3xl flex flex-col">
          <section class="flex flex-col justify-start items-start w-full px-10 pt-10">
            <h2 class="font-semibold text-lg mb-2">{{ __('Funds Remittance') }}</h2>
            <p class="text-gray-200px text-sm mb-4">
              {{ __('Quickly transfer funds to family, friends, or business worldwide.') }}
            </p>
              <a href="{{ env('APP_PLAYSTORE_LINK') }}" target="_blank"
                class="inline-flex items-center justify-center border border-gray-400 rounded-full px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-200 w-max mb-4">
                  {{ __('Download The App Now') }}
                  <span>
                      <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
                  </span>
              </a>

          </section>
          <section>
            <img alt="Father and two children using tablet outdoors in park representing funds remittance"
              class="rounded-t-xl w-full flex-grow px-10" height="200px" src="../asserts/homepage/blog_img4.png"
              width="200px" />
          </section>
        </article>
      </section>
    </section>
    <!-- blog section end-->

    <!-- plans  -->
    <section class="w-full flex justify-center items-center">
      <section class="bg-[#13263E] text-white max-w-7xl md:rounded-3xl">
        <div class="max-w-7xl mx-auto px-6 py-16 rounded-3xl">
          <div class="text-center max-w-3xl mx-auto">
            <p class="text-sm font-normal mb-2 text-[#82D3AB]">
              {{-- Pricing Plans --}}
            </p>
            <h1 class="text-3xl md:text-5xl font-medium leading-tight mb-4">
              {{ __('Sending money is free, making it affordable for you to send money both locally and internationally') }}
            </h1>
            <p class="text-sm font-normal max-w-xl mx-auto">
              {{ __('Rassurexchange offers fee-free transfers for personal users, with transparent exchange rates. Businesses can choose from a range of pricing plans to suit different budgets and transaction needs.') }}
            </p>
          </div>

          <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8 max-w-7xl mx-auto">
           
          </div>
        </div>
      </section>
    </section>

    <!-- Our globe countries -->
    <section class="w-full flex flex-col items-center justify-center">
      <section class="mx-auto px-6 pt-12 pb-16 text-center space-y-4">
        <h1 class="text-4xl font-medium mb-3 text-gray-900">
          {{ __('Global access in 190+ countries') }}
        </h1>
        <p class="text-[#777777] max-w-xl mx-auto text-sm md:text-base">
          {{ __('Moving, traveling, or sending money abroad? You\'re covered in 190+ countries—effortless payments, wherever you call home or do business.') }}
        </p>

        <a href="{{ env('APP_PLAYSTORE_LINK') }}" target="_blank"
          class="inline-flex items-center justify-center border border-gray-400 rounded-full px-4 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-200 w-max mb-4">
            Download The App Now
            <span>
                <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
            </span>
        </a>

      </section>

        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-8">
                @foreach($currencies as $code => $data)
                    <a href="{{ route('send-money', 'send-money-to-' . $data['country']) }}"
                    data-currency="{{ $code }}"
                    data-flag="https://flagcdn.com/w20/{{ $data['countrycode'] }}.png"
                    class="country-link flex flex-col items-center gap-2 group">

                        <img src="https://flagcdn.com/w80/{{ $data['countrycode'] }}.png"
                            alt="{{ ucfirst($data['country']) }}"
                            class="w-14 h-14 rounded-full object-cover">

                        <span class="flex items-center gap-1 bg-white border border-gray-200 rounded-full px-3 py-1 text-sm text-gray-700 group-hover:bg-gray-50">
                            {{ ucfirst($data['country']) }}
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M7 17L17 7M7 7h10v10"/>
                            </svg>
                        </span>
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    <!-- Our globe countries end-->

    <!-- business part -->
    <section class="bg-white w-full">
      <div class="md:max-w-5xl md:mx-auto px-4 md:px-6 py-12">
        <h1 class="text-center text-3xl sm:text-4xl font-medium text-gray-900 md:max-w-[35vw] mx-auto leading-tight">
          {{ __('Robust business account designed for growth') }}
        </h1>
        <div class="mt-12 rounded-3xl md:border border-gray-400 p-4 md:p-10 flex flex-col gap-8 sm:gap-0 bg-white">
          <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 w-full justify-between">
            
          </section>

          <section class="flex flex-col md:flex-row gap-y-8 w-full">
            <div class="flex flex-col sm:w-1/2">
              <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gray-900 mb-6">
                <img src="../asserts/mingcute_world-line.svg" alt="" class="h-6 w-6" />
              </div>
              <h2 class="text-gray-900 font-bold text-xl mb-2">
                {{ __('Your business to the world') }}
              </h2>
              <p class="text-gray-700 text-sm mb-8 leading-relaxed max-w-[320px]">
                {{ __('Create business account to manage your money, Make local and international payments to 190+ countries.') }}
              </p>
              <a href="{{ route('register.saveStepData') }}">
                <button class="bg-gray-900 text-white rounded-full px-6 py-2 text-sm font-semibold w-max flex items-center gap-2 hover:bg-gray-800 transition"
                    type="button">
                    {{ __('Create A Business Account/Login') }}
                    <span>
                      <img src="../asserts/homepage/arrow-up.svg" alt="" width="20px" />
                  </span>
                </button>
              </a>
            </div>
            <div class="sm:w-1/2 flex justify-end">
              <img alt="Young woman sitting on bed holding a credit card in one hand and using a laptop on her lap, wearing a light blue knitted sweater"
                class="rounded-2xl h-auto w-full" height="320" width="480" src="../asserts/homepage/globalPayments.png" />
            </div>
          </section>
        </div>
      </div>
    </section>
    <!-- business part end-->

    <!-- Accordion -->
    <section class="w-full">
      <section class="bg-white text-gray-900">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
          <h1 class="text-3xl font-semibold text-gray-900 text-center mb-10">
            {{ __('Frequently Asked Questions') }}
          </h1>
          <div class="flex flex-col lg:flex-row gap-10 lg:gap-20">
            <section class="lg:flex-1 max-w-md">
              <img alt="Customer support agent" class="rounded-3xl w-full object-cover" height="320"
                src="../asserts/customerCare.png" width="400" />
              <h2 class="mt-6 text-xl font-semibold text-gray-900">
                {{ __('Need to speak with someone?') }}
              </h2>
            <a href="mailto:support@Rassurexchange.com" 
              class="mt-3 inline-flex items-center gap-2 rounded-full bg-gray-900 px-5 py-2 text-white text-sm font-medium hover:bg-gray-800 transition">
                
                {{ __('Contact Support') }}

                <span>
                    <img src="../asserts/arrow-up-black.svg" alt="" width="20px" />
                </span>
            </a>
            </section>
            <section class="lg:flex-1 max-w-3xl space-y-4">
              <!-- Accordion Item -->

              <!-- Accordion Item 1 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('How do I create a Rassurexchange account?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed">
                  <p class="list-disc mt-2">
                    {{ __('Creating a Rassurexchange account is very easy and simple. Just download Rassurexchange mobile app, fill in your details and submit. If you are fully verified, you can immediately start making local and international payments to 190+ countries. However, businesses can create account online or in the app.') }}
                  </p>
                </div>
              </article>

              <!-- Accordion Item 2 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('What security measures does Rassurexchange use to protect my account?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed hidden">
                  {{ __('Rassurexchange uses multi-factor authentication (MFA), encrypted communications, and continuous fraud monitoring to ensure your transactions and account access remain secure.') }}
                </div>
              </article>

              <!-- Accordion Item 3 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('Does Rassurexchange hold my money?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed hidden">
                  {{ __('No. Rassurexchange does not hold customer funds. All funds are immediately remitted to your desired locations.') }}
                </div>
              </article>

              <!-- Accordion Item 4 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('How long does it take to send money with Rassurexchange?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed hidden">
                  {{ __('The time it takes Rassurexchange to deliver your funds depends on the type of transfer that you make. About 98% of our transfers are completed within minutes.') }}
                </div>
              </article>

              <!-- Accordion Item 5 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('Are there any transaction fees?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed hidden">
                  {{ __('Sending money through Rassurexchange is completely free if you are an individual. However, Business pay for transactions depending on their chosen plan.') }}
                </div>
              </article>

              <!-- Accordion Item 6 -->
              <article class="accordion bg-gray-100 rounded-2xl p-6 shadow-sm">
                <header class="flex justify-between items-center cursor-pointer">
                  <h3 class="font-semibold text-gray-900 text-base leading-6">
                    {{ __('How can I contact customer support?') }}
                  </h3>
                  <button aria-label="Toggle" class="toggle-btn text-gray-900">
                    <svg class="h-6 w-6 plus-icon" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <svg class="h-6 w-6 close-icon hidden" fill="none" stroke="currentColor" stroke-width="2"
                      viewBox="0 0 24 24">
                      <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </header>
                <div class="accordion-content mt-3 text-gray-900 text-sm leading-relaxed hidden">
                  {{ __('You can contact support via:') }}
                  <ul class="list-disc pl-5 mt-2">
                    <li>{{ __('Live chat in the Rassurexchange app or website (24/7).') }}</li>
                    <li>
                      {{ __('Email: support@Rassurexchange.com (response within 24 hours).') }}
                    </li>
                    <li>
                      {{ __('Phone support (check app for your region’s number).') }}
                    </li>
                  </ul>
                </div>
              </article>
            </section>
          </div>
        </section>
      </section>
    </section>
    <!-- Accordion end-->

<!-- get app on store -->
<div id="get-app">
    @include('mainpage.getapp')
</div>

    <!-- footer -->
    @include('mainpage.footer')

  </main>

  @include('mainpage.script')

</body>
<script>
let heroSelected = { sender: null, receiver: null };
let heroCalcTimeout = null;
let heroIsUpdatingProgrammatically = false;
let heroLastEdited = 'send'; // 'send' or 'receive'

// Opens/closes a dropdown when its toggle button is clicked
function heroToggleDropdown(type) {
    const targetId = 'hero' + type.charAt(0).toUpperCase() + type.slice(1) + 'Dropdown';
    const target = document.getElementById(targetId);
    const wasHidden = target.classList.contains('hidden');

    document.querySelectorAll('.hero-dropdown').forEach(d => d.classList.add('hidden'));

    if (wasHidden) {
        target.classList.remove('hidden');
    }
}

// Close any open dropdown when clicking outside of it
document.addEventListener('click', e => {
    if (!e.target.closest('.relative')) {
        document.querySelectorAll('.hero-dropdown').forEach(d => d.classList.add('hidden'));
    }
});

// Sets the selected currency for sender/receiver.
// closeDropdown = false is used for silent/default initialization so it
// doesn't visually pop the dropdown open on page load.
function heroSelectCurrency(item, { closeDropdown = true } = {}) {
    const t = item.dataset.target;
    const label = t.charAt(0).toUpperCase() + t.slice(1);

    heroSelected[t] = {
        code: item.dataset.code,
        symbol: item.dataset.symbol,
        flag: item.dataset.flag
    };

    document.getElementById('hero' + label + 'Flag').src = `https://flagcdn.com/w20/${heroSelected[t].flag}.png`;
    document.getElementById('hero' + label + 'Symbol').textContent = heroSelected[t].symbol;
    document.getElementById('hero' + label + 'Code').textContent = heroSelected[t].code;

    if (closeDropdown) {
        document.getElementById('hero' + label + 'Dropdown').classList.add('hidden');
    }
}

// Real user clicks on a currency in the dropdown list
document.querySelectorAll('.hero-currency-item').forEach(item => {
    item.addEventListener('click', () => {
        heroSelectCurrency(item); // select + close dropdown
        heroCalculate(heroLastEdited || 'send');
    });
});

// Currency search filter inside each dropdown
document.querySelectorAll('.hero-dropdown-search').forEach(input => {
    input.addEventListener('input', e => {
        const search = e.target.value.toLowerCase();
        const list = e.target.nextElementSibling;
        list.querySelectorAll('.hero-currency-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(search) ? 'flex' : 'none';
        });
    });
});

// Runs the exchange calculation in either direction:
// 'send'    -> user typed in "You send", calculates "Recipient gets"
// 'receive' -> user typed in "Recipient gets", calculates "You send"
function heroCalculate(direction) {
    if (!heroSelected.sender || !heroSelected.receiver) return;
    if (heroIsUpdatingProgrammatically) return;

    heroLastEdited = direction;

    const fromCode = direction === 'send' ? heroSelected.sender.code : heroSelected.receiver.code;
    const toCode = direction === 'send' ? heroSelected.receiver.code : heroSelected.sender.code;
    const amountFieldId = direction === 'send' ? 'heroSendAmount' : 'heroReceiveAmount';
    const targetFieldId = direction === 'send' ? 'heroReceiveAmount' : 'heroSendAmount';

    const amount = parseFloat(document.getElementById(amountFieldId).value) || 0;

    clearTimeout(heroCalcTimeout);
    heroCalcTimeout = setTimeout(() => {
        fetch(`/exchange-rate/public?from_currency=${fromCode}&to_currency=${toCode}&amount=${amount}`)
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    document.getElementById(targetFieldId).value = 'N/A';
                    document.getElementById('heroExchangeText').textContent = '—';
                    document.getElementById('heroFeeText').textContent = '—';
                    return;
                }

                heroIsUpdatingProgrammatically = true;
                document.getElementById(targetFieldId).value = data.data.converted.toFixed(2);
                heroIsUpdatingProgrammatically = false;

                // Always display the rate as sender -> receiver, regardless of direction typed
                const rateText = direction === 'send'
                    ? `1 ${heroSelected.sender.code} = ${data.data.rate.toFixed(4)} ${heroSelected.receiver.code}`
                    : `1 ${heroSelected.receiver.code} = ${data.data.rate.toFixed(4)} ${heroSelected.sender.code}`;
                document.getElementById('heroExchangeText').textContent = rateText;

                        // Transfer fee — shown in the sending currency
                // Transfer fee — shown in the sending currency
                const fee = parseFloat(data.data.transfer_fee) || 0;
                const feeCurrency = direction === 'send' ? heroSelected.sender.code : heroSelected.receiver.code;
                document.getElementById('heroFeeText').textContent = fee > 0
                    ? `${fee.toFixed(2)} ${feeCurrency}`
                    : '0';

              // Total to pay — the amount the sender is charged, in the sending currency
              const sendCurrency = heroSelected.sender.code;
              const totalCurrency = direction === 'send' ? sendCurrency : sendCurrency; // always sender's currency
              const sentAmount = direction === 'send'
                  ? amount
                  : parseFloat(document.getElementById('heroSendAmount').value) || 0;

              const total = direction === 'send'
                  ? amount + fee
                  : sentAmount + fee;

              document.getElementById('heroTotalText').textContent = `${total.toFixed(2)} ${sendCurrency}`;


            })
            .catch(() => {
                document.getElementById(targetFieldId).value = 'N/A';
                document.getElementById('heroFeeText').textContent = '—';
            });
    }, 300);
}

document.getElementById('heroSendAmount').addEventListener('input', () => {
    if (heroIsUpdatingProgrammatically) return;
    heroCalculate('send');
});

document.getElementById('heroReceiveAmount').addEventListener('input', () => {
    if (heroIsUpdatingProgrammatically) return;
    heroCalculate('receive');
});

// --- Default initialization: GBP -> NGN ---
// Selected silently (closeDropdown: false) so dropdowns never appear open on page load.
const heroDefaultSender = document.querySelector('#heroSenderDropdown .hero-currency-item[data-code="CAD"]')
    || document.querySelector('#heroSenderDropdown .hero-currency-item');
if (heroDefaultSender) heroSelectCurrency(heroDefaultSender, { closeDropdown: false });

const heroDefaultReceiver = document.querySelector('#heroReceiverDropdown .hero-currency-item[data-code="NGN"]')
    || document.querySelectorAll('#heroReceiverDropdown .hero-currency-item')[1];
if (heroDefaultReceiver) heroSelectCurrency(heroDefaultReceiver, { closeDropdown: false });

// Run the initial calculation once both defaults are set
heroCalculate('send');
</script>


</html>
