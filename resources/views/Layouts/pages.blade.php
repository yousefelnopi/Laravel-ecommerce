@extends('Layouts.master')

@section('banar')
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>@yield('banar-name' , 'Timeless Style & Elegance')</p>
						<h1>@yield('page-name' , 'Souq-Com')</h1>
					</div>
				</div>
			</div>
		</div>
	</div>
    @endsection
