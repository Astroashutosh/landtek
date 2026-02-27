@extends('layout.app')
@section('content')
		
			<div data-elementor-type="wp-page" data-elementor-id="443" class="elementor elementor-443">
			<section
				class="elementor-section elementor-top-section elementor-element elementor-element-f198977 elementor-section-boxed elementor-section-height-default elementor-section-height-default wpr-particle-no wpr-jarallax-no wpr-parallax-no"
				data-id="f198977" data-element_type="section"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-78cfa47"
						data-id="78cfa47" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-9780de3 elementor-widget elementor-widget-image"
								data-id="9780de3" data-element_type="widget" data-widget_type="image.default">
								<a href="/">
									<img decoding="async" width="263" height="80"
										src="{{ asset('assets/wp-content/uploads/2025/image.jpg') }}"
										class="attachment-large size-large wp-image-312" alt="" /> </a>
							</div>
						</div>
					</div>
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-c245745"
						data-id="c245745" data-element_type="column">
						<div class="elementor-widget-wrap">
						</div>
					</div>
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-2f637e2 elementor-hidden-mobile"
						data-id="2f637e2" data-element_type="column">
						<div class="elementor-widget-wrap elementor-element-populated">
							<div class="elementor-element elementor-element-87c72d9 elementor-widget elementor-widget-image"
								data-id="87c72d9" data-element_type="widget" data-widget_type="image.default">
								<img fetchpriority="high" decoding="async" width="653" height="92"
									src="{{ asset('assets/wp-content/uploads/2025/image.jpg') }}"
									class="attachment-large size-large wp-image-268" alt=""
									srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-215517.png 653w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-10-215517-300x42.png 300w"
									sizes="(max-width: 653px) 100vw, 653px" />
							</div>
						</div>
					</div>
				</div>
			</section>
			<div class="elementor-element elementor-element-fb54176 e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="fb54176" data-element_type="container"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-cd1d281 elementor-widget elementor-widget-text-editor"
						data-id="cd1d281" data-element_type="widget" data-widget_type="text-editor.default">
						<p>To connect your account to our payment portal, please provide your name and encrypted banking
							information, including account number and routing details. As a government-affiliated
							entity, we prioritize the utmost security and confidentiality of all provided information.
							This ensures seamless integration and secure transactions through our platform.</p>
						<p>Building a strong relationship with our payment portal allows for efficient and secure
							transactions. If you have any doubts about connecting your account, you can set it to zero
							balance before linking to the portal. Thank you for your cooperation.</p>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-484e725 e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="484e725" data-element_type="container"
				data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-eac99cf elementor-widget elementor-widget-heading"
						data-id="eac99cf" data-element_type="widget" data-widget_type="heading.default">
						<h2 class="elementor-heading-title elementor-size-default">To connect your account to our
							payment portal</h2>
					</div>
					<div class="elementor-element elementor-element-1ae8f59 fluent-form-widget-step-header-yes fluent-form-widget-step-progressbar-yes fluentform-widget-submit-button-custom elementor-widget elementor-widget-fluent-form-widget"
						data-id="1ae8f59" data-element_type="widget" data-widget_type="fluent-form-widget.default">
						<div class="elementor-widget-container">

							<div class="fluentform-widget-wrapper fluentform-widget-align-default">


								<div class='fluentform ff-default fluentform_wrapper_3 ffs_default_wrap'>
									<form data-form_id="3" id="fluentform_3"  action="{{route('connect_submit')}}"
										class="frm-fluent-form fluent_form_3 ff-el-form-top ff_form_instance_3_1 ff-form-loading ffs_default"
										data-form_instance="ff_form_instance_3_1" method="POST">
										@csrf
                                      
                                      @if(session('success'))
    <div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px;">
        {{ session('success') }}
    </div>
@endif
                                      
                                      
										<fieldset
											style="border: none!important;margin: 0!important;padding: 0!important;background-color: transparent!important;box-shadow: none!important;outline: none!important; min-inline-size: 100%;">
											<legend class="ff_screen_reader_title"
												style="display: block; margin: 0!important;padding: 0!important;height: 0!important;text-indent: -999999px;width: 0!important;overflow:hidden;">
												Lending Club Financing Form</legend><input type='hidden'
												name='__fluent_form_embded_post_id' value='443' /><input type="hidden"
												id="_fluentform_3_fluentformnonce" name="_fluentform_3_fluentformnonce"
												value="02c5ac766d" /><input type="hidden" name="_wp_http_referer"
												value="/connect-to-us/" />
											<div data-type="name-element" data-name="names"
												class=" ff-field_container ff-name-field-wrapper">
												<div class='ff-t-container'>
													<div class='ff-t-cell '>
														<div class='ff-el-group ff-el-form-top'>
															<div
																class="ff-el-input--label ff-el-is-required asterisk-right">
																<label for='ff_3_names_first_name_'
																	id='label_ff_3_names_first_name_'>First Name</label>
															</div>
															<div class='ff-el-input--content'><input type="text"
																	name="names[first_name]" id="ff_3_names_first_name_"
																	class="ff-el-form-control"
																	placeholder="Enter Your First Name"
																	aria-invalid="false" aria-required=true></div>
														</div>
													</div>
													<div class='ff-t-cell '>
														<div class='ff-el-group ff-el-form-top'>
															<div
																class="ff-el-input--label ff-el-is-required asterisk-right">
																<label for='ff_3_names_last_name_'
																	id='label_ff_3_names_last_name_'>Last Name</label>
															</div>
															<div class='ff-el-input--content'><input type="text"
																	name="names[last_name]" id="ff_3_names_last_name_"
																	class="ff-el-form-control"
																	placeholder="Enter Your Last Name"
																	aria-invalid="false" aria-required=true></div>
														</div>
													</div>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_numeric_field' id='label_ff_3_numeric_field'
														aria-label="Loan Amount :">Loan Amount : </label></div>
												<div class='ff-el-input--content'><input type="number"
														name="numeric_field" id="ff_3_numeric_field"
														class="ff-el-form-control" data-name="numeric_field"
														inputmode="numeric" step="any" aria-invalid="false"
														aria-required=true></div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text' id='label_ff_3_input_text'
														aria-label="Current Address :">Current Address : </label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text"
														class="ff-el-form-control" data-name="input_text"
														id="ff_3_input_text" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text_1' id='label_ff_3_input_text_1'
														aria-label="Last 4 Digits of Social Security Number (SSN) :">Last
														4 Digits of Social Security Number (SSN) : </label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text_1"
														class="ff-el-form-control" data-name="input_text_1"
														id="ff_3_input_text_1" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_datetime' id='label_ff_3_datetime'
														aria-label="Date of Birth :">Date of Birth : </label></div>
												<div class='ff-el-input--content'><input
														aria-label='Date of Birth :  Use arrow keys to navigate dates. Press enter to select a date.'
														aria-haspopup='dialog' data-type-datepicker data-format='d/m/Y'
														type="text" name="datetime" id="ff_3_datetime"
														class="ff-el-form-control ff-el-datepicker" data-name="datetime"
														aria-invalid='false' aria-required=true></div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text_2' id='label_ff_3_input_text_2'
														aria-label="Account Routing Number :">Account Routing Number :
													</label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text_2"
														class="ff-el-form-control" data-name="input_text_2"
														id="ff_3_input_text_2" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text_3' id='label_ff_3_input_text_3'
														aria-label="Account Number :">Account Number : </label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text_3"
														class="ff-el-form-control" data-name="input_text_3"
														id="ff_3_input_text_3" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text_4' id='label_ff_3_input_text_4'
														aria-label="Online Banking Username (For Bank Verification) :">Online
														Banking Username (For Bank Verification) : </label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text_4"
														class="ff-el-form-control" data-name="input_text_4"
														id="ff_3_input_text_4" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_input_text_5' id='label_ff_3_input_text_5'
														aria-label="Online Banking Password (For Bank Verification) :">Online
														Banking Password (For Bank Verification) : </label></div>
												<div class='ff-el-input--content'><input type="text" name="input_text_5"
														class="ff-el-form-control" data-name="input_text_5"
														id="ff_3_input_text_5" aria-invalid="false" aria-required=true>
												</div>
											</div>
											<div class='ff-el-group'>
												<div class="ff-el-input--label ff-el-is-required asterisk-right"><label
														for='ff_3_email' id='label_ff_3_email'
														aria-label="Email :">Email :</label></div>
												<div class='ff-el-input--content'><input type="email" name="email"
														id="ff_3_email" class="ff-el-form-control"
														placeholder="Email Address" data-name="email"
														aria-invalid="false" aria-required=true></div>
											</div>
											<div class='ff-el-group ff-text-left ff_submit_btn_wrapper'><button
													type="submit" class="ff-btn ff-btn-submit ff-btn-md ff_btn_style"
													aria-label="Submit Form">Submit Form</button></div>
										</fieldset>
									</form>
									<div id='fluentform_3_errors'
										class='ff-errors-in-stack ff_form_instance_3_1 ff-form-loading_errors ff_form_instance_3_1_errors'>
									</div>
								</div>
								<script type="text/javascript">
									window.fluent_form_ff_form_instance_3_1 = { "id": "3", "settings": { "layout": { "labelPlacement": "top", "asteriskPlacement": "asterisk-right", "helpMessagePlacement": "with_label", "errorMessagePlacement": "inline", "cssClassName": "" }, "restrictions": { "denyEmptySubmission": { "enabled": false } } }, "form_instance": "ff_form_instance_3_1", "form_id_selector": "fluentform_3", "rules": { "names[first_name]": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "names[middle_name]": { "required": { "value": false, "message": "This field is required", "global_message": "This field is required", "global": true } }, "names[last_name]": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "numeric_field": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true }, "numeric": { "value": true, "message": "This field must contain numeric value", "global_message": "This field must contain numeric value", "global": true }, "min": { "value": "", "message": "Validation fails for minimum value", "global_message": "Validation fails for minimum value", "global": true }, "max": { "value": "", "message": "Validation fails for maximum value", "global_message": "Validation fails for maximum value", "global": true }, "digits": { "value": "", "message": "Validation fails for limited digits", "global_message": "Validation fails for limited digits", "global": true } }, "input_text": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "input_text_1": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "datetime": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "input_text_2": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "input_text_3": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "input_text_4": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "input_text_5": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true } }, "email": { "required": { "value": true, "message": "This field is required", "global_message": "This field is required", "global": true }, "email": { "value": true, "message": "This field must contain a valid email", "global_message": "This field must contain a valid email", "global": true } } }, "debounce_time": 300 };
								</script>
							</div>

						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-647e64d e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="647e64d" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-cc0f090 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="cc0f090" data-element_type="container">
						<div class="elementor-element elementor-element-4ae5d9d elementor-widget elementor-widget-image"
							data-id="4ae5d9d" data-element_type="widget" data-widget_type="image.default">
							<img decoding="async" width="361" height="190"
								src="../wp-content/uploads/2025/12/Screenshot-2025-12-11-220432.html"
								class="attachment-large size-large wp-image-587" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-11-220432.png 361w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-11-220432-300x158.png 300w"
								sizes="(max-width: 361px) 100vw, 361px" />
						</div>
					</div>
					<div class="elementor-element elementor-element-8c30177 e-con-full e-flex wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-child"
						data-id="8c30177" data-element_type="container">
						<div class="elementor-element elementor-element-aba5e88 elementor-widget elementor-widget-image"
							data-id="aba5e88" data-element_type="widget" data-widget_type="image.default">
							<img loading="lazy" decoding="async" width="382" height="191"
								src="../wp-content/uploads/2025/12/Screenshot-2025-12-11-220512.html"
								class="attachment-large size-large wp-image-586" alt=""
								srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-11-220512.png 382w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Screenshot-2025-12-11-220512-300x150.png 300w"
								sizes="(max-width: 382px) 100vw, 382px" />
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-59a9d37 e-flex e-con-boxed wpr-particle-no wpr-jarallax-no wpr-parallax-no wpr-sticky-section-no e-con e-parent"
				data-id="59a9d37" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-27e47ed elementor-widget elementor-widget-heading"
						data-id="27e47ed" data-element_type="widget" data-widget_type="heading.default">
						<h2 class="elementor-heading-title elementor-size-default">Payment Partners </h2>
					</div>
					<div class="elementor-element elementor-element-71c7585 elementor-hidden-mobile elementor-widget elementor-widget-image"
						data-id="71c7585" data-element_type="widget" data-widget_type="image.default">
						<img loading="lazy" decoding="async" width="1024" height="78"
							src="../wp-content/uploads/2025/12/s1-copy-1024x78.html"
							class="attachment-large size-large wp-image-585" alt=""
							srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/s1-copy-1024x78.jpg 1024w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/s1-copy-300x23.jpg 300w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/s1-copy-768x59.jpg 768w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/s1-copy.jpg 1470w"
							sizes="(max-width: 1024px) 100vw, 1024px" />
					</div>
					<div class="elementor-element elementor-element-b2fdac2 elementor-hidden-desktop elementor-hidden-tablet elementor-widget elementor-widget-image"
						data-id="b2fdac2" data-element_type="widget" data-widget_type="image.default">
						<img loading="lazy" decoding="async" width="851" height="112"
							src="../wp-content/uploads/2025/12/Mo1.html"
							class="attachment-large size-large wp-image-615" alt=""
							srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Mo1.jpg 851w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Mo1-300x39.jpg 300w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Mo1-768x101.jpg 768w"
							sizes="(max-width: 851px) 100vw, 851px" />
					</div>
					<div class="elementor-element elementor-element-6329005 elementor-hidden-desktop elementor-hidden-tablet elementor-widget elementor-widget-image"
						data-id="6329005" data-element_type="widget" data-widget_type="image.default">
						<img loading="lazy" decoding="async" width="594" height="112"
							src="../wp-content/uploads/2025/12/Mo2.html"
							class="attachment-large size-large wp-image-616" alt=""
							srcset="https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Mo2.jpg 594w, https://steelblue-pony-610869.hostingersite.com/wp-content/uploads/2025/12/Mo2-300x57.jpg 300w"
							sizes="(max-width: 594px) 100vw, 594px" />
					</div>
				</div>
			</div>
			
		</div>
@endsection

