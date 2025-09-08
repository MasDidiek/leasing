<!DOCTYPE html>
<html lang="en" class="light scroll-smooth group" data-layout="vertical" data-sidebar="light" data-sidebar-size="lg" data-mode="light" data-topbar="light" data-skin="default" data-navbar="sticky" data-content="fluid" dir="ltr">
<head>
   <?php $this->load->view('layout/header');?>
   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>

<body class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
<div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">

    <?php 
       $this->load->view('layout/sidebar');
       $this->load->view('layout/topheader');

       $info = $this->session->flashdata('message');

     ?>
   
    <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">


        <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
         <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
                
                 <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                    <div class="grow">
                        <h5 class="text-16">Dashboards</h5>
                    </div>
                    <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                        <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                            <a href="#!" class="text-slate-400 dark:text-zink-200">Dashboards</a>
                        </li>
                        <li class="text-slate-700 dark:text-zink-100">
                        Dashboards
                        </li>
                    </ul>
                </div>
        
                <div class="grid grid-cols-12 2xl:grid-cols-12 gap-x-5">
                   

                <?php
                    $numPNS = $this->Master_model->getTotalPegawai('PNS');
                    $numNONPNS = $this->Master_model->getTotalPegawai('NON PNS');
                    $numP3K = $this->Master_model->getTotalPegawai('PPPK');

                    $totalPegawai = $numNONPNS+$numPNS+$numP3K;


                    $persenPNS = ceil(($numPNS/$totalPegawai)*100);
                    $persenNONPNS = ceil(($numNONPNS/$totalPegawai)*100);
                    $persenP3K = ceil(($numP3K/$totalPegawai)*100);


                   // echo $persenPNS.' - '.$persenNONPNS.'-'.$persenP3K;

                    $arrayPersen = array($persenNONPNS, $persenPNS, $persenP3K);

                    $jsn_persen = json_encode($arrayPersen);


                    $numDokterUmum = $this->Master_model->getTotalPegawaiByJabatan(1);
                    $numDokterGigi = $this->Master_model->getTotalPegawaiByJabatan(2);
                    $numBidan = $this->Master_model->getTotalPegawaiByJabatan(12);
                    $numPerawat = $this->Master_model->getTotalPegawaiByJabatan(7);

                    $persenDokterUmum = ceil(($numDokterUmum/$totalPegawai)*100);
                    $persenDokterGigi = ceil(($numDokterGigi/$totalPegawai)*100);
                    $persenBidan= ceil(($numBidan/$totalPegawai)*100);
                    $persenPerawat = ceil(($numPerawat/$totalPegawai)*100);

                ?>



                    <div class="col-span-12 md:order-3 lg:col-span-6 2xl:col-span-3 card">
                        <div class="card-body">
                            
                            <div class="grid grid-cols-12">
                                <div class="col-span-8 md:col-span-9">
                                    <p class="text-slate-500 dark:text-slate-200">Dokter Umum</p>
                                    <h5 class="mt-3 mb-4"><span class="counter-value" data-target="<?php echo $numDokterUmum ;?>">0</span></h5>
                                </div>
                                <div class="col-span-4 md:col-span-3">
                                    <div id="totalEmployee" data-chart-colors='["bg-purple-500"]' dir="ltr" class="grow apex-charts"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mt-3">
                                <p class="text-slate-500 dark:text-slate-200 grow"><span class="font-medium text-green-500">15%</span> Increase</p>
                                <a href="<?php echo base_url();?>pegawai/list_pegawai_by_jab/" class="px-2 py-1.5 text-xs text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    Selengkapnya <i data-lucide="move-right" class="inline-block align-middle size-4 ltr:ml-1 rtl:mr-1"></i></a>
                            </div>
                        </div>
                    </div>


                    <div class="col-span-12 md:order-4 lg:col-span-6 2xl:col-span-3 card">
                        <div class="card-body">
                            <div class="grid grid-cols-12">
                                <div class="col-span-8 md:col-span-9">
                                    <p class="text-slate-500 dark:text-slate-200">Dokter Gigi</p>
                                    <h5 class="mt-3 mb-4"><span class="counter-value" data-target="<?php echo  $numDokterGigi ;?>">0</span></h5>
                                </div>
                                <div class="col-span-4 md:col-span-3">
                                    <div id="totalApplication" data-chart-colors='["bg-green-500"]' dir="ltr" class="grow apex-charts"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mt-3">
                                <p class="text-slate-500 dark:text-slate-200 grow"><span class="font-medium text-green-500">26%</span> Increase</p>
                                <a href="<?php echo base_url();?>pegawai/list_pegawai_by_jab/" class="px-2 py-1.5 text-xs text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                    Selengkapnya <i data-lucide="move-right" class="inline-block align-middle size-4 ltr:ml-1 rtl:mr-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 md:order-7 2xl:order-5 lg:col-span-12 2xl:col-span-6 2xl:row-span-2 card">
                        <div class="card-body">
                            <div class="flex items-center gap-2 MB-3">
                                <h6 class="mb-0 text-15 grow">Distribusi Pegawai di Puskesmas Cilincing</h6>
                                <div class="relative flex items-center gap-2 dropdown shrink-0">
                                    <button type="button" class="flex items-center justify-center p-0 text-xs text-white size-8 btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">All</button>
                                    <button type="button" class="flex items-center justify-center p-0 text-xs transition-all duration-200 ease-linear size-8 text-sky-500 btn bg-sky-100 hover:text-white hover:bg-sky-600 focus:text-white focus:bg-sky-600 focus:ring focus:ring-sky-100 active:text-white active:bg-sky-600 active:ring active:ring-sky-100 dark:bg-sky-500/20 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white dark:focus:bg-sky-500 dark:focus:text-white dark:active:bg-sky-500 dark:active:text-white dark:ring-sky-400/20">1M</button>
                                    <button type="button" class="flex items-center justify-center p-0 text-xs transition-all duration-200 ease-linear size-8 text-sky-500 btn bg-sky-100 hover:text-white hover:bg-sky-600 focus:text-white focus:bg-sky-600 focus:ring focus:ring-sky-100 active:text-white active:bg-sky-600 active:ring active:ring-sky-100 dark:bg-sky-500/20 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white dark:focus:bg-sky-500 dark:focus:text-white dark:active:bg-sky-500 dark:active:text-white dark:ring-sky-400/20">6M</button>
                                    <button type="button" class="flex items-center justify-center p-0 text-xs transition-all duration-200 ease-linear size-8 text-sky-500 btn bg-sky-100 hover:text-white hover:bg-sky-600 focus:text-white focus:bg-sky-600 focus:ring focus:ring-sky-100 active:text-white active:bg-sky-600 active:ring active:ring-sky-100 dark:bg-sky-500/20 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white dark:focus:bg-sky-500 dark:focus:text-white dark:active:bg-sky-500 dark:active:text-white dark:ring-sky-400/20">1Y</button>
                                </div>
                            </div>
                            <div id="totalProjectChart" class="-ml-2 apex-charts" data-chart-colors='["bg-custom-500", "bg-yellow-500", "bg-green-400", "bg-red-400"]' dir="ltr"></div>
                        </div>
                    </div>
                    <div class="col-span-12 md:order-5 2xl:order-6 lg:col-span-6 2xl:col-span-3 card">
                        <div class="card-body">
                            <div class="grid grid-cols-12">
                                <div class="col-span-8 md:col-span-9">
                                    <p class="text-slate-500 dark:text-slate-200">Bidan</p>
                                    <h5 class="mt-3 mb-4"><span class="counter-value" data-target="<?php echo  $numBidan ;?>">0</span></h5>
                                </div>
                                <div class="col-span-4 md:col-span-3">
                                    <div id="dataBidan" data-chart-colors='["bg-yellow-500"]' dir="ltr" class="grow apex-charts"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mt-3">
                                <p class="text-slate-500 dark:text-slate-200 grow"><span class="font-medium text-red-500">05%</span> Increase</p>
                                <a href="<?php echo base_url();?>pegawai/list_pegawai_by_jab/" class="px-2 py-1.5 text-xs text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                Selengkapnya <i data-lucide="move-right" class="inline-block align-middle size-4 ltr:ml-1 rtl:mr-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 md:order-6 2xl:order-7 lg:col-span-6 2xl:col-span-3 card">
                        <div class="card-body">
                            <div class="grid grid-cols-12">
                                <div class="col-span-8 md:col-span-9">
                                    <p class="text-slate-500 dark:text-slate-200">Perawat</p>
                                    <h5 class="mt-3 mb-4"><span class="counter-value" data-target="<?php echo  $numPerawat ;?>">0</span></h5>
                                </div>
                                <div class="col-span-4 md:col-span-3">
                                    <div id="dataPerawat" data-chart-colors='["bg-custom-500"]' dir="ltr" class="grow apex-charts"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mt-3">
                                <p class="text-slate-500 dark:text-slate-200 grow"><span class="font-medium text-red-500">16%</span> Increase</p>
                                <a href="<?php echo base_url();?>pegawai/list_pegawai_by_jab/" class="px-2 py-1.5 text-xs text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                Selengkapnya <i data-lucide="move-right" class="inline-block align-middle size-4 ltr:ml-1 rtl:mr-1"></i></a>
                            </div>
                        </div>
                    </div>
                  
                   
                    <div class="col-span-12 md:order-10 lg:col-span-6 xl:col-span-4 2xl:col-span-4 card">
                             <div class="card-body">
                                    <div class="flex items-center mb-3">
                                        <h6 class="grow text-15">Distribusi Pegawai Puskesmas Cilincing</h6>
                                        <div class="relative">
                                            <a href="#!" class="transition-all duration-300 ease-linear text-custom-500 hover:text-custom-700">View Status <i data-lucide="move-right" class="inline-block align-middle size-4 ltr:ml-1 rtl:mr-1"></i></a>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-12 md:col-span-6 2xl:col-span-7">
                                            <div id="trafficResourcesChart" class="apex-charts" data-chart-colors='["bg-yellow-500", "bg-green-500", "bg-custom-500", "bg-purple-500"]' dir="ltr"></div>
                                        </div>
                                        <div class="col-span-12 md:col-span-6 2xl:col-span-5">
                                            <ul class="flex flex-col gap-3">
                                                <li class="flex items-center gap-2">
                                                    <div class="bg-green-500 size-3 shrink-0 clip-triangle"></div>
                                                    <p class="text-green-500">Pegawai PNS : <strong>  <?php echo $numPNS;?> </strong></p>
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <div class="bg-yellow-500 size-3 shrink-0 clip-triangle"></div>
                                                    <p class="text-yellow-500">Pegawai Non PNS  :<strong>  <?php echo $numNONPNS;?></strong> </p>
                                                </li>
                                                <li class="flex items-center gap-2">
                                                    <div class="size-3 bg-sky-500 shrink-0 clip-triangle"></div>
                                                    <p class="text-sky-500">Pegawai PPPK  :<strong>  <?php echo $numP3K;?> </strong></p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                    </div>
                    <div class="col-span-12 md:order-11 lg:col-span-6 xl:col-span-4 2xl:col-span-4 card">
                        <div class="!pb-0 card-body">
                            <h6 class="mb-3 text-15">Upcoming Interview</h6>
                        </div>
                        <div class="pb-5">
                            <div data-simplebar="" class="flex flex-col h-[350px] gap-4 px-5">
                                <div class="flex flex-col gap-3">
                                    <div class="border rounded-md border-slate-200 dark:border-zink-500">
                                        <div class="flex flex-wrap items-center gap-3 p-2">
                                            <div class="rounded-full size-10 shrink-0">
                                                <img src="assets/images/user-1.jpg" alt="" class="h-10 rounded-full">
                                            </div>
                                            <div class="grow">
                                                <h6 class="mb-1"><a href="#!">James Krogman</a></h6>
                                                <p class="text-slate-500 dark:text-zink-200">james@starcode.com</p>
                                            </div>
                                            <div class="relative dropdown shrink-0">
                                                <button type="button" class="flex items-center justify-center w-[30px] h-[30px] p-0 bg-white text-slate-500 btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-700 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10 dropdown-toggle" id="interviewDropdown" data-bs-toggle="dropdown">
                                                    <i data-lucide="more-vertical" class="inline-block size-4"></i>
                                                </button>
                            
                                                <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600" aria-labelledby="interviewDropdown">
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Overview</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Edit</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                            <div class="flex flex-col gap-3 md:items-center md:flex-row">
                                                <p class="text-slate-500 dark:text-zink-200 shrink-0"><i data-lucide="calendar" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">25 Nov</span></p>
                                                <p class="text-slate-500 dark:text-zink-200 grow"><i data-lucide="clock-4" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">02:41 PM</span></p>
                                                <span class="px-2.5 py-0.5 text-xs inline-block text-center font-medium shrink-0 rounded border bg-white border-green-400 text-green-500 dark:bg-zink-700 dark:border-green-700">Confirm</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border rounded-md border-slate-200 dark:border-zink-500">
                                        <div class="flex flex-wrap items-center gap-3 p-2">
                                            <div class="rounded-full size-10 shrink-0">
                                                <img src="assets/images/user-2.jpg" alt="" class="h-10 rounded-full">
                                            </div>
                                            <div class="grow">
                                                <h6 class="mb-1"><a href="#!">Michael Scott</a></h6>
                                                <p class="text-slate-500 dark:text-zink-200">michaelScott@starcode.com</p>
                                            </div>
                                            <div class="relative dropdown shrink-0">
                                                <button type="button" class="flex items-center justify-center w-[30px] h-[30px] p-0 bg-white text-slate-500 btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-700 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10 dropdown-toggle" id="interviewDropdown2" data-bs-toggle="dropdown">
                                                    <i data-lucide="more-vertical" class="inline-block size-4"></i>
                                                </button>
                            
                                                <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600" aria-labelledby="interviewDropdown2">
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Overview</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Edit</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                            <div class="flex flex-col gap-3 md:items-center md:flex-row">
                                                <p class="text-slate-500 dark:text-zink-200 shrink-0"><i data-lucide="calendar" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">05 Dec</span></p>
                                                <p class="text-slate-500 dark:text-zink-200 grow"><i data-lucide="clock-4" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">01:23 PM</span></p>
                                                <span class="px-2.5 py-0.5 text-xs text-center inline-block font-medium shrink-0 rounded border bg-white border-custom-400 text-custom-500 dark:bg-zink-700 dark:border-custom-700">Re-scheduled</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border rounded-md border-slate-200 dark:border-zink-500">
                                        <div class="flex flex-wrap items-center gap-3 p-2">
                                            <div class="rounded-full size-10 shrink-0">
                                                <img src="assets/images/user-3.jpg" alt="" class="h-10 rounded-full">
                                            </div>
                                            <div class="grow">
                                                <h6 class="mb-1"><a href="#!">Denise Ledford</a></h6>
                                                <p class="text-slate-500 dark:text-zink-200">ledford@starcode.com</p>
                                            </div>
                                            <div class="relative dropdown shrink-0">
                                                <button type="button" class="flex items-center justify-center w-[30px] h-[30px] p-0 bg-white text-slate-500 btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-700 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10 dropdown-toggle" id="interviewDropdown3" data-bs-toggle="dropdown">
                                                    <i data-lucide="more-vertical" class="inline-block size-4"></i>
                                                </button>
                            
                                                <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600" aria-labelledby="interviewDropdown3">
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Overview</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Edit</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                            <div class="flex flex-col gap-3 md:items-center md:flex-row">
                                                <p class="text-slate-500 dark:text-zink-200 shrink-0"><i data-lucide="calendar" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">27 Nov</span></p>
                                                <p class="text-slate-500 dark:text-zink-200 grow"><i data-lucide="clock-4" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">11:59 PM</span></p>
                                                <span class="px-2.5 py-0.5 text-xs inline-block text-center font-medium shrink-0 rounded border bg-white border-sky-400 text-sky-500 dark:bg-zink-700 dark:border-sky-700">Scheduled</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border rounded-md border-slate-200 dark:border-zink-500">
                                        <div class="flex flex-wrap items-center gap-3 p-2">
                                            <div class="rounded-full size-10 shrink-0">
                                                <img src="assets/images/avatar-5.png" alt="" class="h-10 rounded-full">
                                            </div>
                                            <div class="grow">
                                                <h6 class="mb-1"><a href="#!">Gladys Smith</a></h6>
                                                <p class="text-slate-500 dark:text-zink-200">gap-4@starcode.com</p>
                                            </div>
                                            <div class="relative dropdown shrink-0">
                                                <button type="button" class="flex items-center justify-center w-[30px] h-[30px] p-0 bg-white text-slate-500 btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-700 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10 dropdown-toggle" id="interviewDropdown4" data-bs-toggle="dropdown">
                                                    <i data-lucide="more-vertical" class="inline-block size-4"></i>
                                                </button>
                            
                                                <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600" aria-labelledby="interviewDropdown4">
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Overview</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Edit</a>
                                                    </li>
                                                    <li>
                                                        <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="p-2 border-t border-slate-200 dark:border-zink-500">
                                            <div class="flex flex-col gap-3 md:items-center md:flex-row">
                                                <p class="text-slate-500 dark:text-zink-200 shrink-0"><i data-lucide="calendar" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">07 Dec</span></p>
                                                <p class="text-slate-500 dark:text-zink-200 grow"><i data-lucide="clock-4" class="inline-block size-4 ltr:mr-1 rtl::ml-1"></i> <span class="align-middle">05:19 PM</span></p>
                                                <span class="px-2.5 py-0.5 text-xs inline-block text-center font-medium shrink-0 rounded border bg-white border-red-400 text-red-500 dark:bg-zink-700 dark:border-red-700">Cancelled</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 md:order-12 lg:col-span-12 xl:col-span-8 2xl:col-span-4">
                        <div class="grid grid-cols-12 gap-x-5">
                            <div class="relative col-span-12 card bg-gradient-to-r to-custom-100 dark:to-custom-500/20 from-transparent">
                                <div class="bg-[url('../images/hr-dashboard.png')] absolute inset-0 bg-cover opacity-30"></div>
                                <div class="relative card-body">
                                    <div class="flex gap-3 mb-4">
                                        <div class="bg-purple-100 rounded-full size-10 dark:bg-purple-500/20 shrink-0">
                                            <img src="assets/images/avatar-6.png" alt="" class="h-10 rounded-full">
                                        </div>
                                        <div class="grow">
                                            <h6 class="mb-1">Nakisha Short</h6>
                                            <p class="text-slate-500 dark:text-zink-200">Her Birthday Today</p>
                                        </div>
                                    </div>
                                    <button type="button" class="px-2 py-1.5 text-xs text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">Wish Her</button>
                                </div>
                                <img src="assets/images/birthday.png" alt="" class="absolute bottom-0 right-0">
                            </div>
                            <div class="col-span-12 card">
                                <div class="!pb-0 card-body">
                                    <div class="flex items-center gap-2 mb-3">
                                        <h6 class="text-15 grow">Recent Payroll</h6>
                                        <div class="relative dropdown shrink-0">
                                            <button type="button" class="flex items-center justify-center w-[30px] h-[30px] p-0 bg-white text-slate-500 btn hover:text-slate-500 hover:bg-slate-100 focus:text-slate-500 focus:bg-slate-100 active:text-slate-500 active:bg-slate-100 dark:bg-zink-700 dark:hover:bg-slate-500/10 dark:focus:bg-slate-500/10 dark:active:bg-slate-500/10 dropdown-toggle" id="userDeviceDropdown" data-bs-toggle="dropdown">
                                                <i data-lucide="more-vertical" class="inline-block size-4"></i>
                                            </button>
                                    
                                            <ul class="absolute z-50 hidden py-2 mt-1 ltr:text-left rtl:text-right list-none bg-white rounded-md shadow-md dropdown-menu min-w-[10rem] dark:bg-zink-600" aria-labelledby="userDeviceDropdown">
                                                <li>
                                                    <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Today</a>
                                                </li>
                                                <li>
                                                    <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Yesterday</a>
                                                </li>
                                                <li>
                                                    <a class="block px-4 py-1.5 text-base transition-all duration-200 ease-linear text-slate-600 dropdown-item hover:bg-slate-100 hover:text-slate-500 focus:bg-slate-100 focus:text-slate-500 dark:text-zink-100 dark:hover:bg-zink-500 dark:hover:text-zink-200 dark:focus:bg-zink-500 dark:focus:text-zink-200" href="#!">Thursday</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="pb-5">
                                    <div data-simplebar="" class="flex flex-col h-[198px] gap-4 px-5">
                                        <div class="flex flex-col gap-3">
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-red-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-up-right" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Christopher Horn</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$145.32</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Paid</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Richard Peters</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$4512.99</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-yellow-100 border-transparent text-yellow-500 dark:bg-yellow-500/20 dark:border-transparent">Pending</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">James Perez</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$879.99</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Paid</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-red-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-up-right" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Myrtle Velez</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$978.14</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-red-100 border-transparent text-red-500 dark:bg-red-500/20 dark:border-transparent">Cancelled</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Brad Castillo</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$412.59</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-yellow-100 border-transparent text-yellow-500 dark:bg-yellow-500/20 dark:border-transparent">Pending</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Robert Jump</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$666.99</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Paid</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-red-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-up-right" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Myrtle Velez</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$978.14</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-red-100 border-transparent text-red-500 dark:bg-red-500/20 dark:border-transparent">Cancelled</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-red-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-up-right" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Christopher Horn</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$145.32</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Paid</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">Richard Peters</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$4512.99</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-yellow-100 border-transparent text-yellow-500 dark:bg-yellow-500/20 dark:border-transparent">Pending</span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <div class="flex items-center justify-center text-green-500 rounded-full size-6 shrink-0">
                                                    <i data-lucide="move-down-left" class="size-4"></i>
                                                </div>
                                                <div class="grow">
                                                    <h6 class="mb-0">James Perez</h6>
                                                </div>
                                                <div class="shrink-0">
                                                    <h6>$879.99</h6>
                                                </div>
                                                <div class="w-20 ltr:text-right rtl:text-left shrink-0">
                                                    <span class="px-2.5 py-0.5 inline-block text-[11px] font-medium rounded border bg-green-100 border-transparent text-green-500 dark:bg-green-500/20 dark:border-transparent">Paid</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

      <?php $this->load->view('layout/footer');?>


    </div>

</div>
<!-- end main content -->


<div class="fixed items-center hidden bottom-6 right-12 h-header group-data-[navbar=hidden]:flex">
    <button data-drawer-target="customizerButton" type="button" class="inline-flex items-center justify-center w-12 h-12 p-0 transition-all duration-200 ease-linear rounded-md shadow-lg text-sky-50 bg-sky-500">
        <i data-lucide="settings" class="inline-block w-5 h-5"></i>
    </button>
</div>


<?php $this->load->view('layout/theme_config');?>
<?php $this->load->view('layout/mainjs');?>

<!--apexchart js-->
<script src="<?php echo base_url();?>assets/premium/libs/apexcharts/apexcharts.min.js"></script>
<script src="<?php echo base_url();?>assets/premium/js/pages/dashboards-hr.init.js"></script>


</body>

<script>

    
var totalEmployeeChart = "";
var totalApplicationChart = "";
var dataBidanChart = "";
var dataPerawatChart = "";
var applicationReceivedChart = "";

function loadCharts() {
    //  Total Employee
    var totalEmployeeColors = "";
    totalEmployeeColors = getChartColorsArray("totalEmployee");
    if (totalEmployeeColors) {
        var options = {
            series: [<?php echo $persenDokterUmum;?>],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Dokter Umum'],
            colors: totalEmployeeColors
        };

        if (totalEmployeeChart != "")
            totalEmployeeChart.destroy();
        totalEmployeeChart = new ApexCharts(document.querySelector("#totalEmployee"), options);
        totalEmployeeChart.render();
    }

    //  Total Application
    var totalApplicationColors = "";
    totalApplicationColors = getChartColorsArray("totalApplication");
    if (totalApplicationColors) {
        var options = {
            series: [<?php echo $persenDokterGigi;?>],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: totalApplicationColors
        };

        if (totalApplicationChart != "")
            totalApplicationChart.destroy();
        totalApplicationChart = new ApexCharts(document.querySelector("#totalApplication"), options);
        totalApplicationChart.render();
    }

    //  Hired Candidates
    var dataBidanColors = "";
    dataBidanColors = getChartColorsArray("dataBidan");
    if (dataBidanColors) {
        var options = {
            series: [<?php echo $persenBidan;?>],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: dataBidanColors
        };

        if (dataBidanChart != "")
            dataBidanChart.destroy();
        dataBidanChart = new ApexCharts(document.querySelector("#dataBidan"), options);
        dataBidanChart.render();
    }

    //  Rejected Candidates
    var dataPerawatColors = "";
    dataPerawatColors = getChartColorsArray("dataPerawat");
    if (dataPerawatColors) {
        var options = {
            series: [<?php echo $persenPerawat;?>],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: dataPerawatColors
        };

        if (dataPerawatChart != "")
            dataPerawatChart.destroy();
        dataPerawatChart = new ApexCharts(document.querySelector("#dataPerawat"), options);
        dataPerawatChart.render();
    }

    //Application Received
    var applicationReceivedColors = "";
    applicationReceivedColors = getChartColorsArray("applicationReceivedChart");
    if (applicationReceivedColors) {
        var options = {
            series: [{
                name: 'Total Application',
                type: 'area',
                data: [44, 55, 41, 67, 22, 43, 21, 41, 56, 27, 43]
            }, {
                name: 'Hired Candidates',
                type: 'line',
                data: [30, 25, 36, 30, 45, 35, 64, 52, 59, 36, 39]
            }],
            chart: {
                height: 315,
                type: 'line',
                stacked: false,
                margin: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                },
                toolbar: {
                    show: false,
                },
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%'
                }
            },

            fill: {
                opacity: [0.03, 1],
                gradient: {
                    inverseColors: false,
                    shade: 'light',
                    type: "vertical",
                    opacityFrom: 0.85,
                    opacityTo: 0.55,
                    stops: [0, 100, 100, 100]
                }
            },
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            colors: getChartColorsArray("applicationReceivedChart"),
            markers: {
                size: 0
            },
            grid: {
                padding: {
                    top: -15,
                    right: 0,
                }
            },
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (y) {
                        if (typeof y !== "undefined") {
                            return y.toFixed(0) + " points";
                        }
                        return y;

                    }
                }
            }
        };

        if (applicationReceivedChart != "")
            applicationReceivedChart.destroy();
        applicationReceivedChart = new ApexCharts(document.querySelector("#applicationReceivedChart"), options);
        applicationReceivedChart.render();
    }
}



window.addEventListener("resize", function () {
    setTimeout(() => {
        loadCharts();
    }, 0);
});
loadCharts();
    
//Traffic Resources Chart
var options = {

    series: <?php echo $jsn_persen;?>,
    chart: {
        height: 300,
        type: 'radialBar',
    },
    plotOptions: {
        radialBar: {
            dataLabels: {
                total: {
                    show: true,
                    label: 'Total',
                    formatter: function (w) {
                        // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                        return <?php echo $totalPegawai;?>
                    }
                }
            }
        }
    },
    grid: {
        show: true,
        padding: {
            top: -8,
            bottom: -15,
            left: 0,
            right: 0,
        }
    },
    colors: getChartColorsArray("trafficResourcesChart"),
    labels: ['NON PNS', 'PNS', 'PPPK'],
};

var chart = new ApexCharts(document.querySelector("#trafficResourcesChart"), options);
chart.render();
</script>

</html>