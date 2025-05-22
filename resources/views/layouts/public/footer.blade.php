
		<!-- Footer -->
		<footer class="page-footer font-small text-white bg-black pt-4 mt-5" id="footer">
			<!-- Footer Links -->
			<div class="container-fluid text-center text-xl-left pb-4">
				<!-- Grid row -->
				<div class="row">
					<!-- Grid column -->
					<div class="col-xl-3 mt-lg-0 mt-3 footer-txt">
						<!-- Content -->
						<img width="50%" class="footer-logo" src="{{ Storage::url($footerLogo) }}">
					</div>
					<div class="col-xl-5 mt-4 pl-2">
						{!! $footerLegal !!}
					</div>
					<div class="clearfix w-100 d-xl-none pb-3"></div>
					<div class="col-xl-2 mb-xl-0 mb-3">
						<!-- Links -->
						<h5 class="text-uppercase">{{ __('footer.contact') }}</h5>
						<ul class="list-unstyled">
							<li>
                            {{ __('footer.address') }}:
							</li>
							<li>
								{{ $location }}
							</li>
							<li>
                            {{ __('footer.phone') }}:
							</li>
							<li>
                                {!! implode("<br />",explode(', ',$phone)) !!}
							</li>
							<li>
                            {{ __('footer.email') }}:
							</li>
                            <li>
                                {{ $email }}
                            </li>
						</ul>
					</div>
					<div class="col-xl-2 mb-xl-0 mb-3">
						<!-- Links -->
						<h5 class="text-uppercase">Social Media</h5>
						<div class="vert-ul socmed my-2">
                            <a href="https://www.instagram.com/exacthome_walldecor/" target="blank"><img src="/images/logo/instagram.png"></a>
                            <a href="https://www.facebook.com/ExactHomeWallDecor" target="blank"><img src="/images/logo/facebook.png"></a>
						</div>
						<h5 class="text-uppercase">{{ __('footer.documents') }}</h5>
						<ul class="list-unstyled">
							<li>
								<a href="{{ $gdpr }}" target="blank">{{ __('footer.gdpr') }}</a>
							</li>
							<li>
								<a href="{{ $cookie }}" target="blank">{{ __('footer.cookies') }}</a>
							</li>
						</ul>
					</div>
				</div>
			<!-- Grid row end -->
			</div>
			<!-- Footer Links end -->
			<!-- Copyright start -->
			<div class="footer-copyright bg-secondary text-center py-3">© 2024 Copyright: 
				<a href="http://easycoverpro.com"> www.easycoverpro.com</a><br>All rights reserved.
				<br>
				{{ __('footer.cybrcms') }} <a href="https://cybrcrime.hu">https://cybrcrime.hu</a>
			</div>
			<!-- Copyright end -->
		</footer>
		<!-- Footer end -->