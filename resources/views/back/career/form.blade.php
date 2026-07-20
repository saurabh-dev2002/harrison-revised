@php
    $title = old('title')??$opening->title??"";
    $description = old('description')??$opening->description??"";
    $skills = old('skills')??(isset($opening))?json_decode($opening->skills, true):[]??[];
    $start = old('start')??(isset($opening) && $opening->start)?$opening->start->format('Y-m-d\TH:i'):date('Y-m-d\TH:i')??date('Y-m-d\TH:i');
    $end = old('end')??$opening->end??"";
    $sort_order = old('sort_order')??$opening->sort_order??0;
    $is_on_accept_application = old('is_on_accept_application')??$opening->is_on_accept_application??0;
    $status = old('status')??$opening->status??1;

    $action = (isset($opening))?route('back.career.update', $opening->id):route('back.career.store');
    
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($opening))   
        @method('PUT')
    @endif

    @include('alerts.alerts')

    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="title" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}">
    </div>

    <div class="form-group">
        <label for="description">{{ __('Description') }}</label>
        <textarea name="description" class="form-control" id="description" placeholder="{{ __('Enter Description') }}">{{ $description }}</textarea>
    </div>

    <div class="form-group">
        <label>{{ __('Key Responsibilities') }}</label>
    </div>
    
    <div id="skills-section">
        <div class="d-flex">

            <div class="flex-grow-1">
                <div class="form-group">
                    <input type="text" class="form-control"
                        name="skills[]"
                        placeholder="{{ __('Key Responsibility') }}" value="">
                    </div>
            </div>
            <div class="flex-btn">
                <button type="button" class="btn btn-success add-skill" data-text="{{ __('Key Responsibility') }}"> <i class="fa fa-plus"></i> </button>
            </div>
        </div>

        @foreach($skills as $skill)
            <div class="d-flex">
                <div class="flex-grow-1">
                    <div class="form-group">
                        <input type="text" class="form-control"
                            name="skills[]"
                            placeholder="" value="{{ $skill }}">
                    </div>
                </div>
                <div class="flex-btn">
                    <button type="button"
                        class="btn btn-danger remove-skill">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
            </div>
        @endforeach

    </div>

    <br>

    <!-- <div class="form-group">
        <label for="start">{{ __('Start At') }}</label>
        <input type="datetime-local" name="start" class="form-control" id="start" placeholder="{{ __('Enter Start date') }}"
            value="{{ $start }}">
    </div>

    <div class="form-group">
        <label for="end">{{ __('Expire At') }}</label>
        <input type="datetime-local" name="end" class="form-control" id="end" placeholder="{{ __('Enter Expire date') }}"
            value="{{ $end }}">
    </div> -->

    <div class="form-group">
        <label for="is_on_accept_application">{{ __('Accept application?') }} *</label>
        <select name="is_on_accept_application" class="form-control">
            <option value="0" @if($is_on_accept_application=='0') selected @endif>No</option>
            <option value="1" @if($is_on_accept_application=='1') selected @endif>Yes</option>
        </select>
    </div>

    <div class="form-group">
        <label for="sort_order">{{ __('Sort Order') }}</label>
        <input type="sort_order" name="sort_order" class="form-control" id="sort_order" placeholder="{{ __('Enter Subject') }}"
            value="{{ $sort_order }}">
    </div>

    <div class="form-group">
        <label for="status">{{ __('Status') }} *</label>
        <select name="status" class="form-control" id="status">
            <option value="1" @if($status=='1') selected @endif>Publish</option>
            <option value="0" @if($status=='0') selected @endif>Draft</option>
        </select>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
    </div>

</form>