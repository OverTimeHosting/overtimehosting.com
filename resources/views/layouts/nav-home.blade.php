<header>
    <nav id="mainNavbar" data-sticky="true" class="group dark:bg-transparent bg-transparent border-zinc-200 py-2.5 fixed w-full z-30 top-0 start-0 data-[sticky=true]:bg-white data-[sticky=true]:border-b dark:data-[sticky=true]:bg-zinc-800 dark:data-[sticky=true]:border-zinc-700">
        <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl px-4">
            <div class="lg:order-1 shrink-0 relative">
                <a
                    data-tooltip-target="tooltip-animation"
                    class="tooltip-trigger">
                    <img class="block w-auto h-9 dark:hidden" src="https://image.overtimehosting.cloud/u/zpmt8L.png" alt="Logo">
                    <img class="hidden w-auto h-9 dark:block" src="https://image.overtimehosting.cloud/u/zpmt8L.png" alt="Logo">
                </a>

                <div
                    id="tooltip-animation"
                    role="tooltip"
                    class="absolute w-64 z-10 invisible px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-zinc-900 rounded-lg shadow-sm opacity-0 tooltip dark:bg-zinc-700">
                    This button will take you to the main page not dashboard  :)
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>

            @include('layouts.nav-sidebar')

            <div class="flex items-center lg:order-2">
                <button id="themeToggle" data-tooltip-target="tooltip-toggle" type="button" class="text-zinc-300 group-data-[sticky=true]:text-zinc-500 dark:text-zinc-300 hover:bg-zinc-700 group-data-[sticky=true]:hover:bg-zinc-100 dark:hover:bg-zinc-700 dark:group-data-[sticky=true]:text-zinc-400 dark:group-data-[sticky=true]:hover:bg-zinc-700 focus:outline-none focus:ring-3 focus:ring-zinc-700 rounded-lg text-sm p-2.5 mr-2.5" fdprocessedid="28cth">
                    <svg id="themeToggleDarkIcon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="themeToggleLightIcon" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
                <div id="tooltip-toggle" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-zinc-900 rounded-lg shadow-sm opacity-0 tooltip" data-popper-placement="bottom" style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate(1562.5px, 57.5px);">
                    Toggle dark mode
                    <div class="tooltip-arrow" data-popper-arrow="" style="position: absolute; left: 0px; transform: translate(68.75px, 0px);"></div>
                </div>
                <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" type="button" data-drawer-target="drawer-navigation" data-drawer-show="drawer-navigation" aria-controls="drawer-navigation">
                    Show navigation
                </button>
                <button id="mobile-menu-button" data-collapse-toggle="mobile-menu-2" type="button" class="inline-flex items-center p-2 ml-1 text-sm text-zinc-300 group-data-[sticky=true]:text-zinc-500 group-data-[sticky=true]:dark:text-zinc-400 rounded-lg lg:hidden hover:bg-zinc-100 focus:outline-none dark:text-zinc-300 dark:hover:bg-zinc-700 focus:ring-zinc-600" aria-controls="mobile-menu-2" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                    <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
            <div class="hidden justify-between items-center w-full lg:flex lg:w-auto lg:order-1 bg-white dark:bg-zinc-800 lg:bg-transparent lg:dark:bg-transparent mt-2 lg:mt-0" id="mobile-menu-2">
                <ul class="flex flex-col rounded-lg font-medium lg:flex-row lg:space-x-8">
                    <li>
                        <a href="" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 border-b border-zinc-100 hover:bg-zinc-100 lg:hover:bg-transparent lg:border-0 lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700" aria-current="page">Home</a>
                    </li>
                    <li>
                        <a href="http://localhost:1313/services/services-1/" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 border-b border-zinc-100 hover:bg-zinc-100 lg:hover:bg-transparent lg:border-0 lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700">Company</a>
                    </li>
                    <li>
                        <a href="#" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 border-b border-zinc-100 hover:bg-zinc-100 lg:hover:bg-transparent lg:border-0 lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700">About</a>
                    </li>
                    <li>
                        <a href="#" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 border-b border-zinc-100 hover:bg-zinc-100 lg:hover:bg-transparent lg:border-0 lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700">Services</a>
                    </li>
                    <li>
                        <a href="#" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 border-b border-zinc-100 hover:bg-zinc-100 lg:hover:bg-transparent lg:border-0 lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700">Team</a>
                    </li>
                    <li>
                        <a href="#" class="block py-2 pr-4 pl-3 text-zinc-900 lg:text-white lg:group-data-[sticky=true]:text-zinc-900 dark:lg:group-data-[sticky=true]:text-white hover:!text-blue-500 lg:group-data-[sticky=true]:hover:!text-blue-700 dark:lg:group-data-[sticky=true]:hover:!text-blue-500 hover:bg-zinc-100 lg:hover:bg-transparent lg:p-0 dark:text-white dark:hover:bg-zinc-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-zinc-700">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>




