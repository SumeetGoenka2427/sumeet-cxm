<tbody>

    @foreach ($templates as $template)
        <tr>

            <td>
                <div class="fs-7 fw-medium text-black">
                    {{ $template->name }}
                </div>
            </td>

            <td>
                @php
                    $channels = is_array($template->channels)
                        ? $template->channels
                        : json_decode($template->channels, true);
                @endphp

                @foreach ($channels ?? [] as $channel)
                    <span class="channel">{{ $channel }}</span>
                @endforeach
            </td>

            <td>
                {{ $template->priority }}
            </td>

            <td>
                <span class="{{ $template->status == 1 ? 'badge-resolved' : 'badge-urgent' }}">
                    {{ config('constants.status')[$template->status] ?? '-' }}
                </span>
            </td>

            <td>
                {{ $template->usages?->count() ?? 0 }}
            </td>

            <td>
                {{ $template->updated_at?->diffForHumans() }}
            </td>

            <td>

                <div class="dropdown actionDropdown">

                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>

                    <ul class="dropdown-menu">

                        <li>
                            <button class="dropdown-item" onclick="viewTemplate({{ $template->id }})">
                                <i class="fas fa-eye me-1"></i> View
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item" onclick="editTemplate({{ $template->id }})">
                                <i class="far fa-edit me-1"></i> Edit
                            </button>
                        </li>

                        <li>
                            <a href="#" onclick="deleteTemplate({{ $template->id }})"
                                class="dropdown-item text-danger">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </a>
                        </li>

                    </ul>

                </div>

            </td>

        </tr>
    @endforeach

</tbody>
