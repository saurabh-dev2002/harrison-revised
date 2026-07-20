@foreach($subVariations as $data)
<tr>

    <td>
        {{ $data->variation->name  }}
    </td>
    <td>
        {{ $data->name  }}
    </td>
    <td>

        <div class="dropdown">
            <button class="btn btn-{{  $data->status == 1 ? 'success' : 'danger'  }} ">
                {{ $data->status == 1 ? __('Active') : __('InActive')  }}
            </button>
        </div>
        </div>
    </td>
    <td>
        <div class="action-list">
            <a class="btn btn-secondary btn-sm "
                href="{{ route('back.sub-variations.edit',$data->id) }}">
                <i class="fas fa-edit"></i>
            </a>
            <a class="btn btn-danger btn-sm " data-toggle="modal"
                data-target="#confirm-delete" href="javascript:;"
                data-href="{{ route('back.sub-variations.destroy',$data->id) }}">
                <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </td>
</tr>
@endforeach