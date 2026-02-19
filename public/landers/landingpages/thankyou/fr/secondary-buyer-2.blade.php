<style>
    .secondary-buyer .btn_1 {
        width: 200px;
        height: 60px;
        background-color: #006f77;
        border-radius: 10px;
        line-height: 52px;
        border: 1px solid transparent;
        transition: 0.4s;
        -webkit-transition: 0.4s;
        -moz-transition: 0.4s;
        -o-transition: 0.4s;
    }
    .secondary-buyer .btn_1:hover {
        border-color: #00fcff;
        color: #00fcff;
        background-color: transparent;
    }
    .secondary-buyer-btn-no{
        width: 150px;
    }
    .secondary-buyer .btn_1 {
        text-decoration: none;
    }
    .secondary-buyer a {
        text-decoration: none;
        text-align: center;
        color: #fff;
    }
    .secondary-buyer li:before {
        content: none;
    }
    .question_text{
        text-align: center !important;
    }
</style>

<div class="secondary-buyer" style="display: none;">
    <div class="row justify-content-center">
        <div class="col-12 text-center mb-2">
            <p class="text-white question_text">
                [QUESTION TEXT]
            </p>
        </div>
        
        <div class="col-12 text-center">
            <ul class="list-unstyled list-inline mt-4 ms-0">
                <li class="list-inline-item">
                    <a href="javascript:void(0);" class="secondary-buyer-btn-yes btn_1 bev continue text-decoration-none d-inline-block">
                        Oui
                    </a>
                    
                </li>
            </ul>
        </div>
        <div class="col-12 text-center">
            <ul class="list-unstyled list-inline mt-4 ms-0">
                <li class="list-inline-item">
                    <a href="javascript:void(0);" class="secondary-buyer-btn-no btn_1 bev continue text-decoration-none d-inline-block">
                        Non
                    </a>
                    
                </li>
            </ul>
        </div>
    </div>
</div>