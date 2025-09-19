<div>
    @if ($survey->type === 'excel')
        <div class="dashboardMain" style="padding-top:120px">
            <div class="container-fluid">
                <div class="cardBox mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="fs-6 fw-bold m-0">Survey Type</h3>
                        <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-info me-2" wire:click="downloadFile">
                                Download File
                            </button>
                            <button type="button" class="btn btn-sm btn-success" wire:click="importFile">
                                Import File
                            </button>
                        </div>
                    </div>
                    @if ($showImportModal)
                        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Import File</h5>
                                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="file" wire:model="file" class="form-control">
                                        @error('file')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            wire:click="closeModal">Close</button>
                                        <button type="button" class="btn btn-primary"
                                            wire:click="uploadFile">Upload</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="px-md-2">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table bordered-table">
                                <thead>
                                    <tr>
                                        <th class="text-center border">S no.</th>
                                        <th class="text-center border">Name</th>
                                        <th class="text-center border">Number of Records</th>
                                        <th class="text-center border">Number of Records Imported</th>
                                        <th class="text-center border">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($importLogs) && $importLogs->count() > 0)
                                        @foreach ($importLogs as $data)
                                            <tr>
                                                <td class="text-center border">{{ $loop->iteration }}</td>
                                                <td class="text-center border">{{ $data->file }}</td>
                                                <td class="text-center border">{{ $data->no_of_records }}</td>
                                                <td class="text-center border">{{ $data->no_of_records_imported }}</td>
                                                <td>
                                                    <button class="btn btn-sm"
                                                        style="background-color:#25109c; color:white; border:none;"
                                                        wire:click="downloadExcel({{ $data->tp }})">
                                                        <i class="fas fa-download"></i> Download
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-center border">No data found</td>
                                        </tr>
                                    @endif

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
