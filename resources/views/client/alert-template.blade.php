@extends('layouts.survey-app')

@section('content')
    <div class="container">

        @livewire('survey.survey-sidebar')

        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')

            <div class="cardBox d-flex justify-content-between align-items-center surveylistFilter mb-3 border-0">
                <h3 class="fs-6 mb-0">Alert Templates</h3>

                <div class="templatefilters d-flex align-items-center gap-2">

                    <button type="button" class="btn orangeBtn justify-content-center" onclick="openCreate()">
                        Create
                    </button>

                </div>
            </div>



            <div class="cardBox mb-3">

                <div class="d-flex align-items-center justify-content-between mb-3">

                    <h5 class="fs-6 mb-0 fw-semibold text-capitalize">
                        Alert Template
                    </h5>

                    <div class="tableFilter surveyForm d-flex align-items-center gap-2">

                        <input type="text" class="form-control" placeholder="Search templates..." id="search">

                        <select class="form-select" id="channelFilter">
                            <option value="">All Channels</option>
                            <option value="SMS">SMS</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Email">Email</option>
                        </select>
                        {{-- <button type="button" class="btn orangeBtn" onclick="openCreate()">
                            Filter
                        </button> --}}
                    </div>
                </div>




                <div class="table-responsive tableDivBox">

                    <table class="table align-middle mb-0" id="templateTable">
                        <thead>
                            <tr>
                                <th class="text-start text-nowrap">Template Name</th>
                                <th class="text-start text-nowrap">Channel</th>
                                <th class="text-start text-nowrap">Priority</th>
                                <th class="text-start text-nowrap">Status</th>
                                <th class="text-start text-nowrap">Usage</th>
                                <th class="text-start text-nowrap">Last Modified</th>
                                <th class="text-start text-nowrap">Actions</th>
                            </tr>
                        </thead>

                        @include('client.partials.table')

                    </table>

                    {{ $templates->links() }}

                </div>
            </div>
        </div>



        <div class="modal fade" id="templateModal">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-body">

                        <div class="d-flex justify-content-between mb-4">

                            <h5 class="fs-5 mb-0" id="modalTitle">
                                Create Template
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                        </div>



                        <div class="surveyForm">

                            <input type="hidden" id="templateId">


                            <div class="mb-3">
                                <label class="form-label">Template Name</label>

                                <input type="text" id="templateName" class="form-control">
                            </div>



                            <div class="mb-3">
                                <label class="form-label">Template Content</label>

                                <div id="templateContentEditor" style="height:150px;"></div>
                            </div>



                            <div class="mb-3">

                                <label class="form-label">Channel</label>

                                <div class="d-flex gap-2">

                                    <button type="button" class="btn btn-sm btn-outline-secondary channel-btn"
                                        data-channel="SMS">
                                        SMS
                                    </button>

                                    <button type="button" class="btn btn-sm btn-outline-secondary channel-btn"
                                        data-channel="WhatsApp">
                                        WhatsApp
                                    </button>

                                    <button type="button" class="btn btn-sm btn-outline-secondary channel-btn"
                                        data-channel="Email">
                                        Email
                                    </button>

                                </div>

                            </div>



                            <div class="mb-3">

                                <label class="form-label">Priority</label>

                                <select id="templatePriority" class="form-select">

                                    <option value="">Select</option>
                                    <option value="High">High</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Low">Low</option>

                                </select>

                            </div>



                            <div class="mb-3">

                                <label class="form-label">Status</label>

                                <select id="templateStatus" class="form-select">

                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>

                                </select>

                            </div>



                            <button type="button" onclick="saveTemplate()" class="btn orangeBtn">
                                Save
                            </button>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
        <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            let quill = new Quill('#templateContentEditor', {
                theme: 'snow'
            })


            function openCreate() {

                $('#modalTitle').text('Create Template')

                $('#templateId').val('')
                $('#templateName').val('')
                $('#templatePriority').val('')
                $('#templateStatus').val('')

                quill.setText('')

                $('.channel-btn').removeClass('btn-secondary').addClass('btn-outline-secondary')

                $('#templateModal').modal('show')

            }



            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('channel-btn')) {

                    e.target.classList.toggle('btn-secondary')
                    e.target.classList.toggle('btn-outline-secondary')

                }

            })



            function saveTemplate() {

                let channels = []

                document.querySelectorAll('.channel-btn.btn-secondary').forEach(btn => {
                    channels.push(btn.dataset.channel)
                })


                let id = $('#templateId').val()

                let url = id ?
                    "/alert-templates/update/" + id :
                    "/alert-templates/store"


                $.ajax({

                    url: url,
                    type: "POST",

                    data: {
                        _token: "{{ csrf_token() }}",
                        name: $('#templateName').val(),
                        priority: $('#templatePriority').val(),
                        status: $('#templateStatus').val(),
                        channels: channels,
                        content: quill.root.innerHTML
                    },

                    success: function() {
                        location.reload()
                    }

                })

            }



            function editTemplate(id) {

                $.get("/alert-templates/" + id, function(data) {

                    $('#modalTitle').text('Edit Template')

                    $('#templateId').val(data.id)
                    $('#templateName').val(data.name)
                    $('#templatePriority').val(data.priority)
                    $('#templateStatus').val(data.status)

                    quill.root.innerHTML = data.content

                    $('.channel-btn')
                        .removeClass('btn-secondary')
                        .addClass('btn-outline-secondary')

                    let channels = data.channels

                    if (typeof channels === 'string') {
                        channels = channels.split(',')
                    }

                    channels.forEach(ch => {
                        $('.channel-btn[data-channel="' + ch + '"]')
                            .removeClass('btn-outline-secondary')
                            .addClass('btn-secondary')
                    })

                    const modal = new bootstrap.Modal(document.getElementById('templateModal'))
                    modal.show()

                })

            }



            function viewTemplate(id) {

                editTemplate(id)

                $('#templateName').prop('disabled', true)
                $('#templatePriority').prop('disabled', true)
                $('#templateStatus').prop('disabled', true)

            }



            function deleteTemplate(id) {

                if (!confirm('Delete this template?')) return

                $.ajax({

                    url: "/alert-templates/delete/" + id,
                    type: "DELETE",

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function() {
                        location.reload()
                    }

                })

            }

            function loadTemplates() {

                let search = $('#search').val()
                let channel = $('#channelFilter').val()

                $.get("{{ route('alert.templates.filter') }}", {
                    search: search,
                    channel: channel
                }, function(data) {

                    $('#templateTable tbody').replaceWith(data)

                })

            }


            $(function() {

                $('#search').on('keyup', function() {
                    loadTemplates()
                })

                $('#channelFilter').on('change', function() {
                    loadTemplates()
                })

            })
        </script>
    @endsection
