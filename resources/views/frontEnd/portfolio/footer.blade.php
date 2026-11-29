<footer class="site-footer" id="site-footer">
    <div class="container">
        <div class="row footer-bottom">
            <div class="col-md-6">
                <p class="copyright-text">
                    All rights reserved &copy; {{ date('Y') }} <a href="{{ $data['footer']['link'] }}"
                        target="_blank" rel="noopener noreferrer">{{
                        $data['footer']['copyright'] }}</a>.
                </p>
            </div>
            <div class="col-md-6">
                <ul class="list-inline text-md-end">
                    <li class="list-inline-item">
                        <a href="#site-header" aria-label="Back to top">
                            <i class="bi bi-arrow-up-circle" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>