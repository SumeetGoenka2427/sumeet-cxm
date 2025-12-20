@extends('demo.app')
<link href="{{ asset('dashboard-css/story/style.css') }}" rel="stylesheet">
<link href="{{ asset('dashboard-css/story/slick.css') }}" rel="stylesheet">
@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="journeyTab">
                <div class="nav nav-tabs">
                    <button class="navLink active" data-bs-toggle="tab" data-bs-target="#journeyTab1" type="button"
                        aria-selected="true">
                        <div class="position-relative">
                            <div id="journeychart1" class="responseChart">
                            </div>
                            <strong class="chartScore">251K</strong>
                        </div>
                        <div class="">
                            <span><b>OVERALL JOURNEY</b> </span>
                        </div>
                    </button>
                    <button class="navLink" data-bs-toggle="tab" data-bs-target="#journeyTab2" type="button">
                        <div class="position-relative">
                            <div id="journeychart2" class="responseChart">
                            </div><strong class="chartScore text-info">25K</strong>
                        </div>
                        <div class="">
                            <span><b>DAY OF EMBRYO TRANSFER</b></span>
                        </div>
                    </button>
                    <button class="navLink" data-bs-toggle="tab" data-bs-target="#journeyTab3" type="button">
                        <div class="position-relative">
                            <div id="journeychart3" class="responseChart"></div><strong
                                class="chartScore text-primary">226K</strong>
                        </div>
                        <div>
                            <span><b>DAY OF OPU (OVUM PICKUP)</b></span>
                        </div>
                    </button>
                    <button class="navLink" data-bs-toggle="tab" data-bs-target="#journeyTab4" type="button">
                        <div class="position-relative">
                            <div id="journeychart4" class="responseChart">
                            </div><strong class="chartScore text-warning">226K</strong>
                        </div>
                        <div>
                            <span><b>NEW PATIENTS: FIRST VISIT</b></span>
                        </div>
                    </button>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="journeyTab1">
                        <div class="nav nav-tabs bg-transparent journeyinnerTab">
                            <button class="navLink d-block dataClick" data-div="overalljourneyman" data-bs-toggle="tab"
                                data-bs-target="#csJourney1" type="button">
                                <span class="d-block mb-2">Clinical Services</span>
                                <h6>421</h6>
                            </button>
                            <button class="navLink d-block dataClick" data-div="overalljourneyman" data-bs-toggle="tab"
                                data-bs-target="#commiJourney1" type="button">
                                <span class="d-block mb-2">Commitement</span>
                                <h6>624</h6>
                            </button>
                            <button class="navLink d-block dataClick" data-div="overalljourneyman" data-bs-toggle="tab"
                                data-bs-target="#porcessJourney1" type="button">
                                <span class="d-block mb-2">Process</span>
                                <h6>5.96K</h6>
                            </button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane py-5" id="csJourney1">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5 ">
                                            <a href="#crTb1" data-div="overallIner1" class="dataClick nav-link redBox"
                                                data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="#etTb1" data-div="overallIner1"
                                                class="dataClick nav-link clinicService mb-2 redBox" data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void();" data-div="overallIner1"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#pharmTb1" data-div="overallIner1"
                                                    class="dataClick nav-link pharmacy greenBox" data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#opuTb1" data-div="overallIner1"
                                                    class="dataClick nav-link ragistraion greenBox" data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner1"
                                                    class="dataClick nav-link discharge orangeBox disabled">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner1"
                                                    class="dataClick nav-link appointment redBox disabled">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="#naTb1" data-div="overallIner1"
                                                        class="dataClick nav-link nursingStaff orangeBox"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="#pathTb1" data-div="overallIner1"
                                                        class="dataClick nav-link pathology redBox" data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner1"
                                                    class="dataClick nav-link addmission orangeBox disabled">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="crTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none"> Care and Service</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="etTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none"> Embryo Transfer</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pharmTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none"> Pharmacy</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="opuTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none">OPU Care And Monitoring</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        158</span>
                                                    <span><b class="transform-none">Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="naTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Nursing Staff</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pathTb1">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Pathology</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="" id="overallIner1">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span>CSAT Score</span>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane py-5" id="commiJourney1">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner2"
                                                class="dataClick nav-link redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto  pt-3"><lottie-player
                                                            src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>

                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner2"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="#etaTb1" data-div="overallIner2"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner2"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">

                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner2"
                                                    class="dataClick nav-link ragistraion greenBox disabled">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner2"
                                                    class="dataClick nav-link discharge orangeBox disabled">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="#appTb1" data-div="overallIner2"
                                                    class="dataClick nav-link appointment redBox" data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner2"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner2"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner2"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="etaTb1">
                                            <div class="promotorTxt">
                                                <b class="text-uppercase">Embryo Transfer Appointment</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="text-uppercase">Answered:</b>
                                                        4515</span>
                                                    <span><b class="text-uppercase">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="appTb1">
                                            <div class="promotorTxt">
                                                <b class="text-uppercase">Appointment</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b>Answered:</b> 158</span>
                                                    <span><b>Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane py-5" id="porcessJourney1">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="#c&rTab" data-div="overallIner3"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto  pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="#clServiceTab" data-div="overallIner3"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="#ambryotransferTab" data-div="overallIner3"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#pharmacyTab" data-div="overallIner3"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">

                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner3"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#discTb1" data-div="overallIner3"
                                                    class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner3"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner3"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner3"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#admisTb1" data-div="overallIner3"
                                                    class="dataClick nav-link addmission orangeBox" data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="discTb1">
                                            <div class="promotorTxt">
                                                <b class="text-uppercase">Discharge</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b>Answered:</b> 158</span>
                                                    <span><b>Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="admisTb1">
                                            <div class="promotorTxt">
                                                <b class="text-uppercase">Admission</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b>Answered:</b> 63</span>
                                                    <span><b>Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner3">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment three"
                                                        aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row py-5" id="overalljourneyman">
                            <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                <div class="journeyhome nav-item ms-5">
                                    <a href="#c&rOverallTb1" data-div="overallJourneyIner"
                                        class="dataClick nav-link redBox" data-bs-toggle="tab">
                                        <div class="careService d-flex justify-content-center align-items-center">
                                            <div class="w-50 mx-auto  pt-3">
                                                <lottie-player src="images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;margin: auto;" loop=""
                                                    autoplay=""></lottie-player>
                                                <span>Care and Service</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nav-item ms-5">
                                    <a href="#clTabOverallTb1" data-div="overallJourneyIner"
                                        class="dataClick nav-link clinicService mb-2 redBox" data-bs-toggle="tab">
                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                            background="transparent" speed="1" style="width: 23px; height: 23px;"
                                            loop autoplay></lottie-player>
                                        <span>Embryo Transfer</span>
                                    </a>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <div class="nav-item">
                                        <a href="#ambryotransferOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link emboyeeTranfer orangeBox" data-bs-toggle="tab">
                                            <span>Embryo Transfer Appointment</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#pharmacyOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link pharmacy greenBox" data-bs-toggle="tab">

                                            <span>Pharmacy</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#opuOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link ragistraion greenBox" data-bs-toggle="tab">
                                            <span>OPU Care And Monitoring</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#dischargeOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                            <span>Discharge</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                    <div class="nav-item">
                                        <a href="#appointemntOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link appointment redBox" data-bs-toggle="tab">
                                            <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                background="transparent" speed="1"
                                                style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                            <span>Appointment</span>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div class="nav-item">
                                            <a href="#nursingOverallTb1" data-div="overallJourneyIner"
                                                class="dataClick nav-link nursingStaff orangeBox" data-bs-toggle="tab">
                                                <span>Nursing Staff</span>
                                            </a>
                                        </div>
                                        <div class="nav-item">
                                            <a href="#pathologyOverallTab1" data-div="overallJourneyIner"
                                                class="dataClick nav-link pathology redBox" data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Pathology</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#admissionOverallTb1" data-div="overallJourneyIner"
                                            class="dataClick nav-link addmission orangeBox" data-bs-toggle="tab">
                                            <span>Admission</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 tab-content">
                                <div class="tab-pane fade" id="c&rOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Care and Service</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="clTabOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none"> Embryo Transfer</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="ambryotransferOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Embryo Transfer Appointment</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 158</span>
                                            <span><b class="transform-none">Skipped:</b> 25</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pharmacist</td>
                                                    <td>4</td>
                                                    <td>36</td>
                                                    <td>118</td>
                                                    <td>158</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pharmacyOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Pharmacy</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="opuOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">OPU Care And Monitoring</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="dischargeOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Discharge</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="appointemntOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Appointment</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nursingOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Nursing Staff</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pathologyOverallTab1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Pathology</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="admissionOverallTb1">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Admission</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="" id="overallJourneyIner">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Overall Journey</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="overallscoreCsat">
                                                <span class="fw-semibold">CSAT Score</span>
                                                <span><b><i class="bi bi-star-fill"></i> 4.87</b></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="journeyTab2">
                        <div class="nav nav-tabs journeyinnerTab bg-transparent">
                            <button class="navLink dataClick" data-div="overalljourneyman1" data-bs-toggle="tab"
                                data-bs-target="#csJourney2" type="button">
                                <div>
                                    <span class="d-block mb-2">Clinical Services</span>
                                    <h6>421</h6>
                                </div>
                            </button>
                            <button class="navLink dataClick" data-div="overalljourneyman1" data-bs-toggle="tab"
                                data-bs-target="#commiJourney2" type="button">
                                <div>
                                    <span class="d-block mb-2">Commitment</span>
                                    <h6>624</h6>
                                </div>
                            </button>
                            <button class="navLink dataClick" data-div="overalljourneyman1" data-bs-toggle="tab"
                                data-bs-target="#porcessJourney2" type="button">
                                <div>
                                    <span class="d-block mb-2">Process</span>
                                    <h6>5.96K</h6>
                                </div>
                            </button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane" id="csJourney2">
                                <div class="row py-5">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner4"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="#etTb2" data-div="overallIner4"
                                                class="dataClick nav-link clinicService mb-2 redBox"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="#naTb2" data-div="overallIner4"
                                                        class="dataClick nav-link nursingStaff orangeBox"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner4"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner4"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">

                                        <div class="tab-pane fade" id="etTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none"> Embryo Transfer</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="naTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Nursing Staff</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        158</span>
                                                    <span><b class="transform-none">Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner4">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="commiJourney2">
                                <div class="row py-5">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="#c&rTransfer" data-div="overallIner5"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0)" data-div="overallIner5"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="#etaTb2" data-div="overallIner5"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox "
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0)" data-div="overallIner5"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner5"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner5"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner5"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner5"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner5"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner5"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="etaTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Embryo Transfer Appointment</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner5">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="porcessJourney2">
                                <div class="row py-5">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0)" data-div="overallIner6"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner6"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner6"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#pharmacyTransfer" data-div="overallIner6"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner6"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#discTb2" data-div="overallIner6"
                                                    class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner6"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner6"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner6"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner6"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="discTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Discharge</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner6">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row py-5" id="overalljourneyman1">
                            <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                <div class="journeyhome nav-item ms-5">
                                    <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                        class="dataClick nav-link redBox disabled" data-bs-toggle="tab">
                                        <div class="careService d-flex justify-content-center align-items-center">
                                            <div class="w-50 mx-auto  pt-3">
                                                <lottie-player src="images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;margin: auto;" loop=""
                                                    autoplay=""></lottie-player>
                                                <span>Care and Service</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nav-item ms-5">
                                    <a href="#clTabOverallTb2" data-div="overallJourneyIner2"
                                        class="dataClick nav-link clinicService mb-2 redBox" data-bs-toggle="tab">
                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                            background="transparent" speed="1" style="width: 23px; height: 23px;"
                                            loop autoplay></lottie-player>
                                        <span>Embryo Transfer</span>
                                    </a>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <div class="nav-item">
                                        <a href="#ambryotransferOverallTb2" data-div="overallJourneyIner2"
                                            class="dataClick nav-link emboyeeTranfer orangeBox" data-bs-toggle="tab">
                                            <span>Embryo Transfer Appointment</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                            class="dataClick nav-link pharmacy greenBox disabled" data-bs-toggle="tab">

                                            <span>Pharmacy</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                            class="dataClick nav-link ragistraion greenBox disabled">
                                            <span>OPU Care And Monitoring</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#dischargeOverallTb2" data-div="overallJourneyIner2"
                                            class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                            <span>Discharge</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                            class="dataClick nav-link appointment redBox disabled">
                                            <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                background="transparent" speed="1"
                                                style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                            <span>Appointment</span>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div class="nav-item">
                                            <a href="#nursingOverallTb2" data-div="overallJourneyIner2"
                                                class="dataClick nav-link nursingStaff orangeBox" data-bs-toggle="tab">
                                                <span>Nursing Staff</span>
                                            </a>
                                        </div>
                                        <div class="nav-item">
                                            <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                                class="dataClick nav-link pathology redBox disabled">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Pathology</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner2"
                                            class="dataClick nav-link addmission orangeBox disabled">
                                            <span>Admission</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 tab-content">
                                <div class="tab-pane fade" id="clTabOverallTb2">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Embryo Transfer</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="ambryotransferOverallTb2">
                                    <div class="promotorTxt">
                                        <b class="transform-none"> Embryo Transfer Appointment</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="dischargeOverallTb2">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Discharge</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 158</span>
                                            <span><b class="transform-none">Skipped:</b> 25</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pharmacist</td>
                                                    <td>4</td>
                                                    <td>36</td>
                                                    <td>118</td>
                                                    <td>158</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nursingOverallTb2">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Nursing Staff</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="" id="overallJourneyIner2">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Overall Journey</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="journeyTab3">
                        <div class="nav nav-tabs journeyinnerTab bg-transparent">
                            <button class="navLink dataClick" data-div="overalljourneyman2" data-bs-toggle="tab"
                                data-bs-target="#csJourney3" type="button">
                                <div>
                                    <span class="d-block mb-2">Clinical Services</span>
                                    <h6>421</h6>
                                </div>
                            </button>
                            <button class="navLink dataClick" data-div="overalljourneyman2" data-bs-toggle="tab"
                                data-bs-target="#porcessJourney3" type="button">
                                <div>
                                    <span class="d-block mb-2">Process</span>
                                    <h6>5.96K</h6>
                                </div>
                            </button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane py-5" id="csJourney3">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5 ">
                                            <a href="javascript:void(0);" data-div="overallIner7"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner7"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner7"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner7"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#opuTb2" data-div="overallIner7"
                                                    class="dataClick nav-link ragistraion greenBox"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner7"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner7"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner7"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner7"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner7"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="opuTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">OPU Care And Monitoring</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner7">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane py-5" id="porcessJourney3">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner8"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto  pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner8"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner8"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner8"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">

                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner8"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#discTb3" data-div="overallIner8"
                                                    class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner8"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner8"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner8"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#admisTb2" data-div="overallIner8"
                                                    class="dataClick nav-link addmission orangeBox"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="discTb3">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Discharge</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        158</span>
                                                    <span><b class="transform-none">Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="admisTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Admission</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner8">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row py-5" id="overalljourneyman2">
                            <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                <div class="journeyhome nav-item ms-5">
                                    <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                        class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                        <div class="careService d-flex justify-content-center align-items-center">
                                            <div class="w-50 mx-auto  pt-3">
                                                <lottie-player src="images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;margin: auto;" loop=""
                                                    autoplay=""></lottie-player>
                                                <span>Care and Service</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nav-item ms-5">
                                    <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                        class="dataClick nav-link clinicService mb-2 redBox disabled"
                                        data-bs-toggle="tab">
                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                            background="transparent" speed="1" style="width: 23px; height: 23px;"
                                            loop autoplay></lottie-player>
                                        <span>Embryo Transfer</span>
                                    </a>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                            class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                            data-bs-toggle="tab">
                                            <span>Embryo Transfer Appointment</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                            class="dataClick nav-link pharmacy greenBox disabled" data-bs-toggle="tab">

                                            <span>Pharmacy</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#opuOverallTb3" data-div="overallJourneyIner3"
                                            class="dataClick nav-link ragistraion greenBox" data-bs-toggle="tab">
                                            <span>OPU Care And Monitoring</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#dischargeOverallTb3" data-div="overallJourneyIner3"
                                            class="dataClick nav-link discharge orangeBox" data-bs-toggle="tab">
                                            <span>Discharge</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                            class="dataClick nav-link appointment redBox disabled">
                                            <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                background="transparent" speed="1"
                                                style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                            <span>Appointment</span>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div class="nav-item">
                                            <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                                class="dataClick nav-link nursingStaff orangeBox disabled">
                                                <span>Nursing Staff</span>
                                            </a>
                                        </div>
                                        <div class="nav-item">
                                            <a href="javascript:void(0);" data-div="overallJourneyIner3"
                                                class="dataClick nav-link pathology redBox disabled">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Pathology</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#admissionOverallTb3" data-div="overallJourneyIner3"
                                            class="dataClick nav-link addmission orangeBox" data-bs-toggle="tab">
                                            <span>Admission</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 tab-content">
                                <div class="tab-pane fade" id="opuOverallTb3">
                                    <div class="promotorTxt">
                                        <b class="transform-none">OPU Care And Monitoring</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="dischargeOverallTb3">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Discharge</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 158</span>
                                            <span><b class="transform-none">Skipped:</b> 25</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pharmacist</td>
                                                    <td>4</td>
                                                    <td>36</td>
                                                    <td>118</td>
                                                    <td>158</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="admissionOverallTb3">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Admission</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="" id="overallJourneyIner3">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Overall Journey</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="journeyTab4">
                        <div class="nav nav-tabs journeyinnerTab bg-transparent">
                            <button class="navLink dataClick" data-div="overalljourneyman3" data-bs-toggle="tab"
                                data-bs-target="#csJourney4" type="button">
                                <div>
                                    <span class="d-block mb-2">Clinical Services</span>
                                    <h6>421</h6>
                                </div>
                            </button>
                            <button class="navLink dataClick" data-div="overalljourneyman3" data-bs-toggle="tab"
                                data-bs-target="#commiJourney4" type="button">
                                <div>
                                    <span class="d-block mb-2">Commitment</span>
                                    <h6>624</h6>
                                </div>
                            </button>
                            <button class="navLink dataClick" data-div="overalljourneyman3" data-bs-toggle="tab"
                                data-bs-target="#porcessJourney4" type="button">
                                <div>
                                    <span class="d-block mb-2">Process</span>
                                    <h6>5.96K</h6>
                                </div>
                            </button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane py-5" id="csJourney4">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5 ">
                                            <a href="#crTb2" data-div="overallIner9"
                                                class="dataClick nav-link redBox" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0)" data-div="overallIner9"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0)" data-div="overallIner9"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#pharmTb2" data-div="overallIner9"
                                                    class="dataClick nav-link pharmacy greenBox" data-bs-toggle="tab">
                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner9"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner9"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner9"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner9"
                                                        class="dataClick nav-link nursingStaff orangeBox  disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="#pathTb2" data-div="overallIner9"
                                                        class="dataClick nav-link pathology redBox"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner9"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">

                                        <div class="tab-pane fade" id="crTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Care and Service</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        158</span>
                                                    <span><b class="transform-none">Skipped:</b> 25</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pharmacist</td>
                                                            <td>4</td>
                                                            <td>36</td>
                                                            <td>118</td>
                                                            <td>158</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pharmTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Pharmacy</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pathTb2">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Pathology</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner9">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane py-5" id="commiJourney4">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner10"
                                                class="dataClick nav-link redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto  pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner10"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner10"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner10"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">

                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner10"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner10"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="#appTb2" data-div="overallIner10"
                                                    class="dataClick nav-link appointment redBox" data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner10"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner10"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner10"
                                                    class="dataClick nav-link addmission orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">

                                        <div class="tab-pane fade" id="appTb2">
                                            <div class="promotorTxt">
                                                <b class="text-uppercase"> Appointment</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="text-uppercase">Answered:</b>
                                                        4515</span>
                                                    <span><b class="text-uppercase">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner10">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane py-5" id="porcessJourney4">
                                <div class="row">
                                    <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                        <div class="journeyhome nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner11"
                                                class="dataClick nav-link active redBox disabled" data-bs-toggle="tab">
                                                <div class="careService d-flex justify-content-center align-items-center">
                                                    <div class="w-50 mx-auto  pt-3">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;margin: auto;" loop
                                                            autoplay></lottie-player>
                                                        <span>Care and Service</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="nav-item ms-5">
                                            <a href="javascript:void(0);" data-div="overallIner11"
                                                class="dataClick nav-link clinicService mb-2 redBox disabled"
                                                data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Embryo Transfer</span>
                                            </a>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner11"
                                                    class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Embryo Transfer Appointment</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner11"
                                                    class="dataClick nav-link pharmacy greenBox disabled"
                                                    data-bs-toggle="tab">

                                                    <span>Pharmacy</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner11"
                                                    class="dataClick nav-link ragistraion greenBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>OPU Care And Monitoring</span>
                                                </a>
                                            </div>
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner11"
                                                    class="dataClick nav-link discharge orangeBox disabled"
                                                    data-bs-toggle="tab">
                                                    <span>Discharge</span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                            <div class="nav-item">
                                                <a href="javascript:void(0);" data-div="overallIner11"
                                                    class="dataClick nav-link appointment redBox disabled"
                                                    data-bs-toggle="tab">
                                                    <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                        background="transparent" speed="1"
                                                        style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                    <span>Appointment</span>
                                                </a>
                                            </div>

                                            <div class="d-flex flex-column gap-2">
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner11"
                                                        class="dataClick nav-link nursingStaff orangeBox disabled"
                                                        data-bs-toggle="tab">
                                                        <span>Nursing Staff</span>
                                                    </a>
                                                </div>
                                                <div class="nav-item">
                                                    <a href="javascript:void(0);" data-div="overallIner11"
                                                        class="dataClick nav-link pathology redBox disabled"
                                                        data-bs-toggle="tab">
                                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                            background="transparent" speed="1"
                                                            style="width: 23px; height: 23px;" loop
                                                            autoplay></lottie-player>
                                                        <span>Pathology</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-item">
                                                <a href="#admisTb3" data-div="overallIner11"
                                                    class="dataClick nav-link addmission orangeBox"
                                                    data-bs-toggle="tab">
                                                    <span>Admission</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 tab-content">
                                        <div class="tab-pane fade" id="admisTb3">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Admission</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        63</span>
                                                    <span><b class="transform-none">Skipped:</b> 15</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Pro</td>
                                                            <td>2</td>
                                                            <td>20</td>
                                                            <td>78</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="" id="overallIner11">
                                            <div class="promotorTxt">
                                                <b class="transform-none">Overall Journey</b>
                                                <div class="answeredtext">
                                                    <span class="me-3"><b class="transform-none">Answered:</b>
                                                        4515</span>
                                                    <span><b class="transform-none">Skipped:</b> 4515</span>
                                                </div>
                                                <div class="progress-stacked overflow-visible">
                                                    <div class="progress" role="progressbar" aria-label="Segment one"
                                                        aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 75%">
                                                        <div class="progress-bar  bg-success">75%</div>
                                                    </div>
                                                    <div class="progress" role="progressbar" aria-label="Segment two"
                                                        aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                        style="width: 10%">
                                                        <div class="progress-bar bg-warning"></div>
                                                    </div>
                                                    <div class="progress" role="progressbar"
                                                        aria-label="Segment three" aria-valuenow="20"
                                                        aria-valuemin="0" aria-valuemax="100" style="width: 15%">
                                                        <div class="progress-bar bg-danger"></div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start pt-1 pb-5">
                                                    <div
                                                        class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                        <span>YES</span>
                                                        <span>NO</span>
                                                        <span>NEEDS IMPROVEMENT</span>
                                                        <span>NOT APPLICABLE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive overalljourneyTable">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Touch Points</th>
                                                            <th class="detractorClr">Detractor</th>
                                                            <th class="passiveClr">Passive</th>
                                                            <th class="promotorClr">Promotor</th>
                                                            <th class="overallallClr">Overall</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="detractorclr">
                                                            <td class="text-black text-start">Doctor</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr class="passiveclr">
                                                            <td align="start" class="text-start text-black">Front Desk
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">OT Sister
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pathologist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">Pharmacist
                                                            </td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td align="start" class="text-start text-black">PRO</td>
                                                            <td>2%</td>
                                                            <td>20%</td>
                                                            <td>78%</td>
                                                            <td>2%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row py-5" id="overalljourneyman3">
                            <div class="col-md-6 d-block nav nav-tabs journeyFilterTab bg-transparent">
                                <div class="journeyhome nav-item ms-5">
                                    <a href="#c&rOverallTb4" data-div="overallJourneyIner4"
                                        class="dataClick nav-link redBox" data-bs-toggle="tab">
                                        <div class="careService d-flex justify-content-center align-items-center">
                                            <div class="w-50 mx-auto  pt-3">
                                                <lottie-player src="images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;margin: auto;" loop=""
                                                    autoplay=""></lottie-player>
                                                <span>Care and Service</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="nav-item ms-5">
                                    <a href="javascript:void(0);" data-div="overallJourneyIner4"
                                        class="dataClick nav-link clinicService mb-2 redBox disabled"
                                        data-bs-toggle="tab">
                                        <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                            background="transparent" speed="1" style="width: 23px; height: 23px;"
                                            loop autoplay></lottie-player>
                                        <span>Embryo Transfer</span>
                                    </a>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner4"
                                            class="dataClick nav-link emboyeeTranfer orangeBox disabled"
                                            data-bs-toggle="tab">
                                            <span>Embryo Transfer Appointment</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#pharmacyOverallTb4" data-div="overallJourneyIner4"
                                            class="dataClick nav-link pharmacy greenBox" data-bs-toggle="tab">

                                            <span>Pharmacy</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner4"
                                            class="dataClick nav-link ragistraion greenBox disabled">
                                            <span>OPU Care And Monitoring</span>
                                        </a>
                                    </div>
                                    <div class="nav-item">
                                        <a href="javascript:void(0);" data-div="overallJourneyIner4"
                                            class="dataClick nav-link discharge orangeBox disabled">
                                            <span>Discharge</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                                    <div class="nav-item">
                                        <a href="#appointemntOverallTb4" data-div="overallJourneyIner4"
                                            class="dataClick nav-link appointment redBox" data-bs-toggle="tab">
                                            <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                background="transparent" speed="1"
                                                style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                            <span>Appointment</span>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div class="nav-item">
                                            <a href="javascript:void(0);" data-div="overallJourneyIner4"
                                                class="dataClick nav-link nursingStaff orangeBox disabled">
                                                <span>Nursing Staff</span>
                                            </a>
                                        </div>
                                        <div class="nav-item">
                                            <a href="#pathologyOverallTab4" data-div="overallJourneyIner4"
                                                class="dataClick nav-link pathology redBox" data-bs-toggle="tab">
                                                <lottie-player src="{{ asset('images/ExclamationMark.json') }}"
                                                    background="transparent" speed="1"
                                                    style="width: 23px; height: 23px;" loop autoplay></lottie-player>
                                                <span>Pathology</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="nav-item">
                                        <a href="#admissionOverallTb4" data-div="overallJourneyIner4"
                                            class="dataClick nav-link addmission orangeBox" data-bs-toggle="tab">
                                            <span>Admission</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 tab-content">
                                <div class="tab-pane fade" id="c&rOverallTb4">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Care and Service</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pharmacyOverallTb4">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Pharmacy</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="appointemntOverallTb4">
                                    <div class="promotorTxt">
                                        <b class="transform-none"> Appointment</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pathologyOverallTab4">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Pathology</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 158</span>
                                            <span><b class="transform-none">Skipped:</b> 25</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pharmacist</td>
                                                    <td>4</td>
                                                    <td>36</td>
                                                    <td>118</td>
                                                    <td>158</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="admissionOverallTb4">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Admission</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 63</span>
                                            <span><b class="transform-none">Skipped:</b> 15</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Pro</td>
                                                    <td>2</td>
                                                    <td>20</td>
                                                    <td>78</td>
                                                    <td>2</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="" id="overallJourneyIner4">
                                    <div class="promotorTxt">
                                        <b class="transform-none">Overall Journey</b>
                                        <div class="answeredtext">
                                            <span class="me-3"><b class="transform-none">Answered:</b> 4515</span>
                                            <span><b class="transform-none">Skipped:</b> 4515</span>
                                        </div>
                                        <div class="progress-stacked overflow-visible">
                                            <div class="progress" role="progressbar" aria-label="Segment one"
                                                aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 75%">
                                                <div class="progress-bar  bg-success">75%</div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment two"
                                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 10%">
                                                <div class="progress-bar bg-warning"></div>
                                            </div>
                                            <div class="progress" role="progressbar" aria-label="Segment three"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 15%">
                                                <div class="progress-bar bg-danger"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-start pt-1 pb-5">
                                            <div
                                                class="customLegend d-flex justify-content-between gap-4 align-items-center">
                                                <span>YES</span>
                                                <span>NO</span>
                                                <span>NEEDS IMPROVEMENT</span>
                                                <span>NOT APPLICABLE</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive overalljourneyTable">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th class="text-start">Touch Points</th>
                                                    <th class="detractorClr">Detractor</th>
                                                    <th class="passiveClr">Passive</th>
                                                    <th class="promotorClr">Promotor</th>
                                                    <th class="overallallClr">Overall</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="detractorclr">
                                                    <td class="text-black text-start">Doctor</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr class="passiveclr">
                                                    <td align="start" class="text-start text-black">Front Desk
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">OT Sister
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pathologist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">Pharmacist
                                                    </td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                                <tr>
                                                    <td align="start" class="text-start text-black">PRO</td>
                                                    <td>2%</td>
                                                    <td>20%</td>
                                                    <td>78%</td>
                                                    <td>2%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
