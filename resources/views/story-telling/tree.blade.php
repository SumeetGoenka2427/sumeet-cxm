@extends('demo.app')
<link href="{{ asset('dashboard-css/story/style.css') }}" rel="stylesheet">
<link href="{{ asset('dashboard-css/story/slick.css') }}" rel="stylesheet">
@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="fertyContent d-flex align-items-center">
                <div class="fertyNineImg">
                    <figure>
                        <img src="{{ asset('images/ferty9.png') }}" width="400" />
                    </figure>
                </div>
                <div class="fertyTabSec">
                    <ul class="navTabs firstTab" id="accordionMain">
                        <li class="d-flex align-items-center">
                            <a href="#tab1" data-bs-toggle="collapse" class="fertyTab" aria-expanded="true">
                                <figure>
                                    <img src="{{ asset('images/transfer.svg') }}" alt="" width="70" />
                                </figure>
                                <strong>Day of Embryo Transfer</strong>
                                <div class="progress-stacked">
                                    <div class="hoverInfo">
                                        <strong>Day of Embryo
                                            Transfer</strong>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success">75%</span>
                                            <span class="text-warning">15%</span>
                                            <span class="text-danger">10%</span>
                                        </div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment one" aria-valuenow="50"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 75%">
                                        <div class="progress-bar bg-success"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment two" aria-valuenow="30"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                        <div class="progress-bar bg-warning"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment three" aria-valuenow="20"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 10%">
                                        <div class="progress-bar bg-danger"></div>
                                    </div>
                                </div>
                                <div class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                    <span>Promoter</span>
                                    <span>Passive</span>
                                    <span>Detractor</span>
                                </div>
                                <div class="scoreBtm">
                                    <span>NPS Score<b>20%</b></span>
                                    <span>CSAT Score<b>4.90</b></span>
                                </div>
                            </a>
                            <div class="fertyTabs collapse show" id="tab1" data-bs-parent="#accordionMain">
                                <ul class="navTabs" id="accordion1">
                                    <li class="d-flex align-items-center">
                                        <a href="#clinicalTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/clinical-service.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>
                                                Clinical Service
                                            </strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Clinical
                                                        Service</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.92</b></span>
                                            </div>
                                        </a>
                                        <div class="collapse fertyTabs" id="clinicalTb" data-bs-parent="#accordion1">
                                            <ul class="navTabs" id="accordion1-1">
                                                <li class="d-flex align-items-center">
                                                    <a href="#embryoTransferTb" data-bs-toggle="collapse"
                                                        class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/nursing-staff.svg') }}"
                                                                alt="" width="70" />
                                                        </figure>
                                                        <strong>
                                                            Embryo
                                                            Transfer
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Embryo
                                                                    Transfer</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.91</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="embryoTransferTb"
                                                        data-bs-parent="#accordion1-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/dop.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Doctor
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Doctor</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.91</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <a href="#nursingStaffTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/nursing-staff.svg') }}"
                                                                alt="" width="70" />
                                                        </figure>
                                                        <strong>
                                                            Nursing
                                                            Staff
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Nursing
                                                                    Staff</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.92</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="nursingStaffTb"
                                                        data-bs-parent="#accordion1-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/dop.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Pro
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Pro</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.92</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <a href="#commitementTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/commitement.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>
                                                Commitment
                                            </strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Commitment</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.87</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="commitementTb" data-bs-parent="#accordion1">
                                            <ul class="navTabs" id="accordion1-2">
                                                <!-- <li class="d-flex align-items-center">
                                                                <a href="#clinicalSerTb" data-bs-toggle="collapse"
                                                                    class="fertyTab">
                                                                    <figure><img src="{{ asset('images/cs-icon.svg') }}" alt="" width="70">
                                                                    </figure>
                                                                    <strong>
                                                                        Clinical Services
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Clinical
                                                                                Services</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="width: 75%">
                                                                            <div class="progress-bar bg-success">
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="width: 15%">
                                                                            <div class="progress-bar bg-warning">
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="width: 10%">
                                                                            <div class="progress-bar bg-danger">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS Score<b>20%</b></span>
                                                                        <span>CSAT Score<b>60%</b></span>
                                                                    </div>

                                                                </a>
                                                                <div class="fertyTabs collapse" id="clinicalSerTb"
                                                                    data-bs-parent="#accordion1-2">
                                                                    <ul class="navTabs soloDiv">
                                                                        <li class="d-flex align-items-center">
                                                                            <a href="javascript:void(0)" class="fertyTab">
                                                                                <figure><img src="{{ asset('images/doctor-icon.svg') }}" alt=""
                                                                                        width="70">
                                                                                </figure>
                                                                                <strong>
                                                                                    Doctor
                                                                                </strong>
                                                                                <div class="progress-stacked">
                                                                                    <div class="hoverInfo">
                                                                                        <strong>Doctor</strong>
                                                                                        <div
                                                                                            class="d-flex justify-content-between">
                                                                                            <span
                                                                                                class="text-success">75%</span>
                                                                                            <span
                                                                                                class="text-warning">15%</span>
                                                                                            <span class="text-danger">10%</span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="progress" role="progressbar"
                                                                                        aria-label="Segment one"
                                                                                        aria-valuenow="50" aria-valuemin="0"
                                                                                        aria-valuemax="100" style="width: 60%">
                                                                                        <div class="progress-bar bg-success">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="progress" role="progressbar"
                                                                                        aria-label="Segment two"
                                                                                        aria-valuenow="30" aria-valuemin="0"
                                                                                        aria-valuemax="100" style="width: 26%">
                                                                                        <div class="progress-bar bg-warning">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="progress" role="progressbar"
                                                                                        aria-label="Segment three"
                                                                                        aria-valuenow="20" aria-valuemin="0"
                                                                                        aria-valuemax="100" style="width: 14%">
                                                                                        <div class="progress-bar bg-danger">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div
                                                                                    class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                                    <span>Promoter</span>
                                                                                    <span>Passive</span>
                                                                                    <span>Detractor</span>
                                                                                </div>
                                                                                <div class="scoreBtm">
                                                                                    <span>NPS Score<b>20%</b></span>
                                                                                    <span>CSAT
                                                                                        Score<b>60%</b></span>
                                                                                </div>

                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </li> -->
                                                <li class="d-flex align-items-center">
                                                    <a href="#embryoTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/eta-icon.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>
                                                            Embryo
                                                            transfer
                                                            appointment
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Embryo
                                                                    transfer
                                                                    appointment</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.87</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="embryoTb"
                                                        data-bs-parent="#accordion1-2">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/dop.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Pro
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Pro</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 60%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 26%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 14%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.87</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <a href="#processTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/process.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong> Process </strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Process</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.92</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="processTb" data-bs-parent="#accordion1">
                                            <ul class="navTabs soloDiv" id="accordion1-3">
                                                <li class="d-flex align-items-center">
                                                    <a href="#dischargeTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/discharge.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>Discharge</strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Discharge</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.92</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="dischargeTb"
                                                        data-bs-parent="#accordion1-3">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/dop.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Pro
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Pro</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.92</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <a href="#tab2" data-bs-toggle="collapse" class="fertyTab">
                                <figure>
                                    <img src="{{ asset('images/dop.svg') }}" alt="" width="70" />
                                </figure>
                                <strong>
                                    Day of OPU(Ovum Pickup)
                                </strong>
                                <div class="progress-stacked">
                                    <div class="hoverInfo">
                                        <strong>
                                            Day of OPU(Ovum
                                            Pickup)</strong>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success">75%</span>
                                            <span class="text-warning">15%</span>
                                            <span class="text-danger">10%</span>
                                        </div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment one" aria-valuenow="50"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 75%">
                                        <div class="progress-bar bg-success"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment two" aria-valuenow="30"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                        <div class="progress-bar bg-warning"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 10%">
                                        <div class="progress-bar bg-danger"></div>
                                    </div>
                                </div>
                                <div class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                    <span>Promoter</span>
                                    <span>Passive</span>
                                    <span>Detractor</span>
                                </div>
                                <div class="scoreBtm">
                                    <span>NPS Score<b>20%</b></span>
                                    <span>CSAT Score<b>4.90</b></span>
                                </div>
                            </a>
                            <div class="fertyTabs collapse" id="tab2" data-bs-parent="#accordionMain">
                                <ul class="navTabs" id="accordion2">
                                    <li class="d-flex align-items-center">
                                        <a href="#clTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/cs-icon.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>
                                                Clinical Service
                                            </strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Clinical
                                                        Service</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.89</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="clTb" data-bs-parent="#accordion2">
                                            <ul class="navTabs soloDiv" id="accordion2-1">
                                                <li class="d-flex align-items-center">
                                                    <a href="#nsTab" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/nursing-staff.svg') }}"
                                                                alt="" width="70" />
                                                        </figure>
                                                        <strong>
                                                            OPU care and
                                                            monitoring
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>OPU
                                                                    care
                                                                    and
                                                                    monitoring</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.89</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="nsTab"
                                                        data-bs-parent="#accordion2-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0);" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/ot-sister.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        OT
                                                                        Sister
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>OT
                                                                                Sister</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.89</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <a href="#proTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/process.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong> Process </strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Process</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.90</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="proTb" data-bs-parent="#accordion2">
                                            <ul class="navTabs" id="accordion2-2">
                                                <li class="d-flex align-items-center">
                                                    <a href="#admissionTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/admission.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>
                                                            Admission
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Admission</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.89</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="admissionTb"
                                                        data-bs-parent="#accordion2-2">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0);" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Front
                                                                        Desk
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Front
                                                                                Desk</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.89</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <a href="#dcTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/discharge.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>
                                                            Discharge
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Discharge</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.90</b></span>
                                                        </div>
                                                    </a>

                                                    <div class="fertyTabs collapse" id="dcTb"
                                                        data-bs-parent="#accordion2-2">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Front
                                                                        Desk
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>
                                                                                Front
                                                                                Desk</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three" aria-valuenow="20"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.90</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <a href="#tab3" data-bs-toggle="collapse" class="fertyTab">
                                <figure>
                                    <img src="{{ asset('images/patient.png') }}" alt="" width="70" />
                                </figure>
                                <strong>
                                    New Patient : first visit
                                </strong>
                                <div class="progress-stacked">
                                    <div class="hoverInfo">
                                        <strong>New Patient : first
                                            visit</strong>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-success">75%</span>
                                            <span class="text-warning">15%</span>
                                            <span class="text-danger">10%</span>
                                        </div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment one" aria-valuenow="50"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 75%">
                                        <div class="progress-bar bg-success"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment two" aria-valuenow="30"
                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                        <div class="progress-bar bg-warning"></div>
                                    </div>
                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 10%">
                                        <div class="progress-bar bg-danger"></div>
                                    </div>
                                </div>
                                <div class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                    <span>Promoter</span>
                                    <span>Passive</span>
                                    <span>Detractor</span>
                                </div>
                                <div class="scoreBtm">
                                    <span>NPS Score<b>20%</b></span>
                                    <span>CSAT Score<b>4.79</b></span>
                                </div>
                            </a>
                            <div class="fertyTabs collapse" id="tab3" data-bs-parent="#accordionMain">
                                <ul class="navTabs" id="accordion3">
                                    <li class="d-flex align-items-center">
                                        <a href="#cmtTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/commitement.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>Clinical
                                                Services</strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Clinical
                                                        Services</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.77</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="cmtTb" data-bs-parent="#accordion3">
                                            <ul class="navTabs" id="accordion3-1">
                                                <li class="d-flex align-items-center">
                                                    <a href="#careServicesTb" data-bs-toggle="collapse"
                                                        class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/cs-icon.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>Care &
                                                            Services</strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Care
                                                                    &
                                                                    Services</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.84</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="careServicesTb"
                                                        data-bs-parent="#accordion3-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Doctor
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Doctor</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three"
                                                                            aria-valuenow="20" aria-valuemin="0"
                                                                            aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.84</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <a href="#pathologistTb" data-bs-toggle="collapse"
                                                        class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/cs-icon.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>
                                                            Pathology
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Pathology</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.76</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="pathologistTb"
                                                        data-bs-parent="#accordion3-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Pathologist
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Pathologist</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three"
                                                                            aria-valuenow="20" aria-valuemin="0"
                                                                            aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.76</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li class="d-flex align-items-center">
                                                    <a href="#pharmacistTb" data-bs-toggle="collapse"
                                                        class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/cs-icon.svg') }}" alt=""
                                                                width="70" />
                                                        </figure>
                                                        <strong>
                                                            Pharmacy
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Pharmacy</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.70</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="pharmacistTb"
                                                        data-bs-parent="#accordion3-1">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Pharmacist
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Pharmacist</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three"
                                                                            aria-valuenow="20" aria-valuemin="0"
                                                                            aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.70</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <a href="#prcTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/process.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>Commitment</strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Commitment</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.77</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="prcTb" data-bs-parent="#accordion3">
                                            <ul class="navTabs soloDiv" id="accordion3-2">
                                                <li class="d-flex align-items-center">
                                                    <a href="#regTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/discharge.svg') }}"
                                                                alt="" width="70" />
                                                        </figure>
                                                        <strong>
                                                            Appointment
                                                        </strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Appointment</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.77</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="regTb"
                                                        data-bs-parent="#accordion3-2">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Front
                                                                        Desk
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Front
                                                                                Desk</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three"
                                                                            aria-valuenow="20" aria-valuemin="0"
                                                                            aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.77</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <a href="#pfsTb" data-bs-toggle="collapse" class="fertyTab">
                                            <figure>
                                                <img src="{{ asset('images/cs-icon.svg') }}" alt=""
                                                    width="70" />
                                            </figure>
                                            <strong>Process</strong>
                                            <div class="progress-stacked">
                                                <div class="hoverInfo">
                                                    <strong>Process</strong>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-success">75%</span>
                                                        <span class="text-warning">15%</span>
                                                        <span class="text-danger">10%</span>
                                                    </div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment one"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 75%">
                                                    <div class="progress-bar bg-success"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two"
                                                    aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 15%">
                                                    <div class="progress-bar bg-warning"></div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three"
                                                    aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 10%">
                                                    <div class="progress-bar bg-danger"></div>
                                                </div>
                                            </div>
                                            <div
                                                class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                <span>Promoter</span>
                                                <span>Passive</span>
                                                <span>Detractor</span>
                                            </div>
                                            <div class="scoreBtm">
                                                <span>NPS Score<b>20%</b></span>
                                                <span>CSAT Score<b>4.82</b></span>
                                            </div>
                                        </a>
                                        <div class="fertyTabs collapse" id="pfsTb" data-bs-parent="#accordion3">
                                            <ul class="navTabs soloDiv" id="accordion3-3">
                                                <li class="d-flex align-items-center">
                                                    <a href="#csTb" data-bs-toggle="collapse" class="fertyTab">
                                                        <figure>
                                                            <img src="{{ asset('images/nursing-staff.svg') }}"
                                                                alt="" width="70" />
                                                        </figure>
                                                        <strong>Admission</strong>
                                                        <div class="progress-stacked">
                                                            <div class="hoverInfo">
                                                                <strong>Admission</strong>
                                                                <div class="d-flex justify-content-between">
                                                                    <span class="text-success">75%</span>
                                                                    <span class="text-warning">15%</span>
                                                                    <span class="text-danger">10%</span>
                                                                </div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment one" aria-valuenow="50"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 75%;
                                                            ">
                                                                <div class="progress-bar bg-success"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment two" aria-valuenow="30"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 15%;
                                                            ">
                                                                <div class="progress-bar bg-warning"></div>
                                                            </div>
                                                            <div class="progress" role="progressbar"
                                                                aria-label="Segment three" aria-valuenow="20"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                style="
                                                                width: 10%;
                                                            ">
                                                                <div class="progress-bar bg-danger"></div>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                            <span>Promoter</span>
                                                            <span>Passive</span>
                                                            <span>Detractor</span>
                                                        </div>
                                                        <div class="scoreBtm">
                                                            <span>NPS
                                                                Score<b>20%</b></span>
                                                            <span>CSAT
                                                                Score<b>4.82</b></span>
                                                        </div>
                                                    </a>
                                                    <div class="fertyTabs collapse" id="csTb"
                                                        data-bs-parent="#accordion3-3">
                                                        <ul class="navTabs soloDiv">
                                                            <li class="d-flex align-items-center">
                                                                <a href="javascript:void(0)" class="fertyTab">
                                                                    <figure>
                                                                        <img src="{{ asset('images/front-desk.svg') }}"
                                                                            alt="" width="70" />
                                                                    </figure>
                                                                    <strong>
                                                                        Front
                                                                        Desk
                                                                    </strong>
                                                                    <div class="progress-stacked">
                                                                        <div class="hoverInfo">
                                                                            <strong>Front
                                                                                Desk</strong>
                                                                            <div class="d-flex justify-content-between">
                                                                                <span class="text-success">75%</span>
                                                                                <span class="text-warning">15%</span>
                                                                                <span class="text-danger">10%</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment one" aria-valuenow="50"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 75%;
                                                                        ">
                                                                            <div class="progress-bar bg-success"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment two" aria-valuenow="30"
                                                                            aria-valuemin="0" aria-valuemax="100"
                                                                            style="
                                                                            width: 15%;
                                                                        ">
                                                                            <div class="progress-bar bg-warning"></div>
                                                                        </div>
                                                                        <div class="progress" role="progressbar"
                                                                            aria-label="Segment three"
                                                                            aria-valuenow="20" aria-valuemin="0"
                                                                            aria-valuemax="100"
                                                                            style="
                                                                            width: 10%;
                                                                        ">
                                                                            <div class="progress-bar bg-danger"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="customLegend d-flex justify-content-between gap-2 align-items-center">
                                                                        <span>Promoter</span>
                                                                        <span>Passive</span>
                                                                        <span>Detractor</span>
                                                                    </div>
                                                                    <div class="scoreBtm">
                                                                        <span>NPS
                                                                            Score<b>20%</b></span>
                                                                        <span>CSAT
                                                                            Score<b>4.82</b></span>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>

                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
