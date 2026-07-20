@extends('master.back')

@section('styles')
<style>
	input[type="radio"],
	input[type="checkbox"] {
		cursor: pointer;
		outline-style: none;
		position: relative;
		-webkit-appearance: none;
		height: 20px;
		width: 20px;
		margin-bottom: -0.25em;
		margin-right: 5px;
		vertical-align: top;
	}

	input[type="checkbox"] {
		background-color: #fff;
		border: 1px solid #d1d1d1;
		border-radius: 4px;
		color: #484848;
		-webkit-border-radius: 4px;
		-moz-border-radius: 4px;
	}

	input[type="radio"] {
		background-color: #fff;
		border: 1px solid #d1d1d1;
		border-radius: 50px;
		color: #484848;
		outline-style: none;
		-webkit-border-radius: 50px;
		-moz-border-radius: 50px;
	}


	input[type="checkbox"]:checked:after,
	input[type="radio"]:checked:after {
	background: #4a8cff;
	border: solid 1px #4a8cff;
	color: #ffffff;
	font-weight: bold;
	position: absolute;
	text-align: center;
	/* top: -1px;
	right: -1px; */
	width: 100%;
	height: 100%;

	}

	input[type="checkbox"]:checked:after {
		border-radius: 4px;
		content: "\2713";
		font-size: 1.5em;
		line-height: .8;
	}

	input[type="radio"]:checked:after {
		border-radius: 50px;
		content: "lens";
		font-size: 0.34em;
		line-height: 2.3;
	}

	input[type="radio"]:disabled,
	input[type="checkbox"]:disabled {
		background: #F2F6F9;
		border: solid 1px #e8e8e8;
		pointer-events: none;
	}

	input[type="radio"]:disabled:checked:after,
	input[type="checkbox"]:disabled:checked:after {
		color: #cdd3d9;
		background: #f2f6f9;
		border: solid 1px #e8e8e8;
	}

	.Checkbox-parent {
	border-top: solid 1px #e8e8e8;
	margin-top: 16px;
	padding-top: 16px;
	height: 40px;
	}

	.Checkbox-child {
	margin-bottom: 8px;
	margin-top: 15px;
	}

	ul {
	list-style: none;
	}
	
	.Checkbox-child li {
	margin-bottom: 15px;
	}

	/* Accordion */

	.Accordion:after {
		content: '\002B';
		color: #4f5766;
		font-weight: bold;
		float: right;
		margin-left: 5px;
	}

	.Accordion--active:after {
		content: "\2212";
		color: #4f5766;
	}

	.Accordion-panel {
		background-color: white;
		max-height: 0;
		overflow: hidden;
		transition: max-height 0.2s ease-out;
	}

	.Accordion-panel:last-of-type {
	border-bottom: solid 1px #e8e8e8;
	padding-bottom: 10px;
	}
</style>
@endsection

@section('content')

<div class="container-fluid">

	<!-- Code Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class=" mb-0 bc-title"><b>{{ __('Update Coupon') }}</b> </h3>
                <a class="btn btn-primary btn-sm" href="{{route('back.code.index')}}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
                </div>
        </div>
    </div>

	<!-- Form -->
	<div class="row">

		<div class="col-xl-12 col-lg-12 col-md-12">

			<div class="card o-hidden border-0 shadow-lg">
				<div class="card-body ">
					<!-- Nested Row within Card Body -->
					<div class="row justify-content-center">
						<div class="col-lg-12">
                            <form class="admin-form" action="{{ route('back.code.update',$code->id) }}"
                                method="POST" enctype="multipart/form-data">

                                @csrf

                                @method('PUT')

                                @include('alerts.alerts')

                                <div class="form-group">
                                    <label for="title">{{ __('Title') }} *</label>
                                    <input type="text" name="title" class="form-control" id="title"
                                        placeholder="{{ __('Enter Title') }}" value="{{ $code->title }}" >
                                </div>

                                <div class="form-group">
                                    <label for="code">{{ __('Code') }} *</label>
                                    <input type="text" name="code_name" class="form-control" id="code"
                                        placeholder="{{ __('Enter Code') }}" value="{{ $code->code_name }}" >
                                </div>

                                <div class="form-group">
                                    <label for="no_of_times_per_user">{{ __('Limit per User') }}</label>
                                    <input type="number" name="no_of_times_per_user" class="form-control" id="no_of_times_per_user"
                                        placeholder="{{ __('Enter Limit per User') }}" value="{{ old('no_of_times_per_user')??$code->no_of_times_per_user }}" min="0" >
                                </div>

                                <div class="form-group">
                                    <label for="coupon_limit">{{ __('Coupon Limit') }}</label>
                                    <input type="number" name="coupon_limit" class="form-control" id="coupon_limit"
                                        placeholder="{{ __('Enter Number Of Times') }}" value="{{ old('coupon_limit')??$code->coupon_limit }}" min="0" >
                                </div>

                                
                                <div class="form-group">
                                    <label for="discount">{{ __('Discount') }}
                                        *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <select name="type" class="form-control">
                                                    <option value="percentage" {{$code->type == 'percentage' ? 'selected' : ''}}>{{__('Percentage')}} (%)</option>
                                                    <option value="amount" {{$code->type == 'amount' ? 'selected' : ''}}>{{__('Amount')}} ({{ PriceHelper::adminCurrency() }})</option>
                                                </select>
                                            </span>
                                        </div>
                                        <input type="number" id="discount"
                                            name="discount" class="form-control"
                                            placeholder="{{ __('Enter Discount') }}"
                                            min="0" step="0.1"
                                            value="{{ $code->type == 'amount' ? round($code->discount / $curr->value,2) : $code->discount }}" >
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="up_to">{{ __('Up to') }} *</label>
                                    <input type="number" name="up_to" class="form-control" id="up_to"
                                        placeholder="{{ __('Enter Up to') }}" value="{{ old('up_to')??$code->up_to }}" min="0" >
                                </div>

                                <div class="form-group">
                                    <label for="min_cart_amt">{{ __('Minimum Cart Amount') }} *</label>
                                    <input type="number" name="min_cart_amt" class="form-control" id="min_cart_amt"
                                        placeholder="{{ __('Enter Minimume Cart Amount') }}" value="{{ old('min_cart_amt')??$code->min_cart_amt }}" min="0" >
                                </div>

                                <div class="form-group">
                                    <label for="start_at">{{ __('Start from') }}</label>
                                    <input type="datetime-local" name="start_at" class="form-control" id="start_at"
                                        placeholder="{{ __('Enter Start From') }}" value="{{ old('start_at')??($code->start_at)?date('Y-m-d\TH:i', strtotime($code->start_at)):''??$code->start_at??date('Y-m-d\TH:i') }}" >
                                </div>

                                <div class="form-group">
                                    <label for="expired_at">{{ __('Expired at') }}</label>
                                    <input type="datetime-local" name="expired_at" class="form-control" id="expired_at"
                                        placeholder="{{ __('Enter End Date') }}" value="{{ old('expired_at')??($code->expired_at)?date('Y-m-d\TH:i', strtotime($code->expired_at)):'' }}" >
                                </div>

                                @php
                                    $condition = json_decode($code->additional_condition);
                                @endphp

                                <!-- Condiations -->

                                <div class="form-group">
                                    <div class="category">
                                        <div class="Checkbox-parent Accordion">
                                            <input  class="material-icons" type="checkbox" id="categories" @if(!empty($condition) && in_array('categories', $condition)) checked @endif) />
                                            <label>Categories</label>
                                        </div>
                                        <div class="Accordion-panel">
                                            <ul class="Checkbox-child">
                                                @foreach($categories as $category)
                                                    <li>
                                                        <input class="material-icons" type="checkbox" name="categories[]" value="{{ $category->id }}" id="category_{{ $category->id }}" @if($code->items()->where('category_id', $category->id)->count() >= $category->items->count()) checked @endif />
                                                            <label for="category_{{ $category->id }}">{{ $category->name }}</label>
                                                        </input>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="subCategory">
                                        <div class="Checkbox-parent Accordion">
                                            <input class="material-icons" type="checkbox" @if(!empty($condition) && in_array('subCategories', $condition)) checked @endif/>
                                                <label>Sub Category</label>
                                            </input>
                                        </div>
                                        <div class="Accordion-panel">
                                            <ul class="Checkbox-child">
                                                @foreach($subCategories as $subCategory)
                                                    <li>
                                                        <input class="material-icons" type="checkbox" name="subCategories[]" value="{{ $subCategory->id }}" id="subCategory_{{ $subCategory->id }}" @if($code->items()->where('subcategory_id', $subCategory->id)->count() >= $subCategory->items->count()  && $subCategory->items->count() > 0) checked @endif />
                                                            <label for="subCategory_{{ $subCategory->id }}">{{ $subCategory->name }}</label>
                                                        </input>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="chieldCategory">
                                        <div class="Checkbox-parent Accordion">
                                            <input class="material-icons" type="checkbox" @if(!empty($condition) && in_array('chieldCategories', $condition)) checked @endif/>
                                                <label>Chield Category</label>
                                            </input>
                                        </div>
                                        <div class="Accordion-panel">
                                            <ul class="Checkbox-child">
                                                @foreach($chieldCategories as $chieldCategory)
                                                    <li>
                                                        <input class="material-icons" type="checkbox" name="chieldCategories[]" value="{{ $chieldCategory->id }}" id="chieldCategory_{{ $chieldCategory->id }}" @if($code->items()->where('childcategory_id', $chieldCategory->id)->count() >= $chieldCategory->items->count() && $chieldCategory->items->count() > 0) checked @endif />
                                                            <label for="chieldCategory_{{ $chieldCategory->id }}">{{ $chieldCategory->name }}</label>
                                                        </input>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="products">
                                        <div class="Checkbox-parent Accordion">
                                            <input class="material-icons" type="checkbox"  @if(!empty($condition) && in_array('products', $condition)) checked @endif/>
                                                <label>Products</label>
                                            </input>
                                        </div>
                                        <div class="Accordion-panel">
                                            <div class="row Checkbox-child">
                                                <div class="col-8">
                                                    <textarea name="products" class="form-control" id="" rows="5" placeholder="Enter items sku (Ex.: WINE-Z214, ZGR4587, SE454E)">@if(!empty($code->other_info) && array_key_exists('products', json_decode($code->other_info, true))){{ json_decode($code->other_info, true)['products'] }}@endif</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- End Condiations -->

                                <div class="form-group">
                                    <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
                                </div>


                                <div>
                            </form>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

</div>

@endsection

@section('scripts')
<script>
	$(".Checkbox-parent input").on('click',function(){
  var _parent=$(this);
  var nextli=$(this).parent().next().children().children();
  
  if(_parent.prop('checked')){
     console.log('Checkbox-parent checked');
     nextli.each(function(){
       $(this).children().prop('checked',true);
     });
    
  }
  else{
    console.log('Checkbox-parent un checked');
     nextli.each(function(){
       $(this).children().prop('checked',false);
     });
  
  }
});

$(".Checkbox-child input").on('click',function(){
  
  var ths=$(this);
  var parentinput=ths.closest('div').prev().children();
  var sibblingsli=ths.closest('ul').find('li');
  
  if(ths.prop('checked')){
    console.log('Checkbox-child checked');
    parentinput.prop('checked',true);
  }
  else{
    console.log('Checkbox-child unchecked');
       var status=true;
     sibblingsli.each(function(){
       console.log('sibb');
       if($(this).children().prop('checked')) status=false;
     });
       if(status) parentinput.prop('checked',false);
  }
});

// show hide accordion

var acc = document.getElementsByClassName("Accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("Accordion--active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight){
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>
@endsection
