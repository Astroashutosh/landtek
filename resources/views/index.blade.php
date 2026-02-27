@extends('layout.app')
@section('content')
 @include('layout.navbar')
<style>
	.e-n-tabs-content > div {
    display: none;
}

.e-n-tabs-content > div.active-tab {
    display: flex;
}

.e-n-tab-title {
    cursor: pointer;
}

.e-n-tab-title.active-tab {
    background: #000;
    color: #fff;
}
</style>

  @php
    $hero = cms_section('home','hero');
    // echo $hero;
@endphp

			<div class="elementor-element elementor-element-60f89fe elementor-hidden-mobile home e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="60f89fe" data-element_type="container" id="home"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-e566065 elementor-widget__width-initial elementor-widget-mobile__width-inherit elementor-widget elementor-widget-heading"
						data-id="e566065" data-element_type="widget" data-widget_type="heading.default">
						<h2 class="elementor-heading-title elementor-size-default">{{$hero['title'] ?? ''}}</h2>
					</div>
					<div class="elementor-element elementor-element-6b5c188 elementor-widget elementor-widget-text-editor"
						data-id="6b5c188" data-element_type="widget" data-widget_type="text-editor.default">
						<p>{{$hero['subtitle'] ?? ''}}</p>
					</div>
					<div class="elementor-element elementor-element-27ad922 elementor-widget elementor-widget-spacer"
						data-id="27ad922" data-element_type="widget" data-widget_type="spacer.default">
						<div class="elementor-spacer">
							<div class="elementor-spacer-inner"></div>
						</div>
					</div>
					<div class="elementor-element elementor-element-83bfc0e elementor-widget elementor-widget-text-editor"
						data-id="83bfc0e" data-element_type="widget" data-widget_type="text-editor.default">
						<div class="heroHomePrequalCard_heroPrequalHeadline__smrio "><b>{!! $hero['description'] ?? '' !!}</b>
						</div>
						{{-- <div>
							<div class="heroHomePrequalCard_heroPrequalHeadline__smrio ">
								<div class="heroHomePrequalCard_heroPrequalCardText__53QPm">Check your rate. It won’t
									impact your credit score.</div>
							</div>
						</div> --}}
					</div>
					<div class="elementor-element elementor-element-cfefc8c e-grid e-con-full elementor-hidden-mobile wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="cfefc8c" data-element_type="container">

@php
$headerCards = cms_section('home','cards','Hero cards');
@endphp
						
@if(!empty($headerCards['items']))

@foreach($headerCards['items'] as $item)





<div class="elementor-element elementor-element-524a2e4 ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
							data-id="524a2e4" data-element_type="widget"
							data-widget_type="elementskit-icon-box.default">
							<div class="ekit-wid-con"> <!-- link opening -->
								<!-- end link opening -->

								<div
									class="elementskit-infobox text-left text-left icon-top-align elementor-animation-   ">
									<div class="elementskit-box-header elementor-animation-">
										<div class="elementskit-info-box-icon  ">
											{{-- <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
												viewBox="0 0 48 48" fill="none">
												<path
													d="M7.32422 13.4539L26.9228 13.4539V18.0262L7.32422 18.0261V13.4539Z"
													fill="#FF8377"></path>
												<path d="M34.4865 13.4539L39.3299 13.4539V18.0261H34.4865V13.4539Z"
													fill="#FF8377"></path>
												<path
													d="M32.6319 29.0103C32.106 29.5433 31.572 30.0817 30.9922 30.6634L33.2475 32.9644C35.026 31.2326 36.1759 30.1072 37.2367 29.0103L32.6319 29.0103Z"
													fill="#E4EBEB"></path>
												<path fill-rule="evenodd" clip-rule="evenodd"
													d="M27.043 34.5948C27.6873 33.9565 28.2695 33.3789 28.8042 32.8473L30.9902 35.1629C30.4961 35.6447 29.9643 36.1637 29.3897 36.7257C29.1478 36.9623 28.9853 37.3102 28.8841 37.5655C28.783 37.8208 28.8191 38.9027 28.8191 38.9027C28.7732 41.0358 27.0068 42.7277 24.8738 42.6819C22.7408 42.636 21.0488 40.8696 21.0947 38.7366C21.1405 36.6035 22.9069 34.9116 25.0399 34.9574L26.1633 34.9816C26.5796 34.9906 26.8996 34.7369 27.043 34.5948ZM25.0223 40.4422C25.8949 40.4422 26.6024 39.7348 26.6024 38.8621C26.6024 37.9895 25.8949 37.2821 25.0223 37.2821C24.1496 37.2821 23.4422 37.9895 23.4422 38.8621C23.4422 39.7348 24.1496 40.4422 25.0223 40.4422Z"
													fill="#E4EBEB"></path>
												<path
													d="M29.3901 36.7257L29.9145 37.2619H29.9145L29.3901 36.7257ZM28.8845 37.5655L29.5818 37.8417L29.5818 37.8417L28.8845 37.5655ZM26.1636 34.9816L26.1475 35.7314L26.1636 34.9816ZM27.0434 34.5948L26.5156 34.062L27.0434 34.5948ZM28.8194 38.9027L29.5693 38.9189L29.5697 38.8983L29.569 38.8777L28.8194 38.9027ZM24.8742 42.6819L24.8903 41.932L24.8742 42.6819ZM21.095 38.7366L21.8449 38.7527L21.095 38.7366ZM25.0403 34.9575L25.0564 34.2076L25.0403 34.9575ZM29.3482 33.3644C29.642 33.0723 29.6433 32.5975 29.3513 32.3037C29.0593 32.01 28.5844 32.0086 28.2906 32.3007L29.3482 33.3644ZM32.8796 32.2769C32.5727 32.5551 32.5495 33.0294 32.8277 33.3363C33.1059 33.6432 33.5802 33.6664 33.8871 33.3882L32.8796 32.2769ZM31.5012 35.7175C31.7978 35.4284 31.8039 34.9535 31.5148 34.6569C31.2256 34.3603 30.7508 34.3542 30.4542 34.6434L31.5012 35.7175ZM30.7527 29.8435C30.4429 30.1183 30.4145 30.5924 30.6893 30.9022C30.9642 31.2121 31.4382 31.2405 31.7481 30.9656L30.7527 29.8435ZM32.8256 30.0098C33.1355 29.735 33.1639 29.2609 32.889 28.9511C32.6141 28.6412 32.1401 28.6128 31.8302 28.8877L32.8256 30.0098ZM39.33 10.2674H40.08H39.33ZM39.33 28.0714H38.58H39.33ZM37.9504 29.457V30.207V29.457ZM8.70376 29.457V28.707V29.457ZM7.32422 28.0714H8.07422H7.32422ZM7.32422 18.0263H6.57422H7.32422ZM7.32422 10.2674H6.57422H7.32422ZM8.70376 8.88185V9.63185H8.70376L8.70376 8.88185ZM26.7563 9.63184C27.1705 9.63184 27.5063 9.29605 27.5063 8.88184C27.5063 8.46762 27.1705 8.13184 26.7563 8.13184V9.63184ZM34.7577 8.13185C34.3435 8.13185 34.0077 8.46764 34.0077 8.88185C34.0077 9.29606 34.3435 9.63185 34.7577 9.63185V8.13185ZM32.4377 28.707C32.0235 28.707 31.6877 29.0427 31.6877 29.457C31.6877 29.8712 32.0235 30.207 32.4377 30.207V28.707ZM19.8979 30.207C20.3121 30.207 20.6479 29.8712 20.6479 29.457C20.6479 29.0427 20.3121 28.707 19.8979 28.707V30.207ZM26.7563 14.2041C27.1705 14.2041 27.5063 13.8683 27.5063 13.4541C27.5063 13.0399 27.1705 12.7041 26.7563 12.7041V14.2041ZM34.7577 12.7041C34.3435 12.7041 34.0077 13.0399 34.0077 13.4541C34.0077 13.8683 34.3435 14.2041 34.7577 14.2041V12.7041ZM34.7577 17.2763C34.3435 17.2763 34.0077 17.6121 34.0077 18.0263C34.0077 18.4406 34.3435 18.7763 34.7577 18.7763V17.2763ZM10.7534 22.9916C10.3392 22.9916 10.0034 23.3274 10.0034 23.7416C10.0034 24.1559 10.3392 24.4916 10.7534 24.4916V22.9916ZM14.2214 24.4916C14.6357 24.4916 14.9714 24.1559 14.9714 23.7416C14.9714 23.3274 14.6357 22.9916 14.2214 22.9916V24.4916ZM17.0394 22.9916C16.6252 22.9916 16.2894 23.3274 16.2894 23.7416C16.2894 24.1559 16.6252 24.4916 17.0394 24.4916V22.9916ZM18.2952 24.4916C18.7094 24.4916 19.0452 24.1559 19.0452 23.7416C19.0452 23.3274 18.7094 22.9916 18.2952 22.9916V24.4916ZM26.7563 18.7763C27.1705 18.7763 27.5063 18.4405 27.5063 18.0263C27.5063 17.6121 27.1705 17.2763 26.7563 17.2763V18.7763ZM23.5042 22.0149L24.0621 21.5137L23.5061 20.8947L22.9479 21.5118L23.5042 22.0149ZM23.7076 27.1175L24.2792 26.6319L23.7076 27.1175ZM32.4687 36.5568L31.9231 37.0715L32.4687 36.5568ZM32.94 37.4163L32.2322 37.6642V37.6642L32.94 37.4163ZM35.7627 34.944L35.7486 35.6938L35.7627 34.944ZM34.8992 34.5221L34.3503 35.0332L34.8992 34.5221ZM32.9512 38.755L32.2033 38.6999L32.2018 38.7204L32.2014 38.741L32.9512 38.755ZM36.7412 42.6899L36.7272 43.4397L36.7412 42.6899ZM40.6761 38.8999L41.4259 38.9139L40.6761 38.8999ZM36.8861 34.965L36.9001 34.2152L36.8861 34.965ZM28.8657 36.1895C28.5037 36.5435 28.2942 37.0192 28.1872 37.2893L29.5818 37.8417C29.6253 37.7318 29.6772 37.6147 29.7382 37.5063C29.8006 37.3954 29.8612 37.3141 29.9145 37.2619L28.8657 36.1895ZM26.1475 35.7314C26.8714 35.747 27.3798 35.3173 27.5712 35.1276L26.5156 34.062C26.4798 34.0975 26.4215 34.1465 26.3527 34.1832C26.2856 34.219 26.2286 34.2328 26.1797 34.2318L26.1475 35.7314ZM28.0696 38.8866C28.0326 40.6055 26.6092 41.969 24.8903 41.932L24.858 43.4317C27.4052 43.4865 29.5145 41.466 29.5693 38.9189L28.0696 38.8866ZM24.8903 41.932C23.1714 41.8951 21.8079 40.4716 21.8449 38.7527L20.3452 38.7205C20.2904 41.2676 22.3109 43.3769 24.858 43.4317L24.8903 41.932ZM21.8449 38.7527C21.8818 37.0338 23.3053 35.6703 25.0242 35.7073L25.0564 34.2076C22.5093 34.1529 20.4 36.1733 20.3452 38.7205L21.8449 38.7527ZM28.1872 37.2893C28.1147 37.4723 28.094 37.6959 28.084 37.8231C28.0713 37.9843 28.066 38.1621 28.0641 38.3209C28.0622 38.4815 28.0636 38.6324 28.0655 38.7425C28.0664 38.7978 28.0675 38.8434 28.0683 38.8754C28.0688 38.8914 28.0691 38.9041 28.0694 38.913C28.0695 38.9174 28.0696 38.9209 28.0697 38.9234C28.0698 38.9246 28.0698 38.9256 28.0698 38.9263C28.0698 38.9267 28.0698 38.927 28.0698 38.9272C28.0698 38.9273 28.0699 38.9274 28.0699 38.9275C28.0699 38.9276 28.0699 38.9276 28.0699 38.9276C28.0699 38.9277 28.0699 38.9277 28.8194 38.9027C29.569 38.8777 29.569 38.8778 29.569 38.8778C29.569 38.8778 29.569 38.8778 29.569 38.8778C29.569 38.8779 29.569 38.8779 29.569 38.8778C29.569 38.8778 29.569 38.8777 29.569 38.8776C29.569 38.8772 29.569 38.8767 29.569 38.8759C29.5689 38.8742 29.5688 38.8716 29.5687 38.868C29.5685 38.8609 29.5682 38.8501 29.5678 38.8361C29.5671 38.808 29.5661 38.767 29.5653 38.7169C29.5636 38.6161 29.5623 38.4806 29.564 38.3388C29.5657 38.1952 29.5704 38.0547 29.5793 37.9412C29.591 37.7937 29.6037 37.7864 29.5818 37.8417L28.1872 37.2893ZM26.1797 34.2318L25.0564 34.2076L25.0242 35.7073L26.1475 35.7314L26.1797 34.2318ZM27.5712 35.1276C28.2217 34.4832 28.809 33.9005 29.3482 33.3644L28.2906 32.3007C27.7522 32.836 27.1656 33.4181 26.5156 34.062L27.5712 35.1276ZM36.612 28.8931L32.8796 32.2769L33.8871 33.3882L37.6195 30.0044L36.612 28.8931ZM30.4542 34.6434C29.9125 35.1714 29.5124 35.5571 28.8657 36.1895L29.9145 37.2619C30.5626 36.6281 30.9508 36.254 31.5012 35.7175L30.4542 34.6434ZM31.7481 30.9656L32.8256 30.0098L31.8302 28.8877L30.7527 29.8435L31.7481 30.9656ZM25.933 38.8817C25.9222 39.3844 25.5059 39.7832 25.0032 39.7724L24.971 41.272C26.3019 41.3006 27.4041 40.2449 27.4327 38.914L25.933 38.8817ZM25.0032 39.7724C24.5005 39.7615 24.1018 39.3453 24.1126 38.8426L22.6129 38.8103C22.5843 40.1412 23.64 41.2434 24.971 41.272L25.0032 39.7724ZM24.1126 38.8426C24.1234 38.3399 24.5397 37.9411 25.0424 37.9519L25.0746 36.4523C23.7437 36.4236 22.6416 37.4794 22.6129 38.8103L24.1126 38.8426ZM25.0424 37.9519C25.5451 37.9627 25.9438 38.379 25.933 38.8817L27.4327 38.914C27.4613 37.583 26.4056 36.4809 25.0746 36.4523L25.0424 37.9519ZM37.9504 9.63185C38.295 9.63185 38.58 9.91332 38.58 10.2674H40.08C40.08 9.09102 39.1296 8.13185 37.9504 8.13185V9.63185ZM38.58 10.2674V13.4541H40.08V10.2674H38.58ZM38.58 13.4541V18.0263H40.08V13.4541H38.58ZM38.58 18.0263V28.0714H40.08V18.0263H38.58ZM38.58 28.0714C38.58 28.4255 38.295 28.707 37.9504 28.707V30.207C39.1296 30.207 40.08 29.2478 40.08 28.0714H38.58ZM8.70376 28.707C8.35913 28.707 8.07422 28.4255 8.07422 28.0714H6.57422C6.57422 29.2478 7.52459 30.207 8.70376 30.207V28.707ZM8.07422 28.0714L8.07422 18.0263H6.57422L6.57422 28.0714H8.07422ZM8.07422 18.0263L8.07422 13.4541H6.57422L6.57422 18.0263H8.07422ZM8.07422 13.4541L8.07422 10.2674H6.57422L6.57422 13.4541H8.07422ZM8.07422 10.2674C8.07422 9.91332 8.35913 9.63185 8.70376 9.63185V8.13185C7.52459 8.13185 6.57422 9.09103 6.57422 10.2674H8.07422ZM8.70376 9.63185L26.7563 9.63184V8.13184L8.70376 8.13185L8.70376 9.63185ZM34.7577 9.63185L37.9504 9.63185V8.13185L34.7577 8.13185V9.63185ZM37.9504 28.707H32.4377V30.207H37.9504V28.707ZM19.8979 28.707H8.70376V30.207H19.8979V28.707ZM7.32422 14.2041L26.7563 14.2041V12.7041L7.32422 12.7041L7.32422 14.2041ZM34.7577 14.2041H39.33V12.7041H34.7577V14.2041ZM39.33 17.2763H34.7577V18.7763H39.33V17.2763ZM10.7534 24.4916H14.2214V22.9916H10.7534V24.4916ZM17.0394 24.4916H18.2952V22.9916H17.0394V24.4916ZM22.9479 21.5118C22.5043 22.0023 21.9942 22.8576 21.8752 23.9367C21.7529 25.0461 22.0523 26.3276 23.1361 27.6031L24.2792 26.6319C23.4511 25.6573 23.291 24.7828 23.3662 24.1011C23.4447 23.3892 23.7888 22.8182 24.0604 22.518L22.9479 21.5118ZM23.1361 27.6031C25.2014 30.034 26.7907 31.6313 31.9231 37.0715L33.0142 36.0422C27.8541 30.5725 26.311 29.0234 24.2792 26.6319L23.1361 27.6031ZM31.9231 37.0715C31.9743 37.1257 32.0316 37.2094 32.0894 37.3228C32.146 37.4336 32.1931 37.5526 32.2322 37.6642L33.6479 37.1684C33.5519 36.8942 33.3617 36.4104 33.0142 36.0422L31.9231 37.0715ZM35.7768 34.1941C35.7279 34.1932 35.6715 34.1771 35.6059 34.1386C35.5386 34.0991 35.4824 34.0478 35.448 34.0109L34.3503 35.0332C34.534 35.2304 35.0247 35.6803 35.7486 35.6938L35.7768 34.1941ZM32.2014 38.741C32.1536 41.2883 34.1799 43.392 36.7272 43.4397L36.7553 41.94C35.0363 41.9078 33.6689 40.4881 33.7011 38.7691L32.2014 38.741ZM36.7272 43.4397C39.2745 43.4875 41.3782 41.4612 41.4259 38.9139L39.9262 38.8858C39.894 40.6048 38.4743 41.9722 36.7553 41.94L36.7272 43.4397ZM41.4259 38.9139C41.4737 36.3666 39.4474 34.2629 36.9001 34.2152L36.872 35.7149C38.591 35.7471 39.9584 37.1668 39.9262 38.8858L41.4259 38.9139ZM32.2322 37.6642C32.2125 37.6081 32.2249 37.6159 32.2306 37.7637C32.235 37.8775 32.234 38.018 32.23 38.1616C32.226 38.3033 32.2193 38.4387 32.2135 38.5393C32.2106 38.5894 32.208 38.6303 32.2061 38.6583C32.2052 38.6724 32.2045 38.6831 32.204 38.6902C32.2037 38.6938 32.2035 38.6964 32.2034 38.698C32.2033 38.6988 32.2033 38.6994 32.2033 38.6997C32.2033 38.6999 32.2033 38.7 32.2033 38.7C32.2033 38.7 32.2033 38.7 32.2033 38.7C32.2033 38.7 32.2033 38.7 32.2033 38.7C32.2033 38.6999 32.2033 38.6999 32.9512 38.755C33.6992 38.8102 33.6992 38.8101 33.6992 38.8101C33.6992 38.8101 33.6992 38.81 33.6992 38.81C33.6992 38.8099 33.6992 38.8098 33.6992 38.8097C33.6993 38.8094 33.6993 38.8092 33.6993 38.8088C33.6994 38.8081 33.6994 38.8071 33.6995 38.8059C33.6997 38.8034 33.6999 38.7999 33.7003 38.7955C33.7009 38.7866 33.7018 38.774 33.7028 38.758C33.705 38.726 33.7078 38.6805 33.711 38.6253C33.7173 38.5154 33.7248 38.3647 33.7294 38.204C33.7339 38.0454 33.7358 37.8674 33.7295 37.7059C33.7246 37.5784 33.7129 37.3541 33.6479 37.1684L32.2322 37.6642ZM35.7486 35.6938L36.872 35.7149L36.9001 34.2152L35.7768 34.1941L35.7486 35.6938ZM35.448 34.0109C30.2502 28.4296 29.2798 27.3222 24.0621 21.5137L22.9462 22.5161C28.1643 28.3251 29.1425 29.4412 34.3503 35.0332L35.448 34.0109ZM37.7038 38.8818C37.693 39.3845 37.2767 39.7833 36.774 39.7725L36.7417 41.2721C38.0727 41.3007 39.1748 40.245 39.2034 38.9141L37.7038 38.8818ZM36.774 39.7725C36.2713 39.7616 35.8725 39.3454 35.8834 38.8427L34.3837 38.8104C34.3551 40.1413 35.4108 41.2435 36.7417 41.2721L36.774 39.7725ZM35.8834 38.8427C35.8942 38.34 36.3104 37.9412 36.8132 37.952L36.8454 36.4524C35.5145 36.4237 34.4123 37.4795 34.3837 38.8104L35.8834 38.8427ZM36.8132 37.952C37.3159 37.9628 37.7146 38.3791 37.7038 38.8818L39.2034 38.9141C39.2321 37.5831 38.1763 36.481 36.8454 36.4524L36.8132 37.952ZM26.7563 17.2763L7.32422 17.2763L7.32422 18.7763L26.7563 18.7763V17.2763Z"
													fill="#113B5E"></path>
												<path d="M30.7764 27.1708V4.30957" stroke="#113B5E" stroke-width="1.5"
													stroke-linecap="round" stroke-dasharray="3 3"></path>
												<circle cx="31.1433" cy="32.7298" r="0.531901"
													transform="rotate(-9.58828 31.1433 32.7298)" fill="#113B5E">
												</circle>
											</svg> --}}
   @if(!empty($item['icon']))
                        {!! $item['icon'] !!}
                    @elseif(!empty($item['bg_class']))
                        <img src="{{ $item['bg_class'] }}" 
                             alt="{{ $item['title'] ?? '' }}"
                             style="max-width:60px;">
                    @endif



										</div>
									</div>
									<div class="box-body">
										<h3 class="elementskit-info-box-title">
									 {{ $item['title'] ?? '' }} </h3>
										<p>                    {{ $item['description'] ?? '' }}

										</p>
                @if(!empty($item['link']))

										<div class="box-footer disable_hover_button">

											<div class="btn-wraper">
												<a class="elementskit-btn whitespace--normal"
													href="connect-to-us/index.html">
													                            {{ $item['link'] }}
 </a>
											</div>
										</div>
                @endif

									</div>


								</div>
							</div>
						</div>


@endforeach

@endif


						
					</div>
					<div class="elementor-element elementor-element-be03ffe elementor-align-center elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
						data-id="be03ffe" data-element_type="widget" data-widget_type="icon-list.default">
						<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
								<span class="elementor-icon-list-icon">
									<svg aria-hidden="true" class="e-font-icon-svg e-fas-lock" viewBox="0 0 448 512"
										xmlns="http://www.w3.org/2000/svg">
										<path
											d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z">
										</path>
									</svg> </span>
								<span class="elementor-icon-list-text">Privacy &amp; Security Protection </span>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-e41c6af elementor-hidden-desktop elementor-hidden-tablet e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="e41c6af" data-element_type="container"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-b82f0f2 elementor-widget__width-initial elementor-widget-mobile__width-inherit elementor-widget elementor-widget-heading"
						data-id="b82f0f2" data-element_type="widget" data-widget_type="heading.default">
						<h2 class="elementor-heading-title elementor-size-default"> {{ $hero['title'] }}</h2>
					</div>
					<div class="elementor-element elementor-element-2172def elementor-widget elementor-widget-text-editor"
						data-id="2172def" data-element_type="widget" data-widget_type="text-editor.default">
						<p>{{ $hero['subtitle'] }}</p>
					</div>
					<div class="elementor-element elementor-element-3367e2c elementor-widget elementor-widget-spacer"
						data-id="3367e2c" data-element_type="widget" data-widget_type="spacer.default">
						<div class="elementor-spacer">
							<div class="elementor-spacer-inner"></div>
						</div>
					</div>
					<div class="elementor-element elementor-element-39e1221 elementor-widget elementor-widget-text-editor"
						data-id="39e1221" data-element_type="widget" data-widget_type="text-editor.default">
						<div class="heroHomePrequalCard_heroPrequalHeadline__smrio ">{!! $hero['description'] !!}
						</div>
						{{-- <div>
							<div class="heroHomePrequalCard_heroPrequalHeadline__smrio ">
								<div class="heroHomePrequalCard_heroPrequalCardText__53QPm">Check your rate. It won’t
									impact your credit score.</div>
							</div>
						</div> --}}
					</div>
					<div class="elementor-element elementor-element-5f08a86 elementor-align-center elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
						data-id="5f08a86" data-element_type="widget" data-widget_type="icon-list.default">
						<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
								<span class="elementor-icon-list-icon">
									<svg aria-hidden="true" class="e-font-icon-svg e-fas-lock" viewBox="0 0 448 512"
										xmlns="http://www.w3.org/2000/svg">
										<path
											d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z">
										</path>
									</svg> </span>
								<span class="elementor-icon-list-text">Privacy &amp; Security Protection </span>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-c448812 e-grid e-con-full elementor-hidden-desktop elementor-hidden-tablet wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
				data-id="c448812" data-element_type="container"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				
				@if(!empty($headerCards['items']))

@foreach($headerCards['items'] as $item)
				<div class="elementor-element elementor-element-6615a5a ekit-equal-height-disable elementor-widget elementor-widget-elementskit-icon-box"
					data-id="6615a5a" data-element_type="widget" data-widget_type="elementskit-icon-box.default">
					<div class="ekit-wid-con"> <!-- link opening -->
						<!-- end link opening -->

						<div class="elementskit-infobox text-left text-left icon-top-align elementor-animation-   ">
							<div class="elementskit-box-header elementor-animation-">
								<div class="elementskit-info-box-icon  ">
								    @if(!empty($item['icon']))
                        {!! $item['icon'] !!}
                    @elseif(!empty($item['bg_class']))
                        <img src="{{ $item['bg_class'] }}" 
                             alt="{{ $item['title'] ?? '' }}"
                             style="max-width:60px;">
                    @endif

								</div>
							</div>
							<div class="box-body">
								<h3 class="elementskit-info-box-title">
									 {{ $item['title'] ?? '' }} </h3>
								<p> {{ $item['description'] ?? '' }}
								</p>
								   @if(!empty($item['link']))
								<div class="box-footer disable_hover_button">
									<div class="btn-wraper">
										<a class="elementskit-btn whitespace--normal" href="connect-to-us/index.html">
											 {{ $item['link'] }} </a>
									</div>
								</div>
								   @endif
							</div>


						</div>
					</div>
				</div>
				@endforeach

@endif
			</div>

	@php
$about = cms_section('home','text','About');
@endphp
			<div class="elementor-element elementor-element-57f3abb e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="57f3abb" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-3f8fcb3 elementor-widget elementor-widget-heading"
						data-id="3f8fcb3" data-element_type="widget" data-widget_type="heading.default">
						<div class="elementor-heading-title elementor-size-default">{!! $about['content'] !!}</div>
					</div>
				</div>
			</div>
		
{{-- @php
$loanTabs = cms_section('home','loan_tabs');
$tabs = $loanTabs['tabs'] ?? [];
@endphp --}}
@php
$loanTabs = cms_section('home','loan_tabs');
$tabs = $loanTabs['tabs'] ?? [];
@endphp

<div class="elementor-element elementor-element-53a4037 loans e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
    data-id="53a4037" data-element_type="container" id="loans"
    data-settings='{"background_background":"classic"}'>

    <div class="e-con-inner">
        <div class="elementor-element e-active active-tab elementor-element-214ee24 e-n-tabs-mobile elementor-widget elementor-widget-n-tabs"
            data-id="214ee24"
            data-widget_type="nested-tabs.default">

            <div class="e-n-tabs">

                {{-- ================= TAB HEADINGS ================= --}}
                <div class="e-n-tabs-heading" role="tablist">

                    @foreach($tabs as $index => $tab)
                    <button
                        id="e-n-tab-title-{{ $index }}"
                        class="e-n-tab-title elementor-animation-shrink {{ $loop->first ? 'active-tab' : '' }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        data-tab-index="{{ $index + 1 }}"
                        role="tab">

                        <span class="e-n-tab-title-text">
                            {{ $tab['button_text'] ?? 'Tab' }}
                        </span>
                    </button>
                    @endforeach

                </div>

                {{-- ================= TAB CONTENT ================= --}}
                <div class="e-n-tabs-content">

                    @foreach($tabs as $index => $tab)

                    <div role="tabpanel"
                        data-tab-index="{{ $index + 1 }}"
                        class="{{ $loop->first ? 'e-active' : '' }} elementor-element elementor-element-6b76d12 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child">

                        {{-- LEFT IMAGE (same structure) --}}
                        <div class="elementor-element elementor-element-3e12ff0 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child">

                            <div class="elementor-element elementor-element-bfce282 elementor-widget elementor-widget-image">
                                @if(!empty($tab['image']))
                                <img src="{{ $tab['image'] }}"
                                     class="attachment-large size-large"
                                     alt="">
                                @endif
                            </div>

                        </div>

                        {{-- RIGHT CONTENT (same structure) --}}
                        <div class="elementor-element elementor-element-df41dec e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child">

                            <div class="elementor-element elementor-element-9d83670 elementor-widget elementor-widget-heading">
                                <h2 class="elementor-heading-title elementor-size-default">
                                    {{ $tab['tab_title'] ?? '' }}
                                </h2>
                            </div>

                            <div class="elementor-element elementor-element-04d2c3b elementor-widget elementor-widget-text-editor">
                                {!! $tab['description'] ?? '' !!}
                            </div>

                            <div class="elementor-element elementor-element-a71cc9c elementor-widget elementor-widget-button">
                                <a class="elementor-button elementor-button-link elementor-size-sm"
                                   href="{{ $tab['button_link'] ?? '#' }}">
                                    <span class="elementor-button-content-wrapper">
                                        <span class="elementor-button-text">
                                            {{ $tab['button_link'] ?? 'Get In Touch' }}
                                        </span>
                                    </span>
                                </a>
                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>
        </div>
    </div>
</div>
			<div class="elementor-element elementor-element-ae04ce6 pro e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="ae04ce6" data-element_type="container" id="pro">
				{{-- <div class="e-con-inner">
					<div class="elementor-element elementor-element-22b0924 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="22b0924" data-element_type="container">
						<div class="elementor-element elementor-element-a99570c elementor-hidden-desktop elementor-hidden-tablet elementor-widget elementor-widget-heading"
							data-id="a99570c" data-element_type="widget" data-widget_type="heading.default">
							<h2 class="elementor-heading-title elementor-size-default">How a personal loan with Lending
								Club works</h2>
						</div>
						<div class="elementor-element elementor-element-3e42c76 elementor-arrows-position-inside elementor-pagination-position-outside elementor-widget elementor-widget-image-carousel"
							data-id="3e42c76" data-element_type="widget"
							data-settings="{&quot;slides_to_show&quot;:&quot;1&quot;,&quot;effect&quot;:&quot;fade&quot;,&quot;speed&quot;:2500,&quot;navigation&quot;:&quot;both&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;pause_on_interaction&quot;:&quot;yes&quot;,&quot;autoplay_speed&quot;:5000,&quot;infinite&quot;:&quot;yes&quot;}"
							data-widget_type="image-carousel.default">
							<div class="elementor-image-carousel-wrapper swiper" role="region"
								aria-roledescription="carousel" aria-label="Image Carousel" dir="ltr">
								<div class="elementor-image-carousel swiper-wrapper" aria-live="off">
									<div class="swiper-slide" role="group" aria-roledescription="slide"
										aria-label="1 of 3">
										<figure class="swiper-slide-inner"><img decoding="async"
												class="swiper-slide-image"
												src="{{ asset('assets/wp-content/uploads/2025/12/imgi_40_PL_Module1__60K.png') }}"
												alt="imgi_40_PL_Module1__60K" /></figure>
									</div>
									<div class="swiper-slide" role="group" aria-roledescription="slide"
										aria-label="2 of 3">
										<figure class="swiper-slide-inner"><img decoding="async"
												class="swiper-slide-image"
												src="{{ asset('assets/wp-content/uploads/2025/12/imgi_41_PL_Module_Pg02.png') }}"
												alt="imgi_41_PL_Module_Pg02" /></figure>
									</div>
									<div class="swiper-slide" role="group" aria-roledescription="slide"
										aria-label="3 of 3">
										<figure class="swiper-slide-inner"><img decoding="async"
												class="swiper-slide-image"
												src="{{ asset('assets/wp-content/uploads/2025/12/imgi_42_PL_Module_Pg03.png') }}"
												alt="imgi_42_PL_Module_Pg03" /></figure>
									</div>
								</div>
								<div class="elementor-swiper-button elementor-swiper-button-prev" role="button"
									tabindex="0">
									<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-left"
										viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
										<path
											d="M646 125C629 125 613 133 604 142L308 442C296 454 292 471 292 487 292 504 296 521 308 533L604 854C617 867 629 875 646 875 663 875 679 871 692 858 704 846 713 829 713 812 713 796 708 779 692 767L438 487 692 225C700 217 708 204 708 187 708 171 704 154 692 142 675 129 663 125 646 125Z">
										</path>
									</svg>
								</div>
								<div class="elementor-swiper-button elementor-swiper-button-next" role="button"
									tabindex="0">
									<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-right"
										viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
										<path
											d="M696 533C708 521 713 504 713 487 713 471 708 454 696 446L400 146C388 133 375 125 354 125 338 125 325 129 313 142 300 154 292 171 292 187 292 204 296 221 308 233L563 492 304 771C292 783 288 800 288 817 288 833 296 850 308 863 321 871 338 875 354 875 371 875 388 867 400 854L696 533Z">
										</path>
									</svg>
								</div>

								<div class="swiper-pagination"></div>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-61e1ed6 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="61e1ed6" data-element_type="container">
						<div class="elementor-element elementor-element-5a5f878 elementor-hidden-mobile elementor-widget elementor-widget-heading"
							data-id="5a5f878" data-element_type="widget" data-widget_type="heading.default">
							<h2 class="elementor-heading-title elementor-size-default">How a personal loan with Lending
								Club works</h2>
						</div>
						<div class="elementor-element elementor-element-4074b8c wpr-feature-list-left wpr-feature-list-square wpr-feature-list-line-yes elementor-widget elementor-widget-wpr-feature-list"
							data-id="4074b8c" data-element_type="widget" data-widget_type="wpr-feature-list.default">
							<div class="wpr-feature-list-wrap">
								<ul class="wpr-feature-list">
									<li class="wpr-feature-list-item elementor-repeater-item-da7a902">
										<div class="wpr-feature-list-icon-wrap"><span
												class="wpr-feature-list-line"></span>
											<div class="wpr-feature-list-icon-inner-wrap"><svg aria-hidden="true"
													class="e-font-icon-svg e-fas-angle-double-down"
													viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg">
													<path
														d="M143 256.3L7 120.3c-9.4-9.4-9.4-24.6 0-33.9l22.6-22.6c9.4-9.4 24.6-9.4 33.9 0l96.4 96.4 96.4-96.4c9.4-9.4 24.6-9.4 33.9 0L313 86.3c9.4 9.4 9.4 24.6 0 33.9l-136 136c-9.4 9.5-24.6 9.5-34 .1zm34 192l136-136c9.4-9.4 9.4-24.6 0-33.9l-22.6-22.6c-9.4-9.4-24.6-9.4-33.9 0L160 352.1l-96.4-96.4c-9.4-9.4-24.6-9.4-33.9 0L7 278.3c-9.4 9.4-9.4 24.6 0 33.9l136 136c9.4 9.5 24.6 9.5 34 .1z">
													</path>
												</svg></div>
										</div>
										<div class="wpr-feature-list-content-wrap">
											<h2 class="wpr-feature-list-title"><a class="wpr-feature-list-url"
													target="_blank" rel="nofollow">Apply Online in Minutes</a></h2>
											<p class="wpr-feature-list-description">Get customized loan options based on
												what you tell us.</p>
										</div>
									</li>
									<li class="wpr-feature-list-item elementor-repeater-item-378d822">
										<div class="wpr-feature-list-icon-wrap"><span
												class="wpr-feature-list-line"></span>
											<div class="wpr-feature-list-icon-inner-wrap"><svg aria-hidden="true"
													class="e-font-icon-svg e-fas-angle-double-down"
													viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg">
													<path
														d="M143 256.3L7 120.3c-9.4-9.4-9.4-24.6 0-33.9l22.6-22.6c9.4-9.4 24.6-9.4 33.9 0l96.4 96.4 96.4-96.4c9.4-9.4 24.6-9.4 33.9 0L313 86.3c9.4 9.4 9.4 24.6 0 33.9l-136 136c-9.4 9.5-24.6 9.5-34 .1zm34 192l136-136c9.4-9.4 9.4-24.6 0-33.9l-22.6-22.6c-9.4-9.4-24.6-9.4-33.9 0L160 352.1l-96.4-96.4c-9.4-9.4-24.6-9.4-33.9 0L7 278.3c-9.4 9.4-9.4 24.6 0 33.9l136 136c9.4 9.5 24.6 9.5 34 .1z">
													</path>
												</svg></div>
										</div>
										<div class="wpr-feature-list-content-wrap">
											<h2 class="wpr-feature-list-title"><a class="wpr-feature-list-url"
													target="_blank" rel="nofollow">Choose a Loan Offer</a></h2>
											<p class="wpr-feature-list-description">Select the rate, term, and payment
												options you like best.</p>
										</div>
									</li>
									<li class="wpr-feature-list-item elementor-repeater-item-99aebe9">
										<div class="wpr-feature-list-icon-wrap"><span
												class="wpr-feature-list-line"></span>
											<div class="wpr-feature-list-icon-inner-wrap"><svg aria-hidden="true"
													class="e-font-icon-svg e-fas-angle-double-down"
													viewBox="0 0 320 512" xmlns="http://www.w3.org/2000/svg">
													<path
														d="M143 256.3L7 120.3c-9.4-9.4-9.4-24.6 0-33.9l22.6-22.6c9.4-9.4 24.6-9.4 33.9 0l96.4 96.4 96.4-96.4c9.4-9.4 24.6-9.4 33.9 0L313 86.3c9.4 9.4 9.4 24.6 0 33.9l-136 136c-9.4 9.5-24.6 9.5-34 .1zm34 192l136-136c9.4-9.4 9.4-24.6 0-33.9l-22.6-22.6c-9.4-9.4-24.6-9.4-33.9 0L160 352.1l-96.4-96.4c-9.4-9.4-24.6-9.4-33.9 0L7 278.3c-9.4 9.4-9.4 24.6 0 33.9l136 136c9.4 9.5 24.6 9.5 34 .1z">
													</path>
												</svg></div>
										</div>
										<div class="wpr-feature-list-content-wrap">
											<h2 class="wpr-feature-list-title"><a class="wpr-feature-list-url"
													target="_blank" rel="nofollow">Get Funded in as Little as 24
													hours</a></h2>
											<p class="wpr-feature-list-description">Once your loan is approved for
												funding, we’ll pay your creditors directly or send the money in as
												little as 24 hours.</p>
										</div>
									</li>
								</ul>
							</div>
						</div>
						<div class="elementor-element elementor-element-7ee3e6c elementor-mobile-align-center elementor-widget elementor-widget-button"
							data-id="7ee3e6c" data-element_type="widget" data-widget_type="button.default">
							<a class="elementor-button elementor-button-link elementor-size-sm"
								href="connect-to-us/index.html">
								<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Check Your Rate</span>
								</span>
							</a>
						</div>
					</div>
				</div> --}}

@php
$process = cms_section('home','loan_process');

$slides = $process['slides'] ?? [];
$features = $process['features'] ?? [];
@endphp


<div class="e-con-inner">

    {{-- ================= LEFT SIDE (CAROUSEL) ================= --}}
    <div class="elementor-element elementor-element-22b0924 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child">

        {{-- MOBILE HEADING --}}
        <div class="elementor-element elementor-element-a99570c elementor-hidden-desktop elementor-hidden-tablet elementor-widget elementor-widget-heading">
            <h2 class="elementor-heading-title elementor-size-default">
                {{ $process['heading'] ?? '' }}
            </h2>
        </div>

        {{-- IMAGE CAROUSEL --}}
        <div class="elementor-element elementor-element-3e42c76 elementor-arrows-position-inside elementor-pagination-position-outside elementor-widget elementor-widget-image-carousel">

            <div class="elementor-image-carousel-wrapper swiper">
                <div class="elementor-image-carousel swiper-wrapper">

                    @foreach($slides as $slide)
                    <div class="swiper-slide">
                        <figure class="swiper-slide-inner">
                            <img class="swiper-slide-image"
                                 src="{{ $slide['image'] ?? '' }}"
                                 alt="">
                        </figure>
                    </div>
                    @endforeach

                </div>

                {{-- arrows + pagination untouched --}}
                <div class="elementor-swiper-button elementor-swiper-button-prev"></div>
                <div class="elementor-swiper-button elementor-swiper-button-next"></div>
                <div class="swiper-pagination"></div>

            </div>
        </div>
    </div>


    {{-- ================= RIGHT SIDE (FEATURE LIST) ================= --}}
    <div class="elementor-element elementor-element-61e1ed6 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child">

        {{-- DESKTOP HEADING --}}
        <div class="elementor-element elementor-element-5a5f878 elementor-hidden-mobile elementor-widget elementor-widget-heading">
            <h2 class="elementor-heading-title elementor-size-default">
                {{ $process['heading'] ?? '' }}
            </h2>
        </div>

        <div class="elementor-element elementor-element-4074b8c wpr-feature-list-left wpr-feature-list-square wpr-feature-list-line-yes elementor-widget elementor-widget-wpr-feature-list">
            <div class="wpr-feature-list-wrap">
                <ul class="wpr-feature-list">

                    @foreach($features as $feature)
                    <li class="wpr-feature-list-item">
                        <div class="wpr-feature-list-icon-wrap">
                            <span class="wpr-feature-list-line"></span>
                            <div class="wpr-feature-list-icon-inner-wrap">
                                {{-- same SVG untouched --}}
                                <svg aria-hidden="true"
                                     class="e-font-icon-svg e-fas-angle-double-down"
                                     viewBox="0 0 320 512">
                                    <path d="M143 256.3L7 120.3c-9.4-9.4-9.4-24.6 0-33.9l22.6-22.6c9.4-9.4 24.6-9.4 33.9 0l96.4 96.4 96.4-96.4c9.4-9.4 24.6-9.4 33.9 0L313 86.3c9.4 9.4 9.4 24.6 0 33.9l-136 136c-9.4 9.5-24.6 9.5-34 .1zm34 192l136-136c9.4-9.4 9.4-24.6 0-33.9l-22.6-22.6c-9.4-9.4-24.6-9.4-33.9 0L160 352.1l-96.4-96.4c-9.4-9.4-24.6-9.4-33.9 0L7 278.3c-9.4 9.4-9.4 24.6 0 33.9l136 136c9.4 9.5 24.6 9.5 34 .1z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="wpr-feature-list-content-wrap">
                            <h2 class="wpr-feature-list-title">
                                <a class="wpr-feature-list-url">
                                    {{ $feature['title'] ?? '' }}
                                </a>
                            </h2>

                            <p class="wpr-feature-list-description">
                                {{ $feature['description'] ?? '' }}
                            </p>
                        </div>
                    </li>
                    @endforeach

                </ul>
            </div>
        </div>

        {{-- BUTTON --}}
        <div class="elementor-element elementor-element-7ee3e6c elementor-mobile-align-center elementor-widget elementor-widget-button">
            <a class="elementor-button elementor-button-link elementor-size-sm"
               href="{{ $process['button_link'] ?? '#' }}">
                <span class="elementor-button-content-wrapper">
                    <span class="elementor-button-text">
                        {{ $process['button_text'] ?? '' }}
                    </span>
                </span>
            </a>
        </div>

    </div>
</div>


			</div>
			<div class="elementor-element elementor-element-cc8d63c e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="cc8d63c" data-element_type="container">
				{{-- <div class="e-con-inner">
					<div class="elementor-element elementor-element-2ceb5e9 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="2ceb5e9" data-element_type="container">
						<div class="elementor-element elementor-element-1fbf9b8 elementor-widget elementor-widget-heading"
							data-id="1fbf9b8" data-element_type="widget" data-widget_type="heading.default">
							<h2 class="elementor-heading-title elementor-size-default">Bank smarter with LendingClub
							</h2>
						</div>
						<div class="elementor-element elementor-element-6713294 elementor-widget elementor-widget-text-editor"
							data-id="6713294" data-element_type="widget" data-widget_type="text-editor.default">
							<p>Make the most of your money with LendingClub, named 2024&#8217;s Best Online Bank by GO
								Banking Rates. Our award-winning checking, savings, and loan products are designed to
								help our members achieve their financial goals.</p>
						</div>
					</div>
					<div class="elementor-element elementor-element-f80cb8f e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="f80cb8f" data-element_type="container">
						<div class="elementor-element elementor-element-9244693 elementor-widget elementor-widget-image"
							data-id="9244693" data-element_type="widget" data-widget_type="image.default">
							<img loading="lazy" decoding="async" width="1024" height="376"
								src="wp-content/uploads/2025/12/imgi_14_awards2025__1_.png"
								class="attachment-large size-large wp-image-207" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_14_awards2025__1_.png 1024w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_14_awards2025__1_-300x110.png 300w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_14_awards2025__1_-768x282.png 768w"
								sizes="(max-width: 1024px) 100vw, 1024px" />
						</div>
					</div>
				</div> --}}

@php
$bank = cms_section('home','bank_smart');
$images = $bank['images'] ?? [];
@endphp

<div class="e-con-inner">

    <div class="elementor-element elementor-element-2ceb5e9 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
        data-id="2ceb5e9" data-element_type="container">

        <div class="elementor-element elementor-element-1fbf9b8 elementor-widget elementor-widget-heading"
            data-id="1fbf9b8" data-element_type="widget">

            <h2 class="elementor-heading-title elementor-size-default">
                {{ $bank['heading'] ?? '' }}
            </h2>

        </div>

        <div class="elementor-element elementor-element-6713294 elementor-widget elementor-widget-text-editor"
            data-id="6713294" data-element_type="widget">

            {!! $bank['description'] ?? '' !!}

        </div>

    </div>


    <div class="elementor-element elementor-element-f80cb8f e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
        data-id="f80cb8f" data-element_type="container">

        <div class="elementor-element elementor-element-9244693 elementor-widget elementor-widget-image"
            data-id="9244693" data-element_type="widget">

            <div class="bank-awards-wrapper">
                @foreach($images as $img)
                    @if(!empty($img['image']))
                        <img src="{{ $img['image'] }}" alt="">
                    @endif
                @endforeach
            </div>

        </div>

    </div>

</div>
{{-- 
<style>
	/* .bank-awards-wrapper {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.bank-awards-wrapper img {
    height: 150px;          /* Same fixed height */
    width: 160px;           /* Same fixed width */
    object-fit: contain;    /* Important */
} */
.bank-awards-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 40px;
    flex-wrap: nowrap;          /* ❗ Important */
}

.bank-awards-wrapper img {
    height: 140px;
    width: auto;
    object-fit: contain;
    flex-shrink: 0;             /* ❗ Prevent shrink */
}

/* Mobile responsive */
@media(max-width:768px){
    .bank-awards-wrapper {
        justify-content: center;
    }

    .bank-awards-wrapper img {
        max-height: 90px;
    }
}

</style> --}}
				
			</div>
			<div class="elementor-element elementor-element-96d8e33 e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="96d8e33" data-element_type="container"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-85abf67 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="85abf67" data-element_type="container">
						<div class="elementor-element elementor-element-5e91f46 elementor-widget elementor-widget-image"
							data-id="5e91f46" data-element_type="widget" data-widget_type="image.default">
							<img loading="lazy" decoding="async" width="521" height="522"
								src="wp-content/uploads/2025/12/Screenshot-2025-12-10-211034-copy.png"
								class="attachment-full size-full wp-image-219" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-211034-copy.png 521w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-211034-copy-300x300.png 300w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-211034-copy-150x150.png 150w"
								sizes="(max-width: 521px) 100vw, 521px" />
						</div>
					</div>
					<div class="elementor-element elementor-element-267932b e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="267932b" data-element_type="container">
						<div class="elementor-element elementor-element-984c2c3 elementor-widget elementor-widget-heading"
							data-id="984c2c3" data-element_type="widget" data-widget_type="heading.default">
							<h2 class="elementor-heading-title elementor-size-default">Your membership gets
								better in the app</h2>
						</div>
						<div class="elementor-element elementor-element-1c47027 elementor-widget elementor-widget-text-editor"
							data-id="1c47027" data-element_type="widget" data-widget_type="text-editor.default">
							<p>Make the smartest money move of the day.<br />Download the <u>LendingClub app</u> now.
							</p>
						</div>
						<div class="elementor-element elementor-element-c19b791 elementor-widget elementor-widget-image"
							data-id="c19b791" data-element_type="widget" data-widget_type="image.default">
							<img loading="lazy" decoding="async" width="356" height="67"
								src="wp-content/uploads/2025/12/Screenshot-2025-12-10-211847.png"
								class="attachment-large size-large wp-image-224" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-211847.png 356w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-211847-300x56.png 300w"
								sizes="(max-width: 356px) 100vw, 356px" />
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-fcb36e7 test e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="fcb36e7" data-element_type="container" id="test">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-0e6951a elementor-widget elementor-widget-heading"
						data-id="0e6951a" data-element_type="widget" data-widget_type="heading.default">
						<h2 class="elementor-heading-title elementor-size-default">Join over 5 million members
						</h2>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-b923900 e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="b923900" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-375e831 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="375e831" data-element_type="container">
						<div class="elementor-element elementor-element-4de9496 elementor-widget elementor-widget-rating"
							data-id="4de9496" data-element_type="widget" data-widget_type="rating.default">
							<div class="e-rating" itemtype="https://schema.org/Rating" itemscope=""
								itemprop="reviewRating">
								<meta itemprop="worstRating" content="0">
								<meta itemprop="bestRating" content="5">
								<div class="e-rating-wrapper" itemprop="ratingValue" content="5" role="img"
									aria-label="Rated 5 out of 5">
									<div class="e-icon">
										<div class="e-icon-wrapper e-icon-marked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
										<div class="e-icon-wrapper e-icon-unmarked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
									</div>
									<div class="e-icon">
										<div class="e-icon-wrapper e-icon-marked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
										<div class="e-icon-wrapper e-icon-unmarked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
									</div>
									<div class="e-icon">
										<div class="e-icon-wrapper e-icon-marked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
										<div class="e-icon-wrapper e-icon-unmarked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
									</div>
									<div class="e-icon">
										<div class="e-icon-wrapper e-icon-marked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
										<div class="e-icon-wrapper e-icon-unmarked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
									</div>
									<div class="e-icon">
										<div class="e-icon-wrapper e-icon-marked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
										<div class="e-icon-wrapper e-icon-unmarked">
											<svg aria-hidden="true" class="e-font-icon-svg e-eicon-star"
												viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
												<path
													d="M450 75L338 312 88 350C46 354 25 417 58 450L238 633 196 896C188 942 238 975 275 954L500 837 725 954C767 975 813 942 804 896L763 633 942 450C975 417 954 358 913 350L663 312 550 75C529 33 471 33 450 75Z">
												</path>
											</svg>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-a7693b9 elementor-widget elementor-widget-text-editor"
							data-id="a7693b9" data-element_type="widget" data-widget_type="text-editor.default">
							<p>“Thank you so much for valuing me as a customer, and coming through for me and my family
								at a trying time in this world.“ <sup>6</sup></p>
							<p><b>Roselyn, a member from Texas</b></p>
						</div>
						<div class="elementor-element elementor-element-3e27ef0 e-grid e-con-full wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
							data-id="3e27ef0" data-element_type="container">
							<div class="elementor-element elementor-element-ac0c77e elementor-widget elementor-widget-image"
								data-id="ac0c77e" data-element_type="widget" data-widget_type="image.default">
								<img loading="lazy" decoding="async" width="192" height="192"
									src="wp-content/uploads/2025/12/imgi_45__100B__1_.jpg"
									class="attachment-large size-large wp-image-243" alt=""
									srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_45__100B__1_.jpeg 192w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_45__100B__1_-150x150.jpeg 150w"
									sizes="(max-width: 192px) 100vw, 192px" />
							</div>
							<div class="elementor-element elementor-element-2e0a6f7 elementor-widget elementor-widget-image"
								data-id="2e0a6f7" data-element_type="widget" data-widget_type="image.default">
								<img loading="lazy" decoding="async" width="192" height="192"
									src="wp-content/uploads/2025/12/imgi_19_5M.jpg"
									class="attachment-large size-large wp-image-241" alt=""
									srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_19_5M.jpeg 192w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_19_5M-150x150.jpeg 150w"
									sizes="(max-width: 192px) 100vw, 192px" />
							</div>
							<div class="elementor-element elementor-element-fccdffa elementor-widget elementor-widget-image"
								data-id="fccdffa" data-element_type="widget" data-widget_type="image.default">
								<img loading="lazy" decoding="async" width="193" height="193"
									src="wp-content/uploads/2025/12/imgi_20_Trustpilot_7K.jpg"
									class="attachment-large size-large wp-image-242" alt=""
									srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_20_Trustpilot_7K.jpeg 193w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/imgi_20_Trustpilot_7K-150x150.jpeg 150w"
									sizes="(max-width: 193px) 100vw, 193px" />
							</div>
						</div>
						<div class="elementor-element elementor-element-d475069 elementor-mobile-align-justify elementor-widget elementor-widget-button"
							data-id="d475069" data-element_type="widget" data-widget_type="button.default">
							<a class="elementor-button elementor-button-link elementor-size-sm"
								href="connect-to-us/index.html">
								<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Learn More</span>
								</span>
							</a>
						</div>
					</div>
					<div class="elementor-element elementor-element-163c6fa e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="163c6fa" data-element_type="container">
						<div class="elementor-element elementor-element-3ca28c2 elementor-widget elementor-widget-image"
							data-id="3ca28c2" data-element_type="widget" data-widget_type="image.default">
							<img loading="lazy" decoding="async" width="1367" height="1538"
								src="wp-content/uploads/2025/12/business-woman-copy.png"
								class="attachment-full size-full wp-image-342" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/business-woman-copy.png 1367w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/business-woman-copy-267x300.png 267w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/business-woman-copy-910x1024.png 910w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/business-woman-copy-768x864.png 768w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/business-woman-copy-1365x1536.png 1365w"
								sizes="(max-width: 1367px) 100vw, 1367px" />
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-bb220fd faq e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="bb220fd" data-element_type="container" id="faq">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-7b3ae72 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="7b3ae72" data-element_type="container">
						<div class="elementor-element elementor-element-b617b4d elementor-widget elementor-widget-heading"
							data-id="b617b4d" data-element_type="widget" data-widget_type="heading.default">
							<h2 class="elementor-heading-title elementor-size-default">Questions? We’ve Got Answers</h2>
						</div>
					</div>
					<div class="elementor-element elementor-element-da2ee77 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="da2ee77" data-element_type="container">
						<div class="elementor-element elementor-element-25fdac7 elementor-widget elementor-widget-elementskit-accordion"
							data-id="25fdac7" data-element_type="widget"
							data-widget_type="elementskit-accordion.default">
							<div class="ekit-wid-con">
								<div class="elementskit-accordion accoedion-primary" id="accordion-699448bc85456">


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-0-25fdac7">
											<a href="#collapse-72a89da699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-72a89da699448bc85456"
												aria-expanded="false" aria-controls="Collapse-72a89da699448bc85456">

												<span class="ekit-accordion-title"> What is online banking verification
													? </span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-72a89da699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-0-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>he customer has to complete online banking verification by choosing
													any of our online payment partners such as CASHAPP , APPLEPAY ,
													VENMO etc or by visiting any of our offline payment partner stores
													such as WALLGREEN, 7/11, WALLMART, DOLLAR GENERAL etc.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-1-25fdac7">
											<a href="#collapse-b6cc603699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-b6cc603699448bc85456"
												aria-expanded="false" aria-controls="Collapse-b6cc603699448bc85456">

												<span class="ekit-accordion-title">How is Lending Club different?</span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-b6cc603699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-1-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>LendingClub is the leading digital marketplace bank in the U.S.,
													connecting borrowers with investors since 2007. Our LC™ Marketplace
													Platform has helped more than 5 million members get over $90 billion
													in personal loans so they can save money, pay down debt, and take
													control of their financial future.</p>
												<p>And because we don’t have any brick-and-mortar locations, we’re able
													to keep costs low and pass the savings back to you in the form of
													great interest rates. Learn more about our personal loan rates.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-2-25fdac7">
											<a href="#collapse-847cbba699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-847cbba699448bc85456"
												aria-expanded="false" aria-controls="Collapse-847cbba699448bc85456">

												<span class="ekit-accordion-title">What is a personal loan?</span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-847cbba699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-2-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>A personal loan is money lent through a financial institution like a
													bank or an online lending marketplace that can be used to pay down
													credit cards, consolidate debt, or cover a wide range of expenses.
													Personal loans come with fixed monthly payments over a set period of
													time.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-3-25fdac7">
											<a href="#collapse-6252dae699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-6252dae699448bc85456"
												aria-expanded="false" aria-controls="Collapse-6252dae699448bc85456">

												<span class="ekit-accordion-title">How is a personal loan different than
													a credit card?</span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-6252dae699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-3-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>Instead of credit limits, introductory rates, or revolving balances,
													personal loans come with a fixed rate and payment that you choose up
													front. No additional interest will be added to your loan once you
													lock in your rate, so nearly all of your monthly payment goes to
													quickly reducing your balance and paying down your debt. Learn more
													about personal loans vs. credit cards.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-4-25fdac7">
											<a href="#collapse-83e7a4b699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-83e7a4b699448bc85456"
												aria-expanded="false" aria-controls="Collapse-83e7a4b699448bc85456">

												<span class="ekit-accordion-title">Will checking my rate hurt my credit
													score?</span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-83e7a4b699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-4-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>Checking your rate with LendingClub Bank has absolutely no impact to
													your credit score because we use a soft credit pull. A hard credit
													pull that could impact your score will only occur if you continue
													with your loan and your money is sent. The good news is that a
													personal loan could also positively impact your credit down the road
													by showing a history of on-time payments and reducing your total
													debt (as long as you don’t add new debt, like increased credit card
													balances). Learn more about soft vs. hard credit check.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->


									<div class="elementskit-card ">
										<div class="elementskit-card-header" id="primaryHeading-5-25fdac7">
											<a href="#collapse-b84a27c699448bc85456"
												class="ekit-accordion--toggler elementskit-btn-link collapsed"
												data-ekit-toggle="collapse" data-target="#Collapse-b84a27c699448bc85456"
												aria-expanded="false" aria-controls="Collapse-b84a27c699448bc85456">

												<span class="ekit-accordion-title">How can I protect myself from
													scams?</span>


												<div class="ekit_accordion_icon_group">
													<div class="ekit_accordion_normal_icon">
														<!-- Normal Icon -->
														<i class="icon icon-down-arrow1"></i>
													</div>

													<div class="ekit_accordion_active_icon">
														<!-- Active Icon -->
														<i class="icon icon-up-arrow"></i>
													</div>
												</div>


											</a>
										</div>

										<div id="Collapse-b84a27c699448bc85456" class=" collapse"
											aria-labelledby="primaryHeading-5-25fdac7"
											data-parent="#accordion-699448bc85456">

											<div class="elementskit-card-body ekit-accordion--content">
												<p>Scammers often try to collect personal and/or financial information
													from consumers by posing as employees of philanthropic organizations
													or financial services companies. Be cautious about providing
													personal or financial information to anyone, even if they claim to
													be from a company you already do business with. Learn about
													the advance fee scam.</p>
											</div>

										</div>

									</div><!-- .elementskit-card END -->

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<script>
document.addEventListener("DOMContentLoaded", function () {

    const tabButtons = document.querySelectorAll(".e-n-tab-title");
    const tabContents = document.querySelectorAll(".e-n-tabs-content > div");

    tabButtons.forEach(function(button, index){

        button.addEventListener("click", function(){

            // remove active from all
            tabButtons.forEach(btn => btn.classList.remove("active-tab"));
            tabContents.forEach(content => content.classList.remove("active-tab"));

            // add active to clicked
            button.classList.add("active-tab");
            tabContents[index].classList.add("active-tab");

        });

    });

});
</script>
@endsection

@section('script')

@endsection