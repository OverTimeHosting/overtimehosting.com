<x-app-layout>
    <section class="bg-zinc-50 py-8 antialiased dark:bg-zinc-900 md:py-8">
        <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
            <div class="gap-8 lg:flex">
                <!-- Sidenav -->

                @livewire('aside')

                <!-- Right content -->
                <div class="grid w-full grid-cols-2 gap-4">
                    <div class="col-span-2 grid gap-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800 sm:grid-cols-2 md:grid-cols-2 xl:grid-cols-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-zinc-100 dark:bg-zinc-700">
                                <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z" />
                                </svg>
                            </div>
                            <dl>
                                <dt class="text-zinc-500 dark:text-zinc-400">Balance</dt>
                                <dd class="text-xl font-bold text-zinc-900 dark:text-white">£0.00</dd>
                            </dl>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-zinc-100 dark:bg-zinc-700">
                                <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
                                </svg>
                            </div>
                            <dl>
                                <dt class="text-zinc-500 dark:text-zinc-400">Total Orders</dt>
                                <dd class="text-xl font-bold text-zinc-900 dark:text-white">0</dd>
                            </dl>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-zinc-100 dark:bg-zinc-700">
                                <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-width="2" d="M11.083 5.104c.35-.8 1.485-.8 1.834 0l1.752 4.022a1 1 0 0 0 .84.597l4.463.342c.9.069 1.255 1.2.556 1.771l-3.33 2.723a1 1 0 0 0-.337 1.016l1.03 4.119c.214.858-.71 1.552-1.474 1.106l-3.913-2.281a1 1 0 0 0-1.008 0L7.583 20.8c-.764.446-1.688-.248-1.474-1.106l1.03-4.119A1 1 0 0 0 6.8 14.56l-3.33-2.723c-.698-.571-.342-1.702.557-1.771l4.462-.342a1 1 0 0 0 .84-.597l1.753-4.022Z" />
                                </svg>
                            </div>
                            <dl>
                                <dt class="text-zinc-500 dark:text-zinc-400">Reviews posted</dt>
                                <dd class="text-xl font-bold text-zinc-900 dark:text-white">0</dd>
                            </dl>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded bg-zinc-100 dark:bg-zinc-700">
                                <svg class="h-6 w-6 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                </svg>
                            </div>
                            <dl>
                                <dt class="text-zinc-500 dark:text-zinc-400">Points Earned</dt>
                                <dd class="text-xl font-bold text-zinc-900 dark:text-white">0</dd>
                            </dl>
                        </div>
                    </div>

                    <div class="col-span-2 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                        <h3 class="flex items-center border-b border-zinc-200 pb-4 text-xl font-semibold leading-none text-zinc-900 dark:border-zinc-700 dark:text-white md:pb-6">Account data</h3>
                        <div class="my-4 grid gap-4 md:my-6 md:grid-cols-2 md:gap-12">
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <img class="h-16 w-16 rounded-lg" src="{{ $user->profile_picture ? asset($user->profile_picture) : 'https://via.placeholder.com/150' }}" alt="Joseph Avatar" />
                                    <div>
                                        <span class="me-2 rounded bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300">{{ $user->rank ?? 'Basic' }}</span>
                                        <h3 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">{{ $user->name }}</h3>
                                    </div>
                                </div>
                                <dl>
                                    <dt class="font-semibold text-zinc-900 dark:text-white">Email Address</dt>
                                    <dd class="text-zinc-500 dark:text-zinc-400">{{ $user->email }}</dd>
                                </dl>
                                <dl>
                                    <dt class="font-semibold text-zinc-900 dark:text-white">Address</dt>
                                    <dd class="text-zinc-500 dark:text-zinc-400">{{ $user->address }}</dd>
                                </dl>
                                <dl>
                                    <dt class="font-semibold text-zinc-900 dark:text-white">Phone Number</dt>
                                    <dd class="text-zinc-500 dark:text-zinc-400">{{ $user->phone_number ?? 'Not provided' }}</dd>
                                </dl>
                                <dl>
                                    <dt class="font-semibold text-zinc-900 dark:text-white">Country</dt>
                                    <dd class="text-zinc-500 dark:text-zinc-400">{{ $user->country }}</dd>
                                </dl>
                            </div>
                            @include('partials.ad1')
                        </div>
                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700 md:pt-6">
                            <button type="button" data-modal-target="accountInformationModal" data-modal-toggle="accountInformationModal" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 sm:w-auto">
                                <svg class="-ms-0.5 me-1.5 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                                Edit your data
                            </button>
                        </div>
                    </div>

                    @include('partials.account-info-modal')

                    <div class="col-span-2 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800 md:col-span-1 lg:col-span-2 xl:col-span-1">
                        <div class="mb-4 border-b border-zinc-200 pb-4 dark:border-zinc-700 md:mb-6 md:pb-6">
                            <h3 class="text-xl font-semibold leading-none text-zinc-900 dark:text-white">My addresses</h3>
                        </div>
                        <dl>
                            <dt class="mt-2 font-semibold text-zinc-900 dark:text-white">Flowbite LLC</dt>
                            <dd class="text-zinc-500 dark:text-zinc-400">Fiscal code: 18673557, 92 Miles Drive, Newark, NJ 07103, California, USA</dd>
                        </dl>

                        <div class="mt-4 border-t border-zinc-200 pt-4 dark:border-zinc-700 md:mt-6 md:pt-6">
                            <button type="button" data-modal-target="myAddressModal" data-modal-toggle="myAddressModal" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 sm:w-auto">
                                <svg class="-ms-0.5 me-1.5 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>
                                Edit
                            </button>
                        </div>


                    </div>

                    @include('partials.account-address')

                    <div class="col-span-2 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800 md:col-span-1 lg:col-span-2 xl:col-span-1">
                        <div class="mb-4 border-b border-zinc-200 pb-4 dark:border-zinc-700 md:mb-6 md:pb-6">
                            <h3 class="text-xl font-semibold leading-none text-zinc-900 dark:text-white">My cards</h3>
                        </div>
                        <span class="me-2 rounded bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-300">Favorite card</span>
                        <div class="mt-2 flex items-center space-x-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-zinc-100 dark:bg-zinc-700">
                                <img class="h-6 w-auto dark:hidden" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/visa.svg" alt="" />
                                <img class="hidden h-6 w-auto dark:flex" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/visa-dark.svg" alt="" />
                            </div>
                            <div>
                                <div class="text-sm">
                                    <p class="font-medium text-zinc-900 dark:text-white">Visa ending in 7658</p>
                                    <p class="text-xs font-normal text-zinc-500 dark:text-zinc-400">Expiry 10/2024</p>
                                </div>

                                <div class="mt-2 flex items-center gap-2">
                                    <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Delete</button>

                                    <div class="h-3 w-px shrink-0 bg-zinc-200 dark:bg-zinc-500"></div>

                                    <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-zinc-200 pt-4 dark:border-zinc-700 md:mt-6 md:pt-6">
                            <button type="button" data-modal-target="paymentInformationModal" data-modal-toggle="paymentInformationModal" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 sm:w-auto">Manage cards</button>
                        </div>
                    </div>
                    <div class="col-span-2 rounded-lg border border-zinc-200 bg-white p-6 text-center shadow-sm dark:border-zinc-700 dark:bg-zinc-800 md:col-span-1 lg:col-span-2 xl:col-span-2">
                        <img class="mx-auto h-28 dark:hidden" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/girl-shopping-list.svg" alt="shopping illustration" />
                        <img class="mx-auto hidden h-28 dark:block" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/girl-shopping-list-dark.svg" alt="shopping illustration" />
                        <h3 class="mb-2 mt-4 text-xl font-semibold leading-none text-zinc-900 dark:text-white">Help Us Improve!</h3>
                        <p class="mb-4 text-zinc-500 dark:text-zinc-400">Periodically, we will ask for your opinion on studies that help us improve your customer experience</p>
                        <button type="button" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 sm:w-auto">Participate Now</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Account Info Modal -->
        <div id="accountInformationModal" tabindex="-1" aria-hidden="true" class="max-h-auto fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-y-auto overflow-x-hidden antialiased md:inset-0">
            <div class="max-h-auto relative max-h-full w-full max-w-lg p-4">
                <!-- Modal content -->
                <div class="relative rounded-lg bg-white shadow dark:bg-zinc-800">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between rounded-t border-b border-zinc-200 p-4 dark:border-zinc-700 md:p-5">
                        <h3 class="text-lg font-semibold text-zinc-900 dark:text-white">Account Information</h3>
                        <button type="button" class="ms-auto inline-flex h-8 w-8 items-center justify-center rounded-lg bg-transparent text-sm text-zinc-400 hover:bg-zinc-200 hover:text-zinc-900 dark:hover:bg-zinc-600 dark:hover:text-white" data-modal-toggle="accountInformationModal">
                            <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-5">
                        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <div class="mb-2 flex items-center gap-1">
                                    <label for="saved-address-modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> Saved Address </label>
                                    <svg data-tooltip-target="saved-address-modal-desc-2" data-tooltip-trigger="hover" class="h-4 w-4 text-zinc-400 hover:text-zinc-900 dark:text-zinc-500 dark:hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm9.408-5.5a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2h-.01ZM10 10a1 1 0 1 0 0 2h1v3h-1a1 1 0 1 0 0 2h4a1 1 0 1 0 0-2h-1v-4a1 1 0 0 0-1-1h-2Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <select id="saved-address-modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>Choose one of your saved address</option>
                                    <option value="address-1">San Francisco, California, United States, 3454, Scott Street</option>
                                    <option value="address-2">New York, United States, Broadway 10012</option>
                                </select>
                                <div id="saved-address-modal-desc-2" role="tooltip" class="tooltip invisible absolute z-10 inline-block rounded-lg bg-zinc-900 px-3 py-2 text-sm font-medium text-white opacity-0 shadow-sm transition-opacity duration-300 dark:bg-zinc-700">
                                    Choose one of your saved addresses
                                    <div class="tooltip-arrow" data-popper-arrow></div>
                                </div>
                            </div>

                            <div>
                                <label for="full_name_info_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Your Full Name* </label>
                                <input type="text" id="full_name_info_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Enter your first name" required />
                            </div>

                            <div>
                                <label for="email_info_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Your Email* </label>
                                <input type="text" id="email_info_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Enter your email here" required />
                            </div>

                            <div class="sm:col-span-2">
                                <label for="phone-input_billing_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Phone Number* </label>
                                <div class="flex items-center">
                                    <button id="dropdown_phone_input__button_billing_modal" data-dropdown-toggle="dropdown_phone_input_billing_modal" class="z-10 inline-flex shrink-0 items-center rounded-s-lg border border-zinc-300 bg-zinc-100 px-4 py-2.5 text-center text-sm font-medium text-zinc-900 hover:bg-zinc-200 focus:outline-none focus:ring-4 focus:ring-zinc-100 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:hover:bg-zinc-600 dark:focus:ring-zinc-700" type="button">
                                        <svg fill="none" aria-hidden="true" class="me-2 h-4 w-4" viewBox="0 0 20 15">
                                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                                                <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                                            </mask>
                                            <g mask="url(#a)">
                                                <path fill="#D02F44" fill-rule="evenodd" d="M19.6.5H0v.933h19.6V.5zm0 1.867H0V3.3h19.6v-.933zM0 4.233h19.6v.934H0v-.934zM19.6 6.1H0v.933h19.6V6.1zM0 7.967h19.6V8.9H0v-.933zm19.6 1.866H0v.934h19.6v-.934zM0 11.7h19.6v.933H0V11.7zm19.6 1.867H0v.933h19.6v-.933z" clip-rule="evenodd" />
                                                <path fill="#46467F" d="M0 .5h8.4v6.533H0z" />
                                                <g filter="url(#filter0_d_343_121520)">
                                                    <path
                                                        fill="url(#paint0_linear_343_121520)"
                                                        fill-rule="evenodd"
                                                        d="M1.867 1.9a.467.467 0 11-.934 0 .467.467 0 01.934 0zm1.866 0a.467.467 0 11-.933 0 .467.467 0 01.933 0zm1.4.467a.467.467 0 100-.934.467.467 0 000 .934zM7.467 1.9a.467.467 0 11-.934 0 .467.467 0 01.934 0zM2.333 3.3a.467.467 0 100-.933.467.467 0 000 .933zm2.334-.467a.467.467 0 11-.934 0 .467.467 0 01.934 0zm1.4.467a.467.467 0 100-.933.467.467 0 000 .933zm1.4.467a.467.467 0 11-.934 0 .467.467 0 01.934 0zm-2.334.466a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.466a.467.467 0 11-.933 0 .467.467 0 01.933 0zM1.4 4.233a.467.467 0 100-.933.467.467 0 000 .933zm1.4.467a.467.467 0 11-.933 0 .467.467 0 01.933 0zm1.4.467a.467.467 0 100-.934.467.467 0 000 .934zM6.533 4.7a.467.467 0 11-.933 0 .467.467 0 01.933 0zM7 6.1a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.467a.467.467 0 11-.933 0 .467.467 0 01.933 0zM3.267 6.1a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.467a.467.467 0 11-.934 0 .467.467 0 01.934 0z"
                                                        clip-rule="evenodd"
                                                    />
                                                </g>
                                            </g>
                                            <defs>
                                                <linearGradient id="paint0_linear_343_121520" x1=".933" x2=".933" y1="1.433" y2="6.1" gradientUnits="userSpaceOnUse">
                                                    <stop stop-color="#fff" />
                                                    <stop offset="1" stop-color="#F0F0F0" />
                                                </linearGradient>
                                                <filter id="filter0_d_343_121520" width="6.533" height="5.667" x=".933" y="1.433" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                                    <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                                    <feOffset dy="1" />
                                                    <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                                    <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_343_121520" />
                                                    <feBlend in="SourceGraphic" in2="effect1_dropShadow_343_121520" result="shape" />
                                                </filter>
                                            </defs>
                                        </svg>
                                        +1
                                        <svg class="-me-0.5 ms-2 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div id="dropdown_phone_input_billing_modal" class="z-10 hidden w-56 divide-y divide-zinc-100 rounded-lg bg-white shadow dark:bg-zinc-700">
                                        <ul class="p-2 text-sm font-medium text-zinc-700 dark:text-zinc-200" aria-labelledby="dropdown_phone_input__button_billing_modal">
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg fill="none" aria-hidden="true" class="me-2 h-4 w-4" viewBox="0 0 20 15">
                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#D02F44" fill-rule="evenodd" d="M19.6.5H0v.933h19.6V.5zm0 1.867H0V3.3h19.6v-.933zM0 4.233h19.6v.934H0v-.934zM19.6 6.1H0v.933h19.6V6.1zM0 7.967h19.6V8.9H0v-.933zm19.6 1.866H0v.934h19.6v-.934zM0 11.7h19.6v.933H0V11.7zm19.6 1.867H0v.933h19.6v-.933z" clip-rule="evenodd" />
                              <path fill="#46467F" d="M0 .5h8.4v6.533H0z" />
                              <g filter="url(#filter0_d_343_121520)">
                                <path
                                    fill="url(#paint0_linear_343_121520)"
                                    fill-rule="evenodd"
                                    d="M1.867 1.9a.467.467 0 11-.934 0 .467.467 0 01.934 0zm1.866 0a.467.467 0 11-.933 0 .467.467 0 01.933 0zm1.4.467a.467.467 0 100-.934.467.467 0 000 .934zM7.467 1.9a.467.467 0 11-.934 0 .467.467 0 01.934 0zM2.333 3.3a.467.467 0 100-.933.467.467 0 000 .933zm2.334-.467a.467.467 0 11-.934 0 .467.467 0 01.934 0zm1.4.467a.467.467 0 100-.933.467.467 0 000 .933zm1.4.467a.467.467 0 11-.934 0 .467.467 0 01.934 0zm-2.334.466a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.466a.467.467 0 11-.933 0 .467.467 0 01.933 0zM1.4 4.233a.467.467 0 100-.933.467.467 0 000 .933zm1.4.467a.467.467 0 11-.933 0 .467.467 0 01.933 0zm1.4.467a.467.467 0 100-.934.467.467 0 000 .934zM6.533 4.7a.467.467 0 11-.933 0 .467.467 0 01.933 0zM7 6.1a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.467a.467.467 0 11-.933 0 .467.467 0 01.933 0zM3.267 6.1a.467.467 0 100-.933.467.467 0 000 .933zm-1.4-.467a.467.467 0 11-.934 0 .467.467 0 01.934 0z"
                                    clip-rule="evenodd"
                                />
                              </g>
                            </g>
                            <defs>
                              <linearGradient id="paint0_linear_343_121520" x1=".933" x2=".933" y1="1.433" y2="6.1" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#fff" />
                                <stop offset="1" stop-color="#F0F0F0" />
                              </linearGradient>
                              <filter id="filter0_d_343_121520" width="6.533" height="5.667" x=".933" y="1.433" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                <feOffset dy="1" />
                                <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_343_121520" />
                                <feBlend in="SourceGraphic" in2="effect1_dropShadow_343_121520" result="shape" />
                              </filter>
                            </defs>
                          </svg>
                          United States (+1)
                        </span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg class="me-2 h-4 w-4" fill="none" viewBox="0 0 20 15">
                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#0A17A7" d="M0 .5h19.6v14H0z" />
                              <path fill="#fff" fill-rule="evenodd" d="M-.898-.842L7.467 4.8V-.433h4.667V4.8l8.364-5.642L21.542.706l-6.614 4.46H19.6v4.667h-4.672l6.614 4.46-1.044 1.549-8.365-5.642v5.233H7.467V10.2l-8.365 5.642-1.043-1.548 6.613-4.46H0V5.166h4.672L-1.941.706-.898-.842z" clip-rule="evenodd" />
                              <path stroke="#DB1F35" stroke-linecap="round" stroke-width=".667" d="M13.067 4.933L21.933-.9M14.009 10.088l7.947 5.357M5.604 4.917L-2.686-.67M6.503 10.024l-9.189 6.093" />
                              <path fill="#E6273E" fill-rule="evenodd" d="M0 8.9h8.4v5.6h2.8V8.9h8.4V6.1h-8.4V.5H8.4v5.6H0v2.8z" clip-rule="evenodd" />
                            </g>
                          </svg>
                          United Kingdom (+44)
                        </span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg class="me-2 h-4 w-4" fill="none" viewBox="0 0 20 15" xmlns="http://www.w3.org/2000/svg">
                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#0A17A7" d="M0 .5h19.6v14H0z" />
                              <path fill="#fff" stroke="#fff" stroke-width=".667" d="M0 .167h-.901l.684.586 3.15 2.7v.609L-.194 6.295l-.14.1v1.24l.51-.319L3.83 5.033h.73L7.7 7.276a.488.488 0 00.601-.767L5.467 4.08v-.608l2.987-2.134a.667.667 0 00.28-.543V-.1l-.51.318L4.57 2.5h-.73L.66.229.572.167H0z" />
                              <path fill="url(#paint0_linear_374_135177)" fill-rule="evenodd" d="M0 2.833V4.7h3.267v2.133c0 .369.298.667.666.667h.534a.667.667 0 00.666-.667V4.7H8.2a.667.667 0 00.667-.667V3.5a.667.667 0 00-.667-.667H5.133V.5H3.267v2.333H0z" clip-rule="evenodd" />
                              <path fill="url(#paint1_linear_374_135177)" fill-rule="evenodd" d="M0 3.3h3.733V.5h.934v2.8H8.4v.933H4.667v2.8h-.934v-2.8H0V3.3z" clip-rule="evenodd" />
                              <path
                                  fill="#fff"
                                  fill-rule="evenodd"
                                  d="M4.2 11.933l-.823.433.157-.916-.666-.65.92-.133.412-.834.411.834.92.134-.665.649.157.916-.823-.433zm9.8.7l-.66.194.194-.66-.194-.66.66.193.66-.193-.193.66.193.66-.66-.194zm0-8.866l-.66.193.194-.66-.194-.66.66.193.66-.193-.193.66.193.66-.66-.193zm2.8 2.8l-.66.193.193-.66-.193-.66.66.193.66-.193-.193.66.193.66-.66-.193zm-5.6.933l-.66.193.193-.66-.193-.66.66.194.66-.194-.193.66.193.66-.66-.193zm4.2 1.167l-.33.096.096-.33-.096-.33.33.097.33-.097-.097.33.097.33-.33-.096z"
                                  clip-rule="evenodd"
                              />
                            </g>
                            <defs>
                              <linearGradient id="paint0_linear_374_135177" x1="0" x2="0" y1=".5" y2="7.5" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#fff" />
                                <stop offset="1" stop-color="#F0F0F0" />
                              </linearGradient>
                              <linearGradient id="paint1_linear_374_135177" x1="0" x2="0" y1=".5" y2="7.033" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FF2E3B" />
                                <stop offset="1" stop-color="#FC0D1B" />
                              </linearGradient>
                            </defs>
                          </svg>
                          Australia (+61)
                        </span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg class="me-2 h-4 w-4" fill="none" viewBox="0 0 20 15">
                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#262626" fill-rule="evenodd" d="M0 5.167h19.6V.5H0v4.667z" clip-rule="evenodd" />
                              <g filter="url(#filter0_d_374_135180)">
                                <path fill="#F01515" fill-rule="evenodd" d="M0 9.833h19.6V5.167H0v4.666z" clip-rule="evenodd" />
                              </g>
                              <g filter="url(#filter1_d_374_135180)">
                                <path fill="#FFD521" fill-rule="evenodd" d="M0 14.5h19.6V9.833H0V14.5z" clip-rule="evenodd" />
                              </g>
                            </g>
                            <defs>
                              <filter id="filter0_d_374_135180" width="19.6" height="4.667" x="0" y="5.167" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                <feOffset />
                                <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_374_135180" />
                                <feBlend in="SourceGraphic" in2="effect1_dropShadow_374_135180" result="shape" />
                              </filter>
                              <filter id="filter1_d_374_135180" width="19.6" height="4.667" x="0" y="9.833" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                <feOffset />
                                <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_374_135180" />
                                <feBlend in="SourceGraphic" in2="effect1_dropShadow_374_135180" result="shape" />
                              </filter>
                            </defs>
                          </svg>
                          Germany (+49)
                        </span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg class="me-2 h-4 w-4" fill="none" viewBox="0 0 20 15">
                            <rect width="19.1" height="13.5" x=".25" y=".75" fill="#fff" stroke="#F5F5F5" stroke-width=".5" rx="1.75" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.1" height="13.5" x=".25" y=".75" fill="#fff" stroke="#fff" stroke-width=".5" rx="1.75" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#F44653" d="M13.067.5H19.6v14h-6.533z" />
                              <path fill="#1035BB" fill-rule="evenodd" d="M0 14.5h6.533V.5H0v14z" clip-rule="evenodd" />
                            </g>
                          </svg>
                          France (+33)
                        </span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="inline-flex w-full rounded-md px-3 py-2 text-sm text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-600 dark:hover:text-white" role="menuitem">
                        <span class="inline-flex items-center">
                          <svg class="me-2 h-4 w-4" fill="none" viewBox="0 0 20 15">
                            <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            <mask id="a" style="mask-type:luminance" width="20" height="15" x="0" y="0" maskUnits="userSpaceOnUse">
                              <rect width="19.6" height="14" y=".5" fill="#fff" rx="2" />
                            </mask>
                            <g mask="url(#a)">
                              <path fill="#262626" fill-rule="evenodd" d="M0 5.167h19.6V.5H0v4.667z" clip-rule="evenodd" />
                              <g filter="url(#filter0_d_374_135180)">
                                <path fill="#F01515" fill-rule="evenodd" d="M0 9.833h19.6V5.167H0v4.666z" clip-rule="evenodd" />
                              </g>
                              <g filter="url(#filter1_d_374_135180)">
                                <path fill="#FFD521" fill-rule="evenodd" d="M0 14.5h19.6V9.833H0V14.5z" clip-rule="evenodd" />
                              </g>
                            </g>
                            <defs>
                              <filter id="filter0_d_374_135180" width="19.6" height="4.667" x="0" y="5.167" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                <feOffset />
                                <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_374_135180" />
                                <feBlend in="SourceGraphic" in2="effect1_dropShadow_374_135180" result="shape" />
                              </filter>
                              <filter id="filter1_d_374_135180" width="19.6" height="4.667" x="0" y="9.833" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" result="hardAlpha" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                <feOffset />
                                <feColorMatrix values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.06 0" />
                                <feBlend in2="BackgroundImageFix" result="effect1_dropShadow_374_135180" />
                                <feBlend in="SourceGraphic" in2="effect1_dropShadow_374_135180" result="shape" />
                              </filter>
                            </defs>
                          </svg>
                          Germany (+49)
                        </span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="relative w-full">
                                        <input type="text" id="phone-input" class="z-20 block w-full rounded-e-lg border border-s-0 border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:border-s-zinc-700  dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_country_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> Country* </label>
                                </div>
                                <select id="select_country_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>United States</option>
                                    <option value="AS">Australia</option>
                                    <option value="FR">France</option>
                                    <option value="ES">Spain</option>
                                    <option value="UK">United Kingdom</option>
                                </select>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_city_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> City* </label>
                                </div>
                                <select id="select_city_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>San Francisco</option>
                                    <option value="NY">New York</option>
                                    <option value="LA">Los Angeles</option>
                                    <option value="CH">Chicago</option>
                                    <option value="HU">Houston</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address_billing_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Delivery Address* </label>
                                <textarea id="address_billing_modal" rows="4" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Enter here your address"></textarea>
                            </div>
                        </div>
                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700 md:pt-5">
                            <button type="submit" class="me-2 inline-flex items-center rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Save information</button>
                            <button type="button" data-modal-toggle="accountInformationModal" class="me-2 rounded-lg border border-zinc-200 bg-white px-5 py-2.5 text-sm font-medium text-zinc-900 hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:outline-none focus:ring-4 focus:ring-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white dark:focus:ring-zinc-700">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Address Info Modal -->
        <div id="myAddressModal" tabindex="-1" aria-hidden="true" class="max-h-auto fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-y-auto overflow-x-hidden antialiased md:inset-0">
            <div class="max-h-auto relative max-h-full w-full max-w-lg p-4">
                <!-- Modal content -->
                <div class="relative rounded-lg bg-white shadow dark:bg-zinc-800">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between rounded-t border-b border-zinc-200 p-4 dark:border-zinc-700 md:p-5">
                        <h3 class="text-lg font-semibold text-zinc-900 dark:text-white">My addresses</h3>
                        <button type="button" class="ms-auto inline-flex h-8 w-8 items-center justify-center rounded-lg bg-transparent text-sm text-zinc-400 hover:bg-zinc-200 hover:text-zinc-900 dark:hover:bg-zinc-600 dark:hover:text-white" data-modal-toggle="myAddressModal">
                            <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-5">
                        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_country_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> Country* </label>
                                </div>
                                <select id="select_country_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>United States</option>
                                    <option value="AS">Australia</option>
                                    <option value="FR">France</option>
                                    <option value="ES">Spain</option>
                                    <option value="UK">United Kingdom</option>
                                </select>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_city_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> City* </label>
                                </div>
                                <select id="select_city_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>San Francisco</option>
                                    <option value="NY">New York</option>
                                    <option value="LA">Los Angeles</option>
                                    <option value="CH">Chicago</option>
                                    <option value="HU">Houston</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address_billing_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Full Address* </label>
                                <textarea id="address_billing_modal" rows="4" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Enter here your full address"></textarea>
                            </div>
                        </div>
                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700 md:pt-5">
                            <button type="submit" class="me-2 inline-flex items-center rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Save information</button>
                            <button type="button" data-modal-toggle="myAddressModal" class="me-2 rounded-lg border border-zinc-200 bg-white px-5 py-2.5 text-sm font-medium text-zinc-900 hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:outline-none focus:ring-4 focus:ring-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white dark:focus:ring-zinc-700">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Company Info Modal -->
        <div id="myCompanyModal" tabindex="-1" aria-hidden="true" class="max-h-auto fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-y-auto overflow-x-hidden antialiased md:inset-0">
            <div class="max-h-auto relative max-h-full w-full max-w-lg p-4">
                <!-- Modal content -->
                <div class="relative rounded-lg bg-white shadow dark:bg-zinc-800">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between rounded-t border-b border-zinc-200 p-4 dark:border-zinc-700 md:p-5">
                        <h3 class="text-lg font-semibold text-zinc-900 dark:text-white">My companies</h3>
                        <button type="button" class="ms-auto inline-flex h-8 w-8 items-center justify-center rounded-lg bg-transparent text-sm text-zinc-400 hover:bg-zinc-200 hover:text-zinc-900 dark:hover:bg-zinc-600 dark:hover:text-white" data-modal-toggle="myCompanyModal">
                            <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-5">
                        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="grid grid-cols-2 gap-4 sm:col-span-2" id="company-info-container-modal">
                                <div>
                                    <label for="company_name" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Company name </label>
                                    <input type="text" id="company_name" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Flowbite LLC" />
                                </div>

                                <div>
                                    <label for="vat_number" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> VAT number </label>
                                    <input type="text" id="vat_number" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="DE42313253" />
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_country_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> Country* </label>
                                </div>
                                <select id="select_country_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>United States</option>
                                    <option value="AS">Australia</option>
                                    <option value="FR">France</option>
                                    <option value="ES">Spain</option>
                                    <option value="UK">United Kingdom</option>
                                </select>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center gap-2">
                                    <label for="select_city_input_billing_modal" class="block text-sm font-medium text-zinc-900 dark:text-white"> City* </label>
                                </div>
                                <select id="select_city_input_billing_modal" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                                    <option selected>San Francisco</option>
                                    <option value="NY">New York</option>
                                    <option value="LA">Los Angeles</option>
                                    <option value="CH">Chicago</option>
                                    <option value="HU">Houston</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address_billing_modal" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white"> Full Address* </label>
                                <textarea id="address_billing_modal" rows="4" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder:text-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Enter here your full address"></textarea>
                            </div>
                        </div>
                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700 md:pt-5">
                            <button type="submit" class="me-2 inline-flex items-center rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Save information</button>
                            <button type="button" data-modal-toggle="myCompanyModal" class="me-2 rounded-lg border border-zinc-200 bg-white px-5 py-2.5 text-sm font-medium text-zinc-900 hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:outline-none focus:ring-4 focus:ring-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white dark:focus:ring-zinc-700">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- My Cards Modal -->
        <div id="paymentInformationModal" tabindex="-1" aria-hidden="true" class="fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-y-auto overflow-x-hidden antialiased antialiased md:inset-0">
            <div class="relative max-h-full w-full max-w-lg p-4">
                <!-- Modal content -->
                <div class="relative rounded-lg bg-white shadow dark:bg-zinc-800">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between rounded-t border-b border-zinc-200 p-4 dark:border-zinc-700 md:p-5">
                        <h3 class="text-lg font-semibold text-zinc-900 dark:text-white">Payment Methods</h3>
                        <button type="button" class="ms-auto inline-flex h-8 w-8 items-center justify-center rounded-lg bg-transparent text-sm text-zinc-400 hover:bg-zinc-200 hover:text-zinc-900 dark:hover:bg-zinc-600 dark:hover:text-white" data-modal-toggle="paymentInformationModal">
                            <svg class="h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-5">
                        <div class="mb-5">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between rounded-lg border border-zinc-200 bg-zinc-50 p-4 ps-4 dark:border-zinc-600 dark:bg-zinc-700">
                                    <div>
                                        <div class="flex items-start">
                                            <div class="flex h-5 items-center">
                                                <input id="visa" aria-describedby="visa-text" type="radio" name="payment-method" value="" class="h-4 w-4 border-zinc-300 bg-white text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-500 dark:bg-zinc-600 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" checked />
                                            </div>

                                            <div class="ms-4 text-sm">
                                                <label for="visa" class="font-medium text-zinc-900 dark:text-white"> Visa ending in 7658 </label>
                                                <p id="visa-text" class="text-xs font-normal text-zinc-500 dark:text-zinc-400">Expiry 10/2024</p>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center gap-2">
                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Delete</button>

                                            <div class="h-3 w-px shrink-0 bg-zinc-200 dark:bg-zinc-500"></div>

                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        <img class="h-8 w-auto dark:hidden" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/visa.svg" alt="" />
                                        <img class="hidden h-8 w-auto dark:flex" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/visa-dark.svg" alt="" />
                                    </div>
                                </div>
                                <div class="flex items-center justify-between rounded-lg border border-zinc-200 bg-zinc-50 p-4 ps-4 dark:border-zinc-600 dark:bg-zinc-700">
                                    <div>
                                        <div class="flex items-start">
                                            <div class="flex h-5 items-center">
                                                <input id="mastercard" aria-describedby="mastercard-text" type="radio" name="payment-method" value="" class="h-4 w-4 border-zinc-300 bg-white text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-500 dark:bg-zinc-600 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" />
                                            </div>

                                            <div class="ms-4 text-sm">
                                                <label for="mastercard" class="font-medium text-zinc-900 dark:text-white"> Mastercard ending in 8429 </label>
                                                <p id="mastercard-text" class="text-xs font-normal text-zinc-500 dark:text-zinc-400">Expiry 04/2026</p>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center gap-2">
                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Delete</button>

                                            <div class="h-3 w-px shrink-0 bg-zinc-200 dark:bg-zinc-500"></div>

                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        <img class="h-8 w-auto dark:hidden" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/mastercard.svg" alt="" />
                                        <img class="hidden h-8 w-auto dark:flex" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/mastercard-dark.svg" alt="" />
                                    </div>
                                </div>
                                <div class="flex items-center justify-between rounded-lg border border-zinc-200 bg-zinc-50 p-4 ps-4 dark:border-zinc-600 dark:bg-zinc-700">
                                    <div>
                                        <div class="flex items-start">
                                            <div class="flex h-5 items-center">
                                                <input id="paypal" aria-describedby="paypal-text" type="radio" name="payment-method" value="" class="h-4 w-4 border-zinc-300 bg-white text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-500 dark:bg-zinc-600 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" />
                                            </div>

                                            <div class="ms-4 text-sm">
                                                <label for="paypal" class="font-medium text-zinc-900 dark:text-white"> Paypal account </label>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center gap-2">
                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Delete</button>

                                            <div class="h-3 w-px shrink-0 bg-zinc-200 dark:bg-zinc-500"></div>

                                            <button type="button" class="text-sm font-medium text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">Edit</button>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        <img class="h-8 w-auto dark:hidden" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/paypal.svg" alt="" />
                                        <img class="hidden h-8 w-auto dark:flex" src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/brand-logos/paypal-dark.svg" alt="" />
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 sm:col-span-2">
                                    <div class="flex items-center">
                                        <input id="payment_method_new_modal" data-collapse-toggle="new-payment-method-container" aria-expanded="false" type="checkbox" value="" name="payment-method-modal" class="h-4 w-4 rounded border-zinc-300 bg-zinc-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" />
                                        <label for="payment_method_new_modal" class="ms-2 text-sm font-medium text-zinc-900 dark:text-zinc-300"> Add new payment method </label>
                                    </div>
                                </div>

                                <div id="new-payment-method-container" class="hidden">
                                    <div class="mb-5 flex items-center gap-4 sm:col-span-2">
                                        <div class="flex items-center">
                                            <input checked id="credit-card-payment-modal" type="radio" value="" name="payment-method-modal-type" class="h-4 w-4 border-zinc-300 bg-zinc-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" />
                                            <label for="credit-card-payment-modal" class="ms-2 text-sm font-medium text-zinc-900 dark:text-zinc-300"> Credit Card </label>
                                        </div>

                                        <div class="flex items-center">
                                            <input id="paypal-payment-modal" type="radio" value="" name="payment-method-modal-type" class="h-4 w-4 border-zinc-300 bg-zinc-100 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:ring-offset-zinc-800 dark:focus:ring-blue-600" />
                                            <label for="paypal-payment-modal" class="ms-2 text-sm font-medium text-zinc-900 dark:text-zinc-300"> PayPal </label>
                                        </div>
                                    </div>
                                    <label for="card-number-input" class="sr-only">Card number:</label>
                                    <div class="grid gap-4 md:grid-cols-4">
                                        <div class="relative col-span-2">
                                            <label for="card-name" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white">Full name*</label>
                                            <input type="text" id="card-name" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 pe-10 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500  dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="Name on card" required />
                                        </div>
                                        <div class="relative col-span-2">
                                            <label for="card-number-input" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white">Card number*</label>
                                            <input type="text" id="card-number-input" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 pe-10 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500  dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="xxxx xxxx xxxx xxxx" pattern="^4[0-9]{12}(?:[0-9]{3})?$" required />
                                        </div>
                                    </div>
                                    <div class="my-4 grid grid-cols-5 gap-4">
                                        <div class="col-span-3">
                                            <label for="card-expiration-input" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white">Card expiration*</label>
                                            <div class="relative max-w-sm">
                                                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5">
                                                    <svg class="h-4 w-4 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                                    </svg>
                                                </div>
                                                <input datepicker datepicker-format="mm/yy" id="card-expiration-input" type="text" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 ps-9 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="12/23" required />
                                            </div>
                                        </div>
                                        <div class="col-span-2">
                                            <label for="cvv-input" class="mb-2 block text-sm font-medium text-zinc-900 dark:text-white">Security code*</label>
                                            <input type="number" id="cvv-input" aria-describedby="helper-text-explanation" class="block w-full rounded-lg border border-zinc-300 bg-zinc-50 p-2.5 text-sm text-zinc-900 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white dark:placeholder-zinc-400 dark:focus:border-blue-500 dark:focus:ring-blue-500" placeholder="xxx" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700 md:pt-5">
                            <button type="submit" class="me-2 inline-flex items-center rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Save information</button>
                            <button type="button" data-modal-toggle="paymentInformationModal" class="me-2 rounded-lg border border-zinc-200 bg-white px-5 py-2.5 text-sm font-medium text-zinc-900 hover:bg-zinc-100 hover:text-blue-700 focus:z-10 focus:outline-none focus:ring-4 focus:ring-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white dark:focus:ring-zinc-700">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="deleteOrderModal" tabindex="-1" aria-hidden="true" class="fixed left-0 right-0 top-0 z-50 hidden h-modal w-full items-center justify-center overflow-y-auto overflow-x-hidden md:inset-0 md:h-full">
            <div class="relative h-full w-full max-w-md p-4 md:h-auto">
                <!-- Modal content -->
                <div class="relative rounded-lg bg-white p-4 text-center shadow dark:bg-zinc-800 sm:p-5">
                    <button type="button" class="absolute right-2.5 top-2.5 ml-auto inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-zinc-400 hover:bg-zinc-200 hover:text-zinc-900 dark:hover:bg-zinc-600 dark:hover:text-white" data-modal-toggle="deleteOrderModal">
                        <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-zinc-100 p-2 dark:bg-zinc-700">
                        <svg class="h-8 w-8 text-zinc-500 dark:text-zinc-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                        </svg>
                        <span class="sr-only">Danger icon</span>
                    </div>
                    <p class="mb-3.5 text-zinc-900 dark:text-white"><a href="#" class="font-medium text-blue-700 hover:underline dark:text-blue-500">@heleneeng</a>, are you sure you want to delete this order from your account?</p>
                    <p class="mb-4 text-zinc-500 dark:text-zinc-300">This action cannot be undone.</p>
                    <div class="flex items-center justify-center space-x-4">
                        <button data-modal-toggle="deleteOrderModal" type="button" class="rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 focus:z-10 focus:outline-none focus:ring-4 focus:ring-blue-300 dark:border-zinc-500 dark:bg-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-600 dark:hover:text-white dark:focus:ring-zinc-600">No, cancel</button>
                        <button type="submit" class="rounded-lg bg-red-700 px-3 py-2 text-center text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">Yes, delete</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>
</x-app-layout>
