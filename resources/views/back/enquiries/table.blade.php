    @php
    use Illuminate\Support\Str;
    @endphp
    @foreach($enquiries as $data)
    <tr>
        <td>
            {{ $data->name }}
        </td>
        <td>
            {{ $data->email }}
        </td>
        <td>
            {{ $data->mobile }}
        </td>
        <td>
            {{ $data->city }}
        </td>
        <td>
            {{ $data->address }}
        </td>


        <td>
            <a href="#" data-toggle="modal" data-target="#messageModal{{ $data->id }}">
                {{ Str::limit($data->message, 50) }} <!-- Show first 50 characters -->
            </a>

            <!-- Modal -->
            <div class="modal fade" id="messageModal{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel{{ $data->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Full Message from {{ $data->name }}</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p>{{ $data->message }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </td>


        <td>
            <div class="action-list">
                <a class="btn btn-danger btn-sm " data-toggle="modal"
                    data-target="#confirm-delete" href="javascript:;"
                    data-href="{{ route('admin.enquiries.delete',$data->id) }}">
                    <i class="fas fa-trash-alt"></i>
                </a>
            </div>
        </td>
    </tr>
    @endforeach