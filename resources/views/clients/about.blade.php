@include('clients.blocks.header')
<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_2.jpg') }});">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 text-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Trang chủ</a></span> <span>Giới thiệu</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Về Chúng Tôi</h1>
          </div>
        </div>
      </div>
</div>

<section class="ftco-section">
    	<div class="container">
    		<div class="row d-md-flex">
	    		<div class="col-md-6 ftco-animate img about-image" style="background-image: url({{ asset('clients/images/about.jpg') }});">
	    		</div>
	    		<div class="col-md-6 ftco-animate p-md-5">
		    		<div class="row">
		          <div class="col-md-12 nav-link-wrap mb-5">
		            <div class="nav ftco-animate nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
		              <a class="nav-link active" id="v-pills-whatwedo-tab" data-toggle="pill" href="#v-pills-whatwedo" role="tab" aria-controls="v-pills-whatwedo" aria-selected="true">Chúng tôi làm gì</a>

		              <a class="nav-link" id="v-pills-mission-tab" data-toggle="pill" href="#v-pills-mission" role="tab" aria-controls="v-pills-mission" aria-selected="false">Sứ mệnh</a>

		              <a class="nav-link" id="v-pills-goal-tab" data-toggle="pill" href="#v-pills-goal" role="tab" aria-controls="v-pills-goal" aria-selected="false">Mục tiêu</a>
		            </div>
		          </div>

		          <div class="col-md-12 d-flex align-items-center">
		            <div class="tab-content ftco-animate" id="v-pills-tabContent">

		              <div class="tab-pane fade show active" id="v-pills-whatwedo" role="tabpanel" aria-labelledby="v-pills-whatwedo-tab">
		              	<div>
			                <h2 class="mb-4">Cung cấp dịch vụ lưu trữ đáng tin cậy</h2>
			              	<p>Xa xôi, phía sau những dãy núi từ ngữ, cách biệt với đất nước Vokalia và Consonantia, là nơi sinh sống của những đoạn văn mù chữ. Chúng sống tách biệt tại Bookmarksgrove, cạnh bờ biển của đại dương Ngữ Nghĩa.</p>
			                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt voluptate, quibusdam sunt iste dolores consequatur.</p>
				            </div>
		              </div>

		              <div class="tab-pane fade" id="v-pills-mission" role="tabpanel" aria-labelledby="v-pills-mission-tab">
		                <div>
			                <h2 class="mb-4">Giải pháp Web xuất sắc</h2>
			              	<p>Xa xôi, phía sau những dãy núi từ ngữ, cách biệt với đất nước Vokalia và Consonantia, là nơi sinh sống của những đoạn văn mù chữ. Chúng sống tách biệt tại Bookmarksgrove, cạnh bờ biển của đại dương Ngữ Nghĩa.</p>
			                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt voluptate, quibusdam sunt iste dolores consequatur.</p>
			            </div>
		              </div>

		              <div class="tab-pane fade" id="v-pills-goal" role="tabpanel" aria-labelledby="v-pills-goal-tab">
		                <div>
			                <h2 class="mb-4">Hỗ trợ khách hàng</h2>
			              	<p>Xa xôi, phía sau những dãy núi từ ngữ, cách biệt với đất nước Vokalia và Consonantia, là nơi sinh sống của những đoạn văn mù chữ. Chúng sống tách biệt tại Bookmarksgrove, cạnh bờ biển của đại dương Ngữ Nghĩa.</p>
			                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt voluptate, quibusdam sunt iste dolores consequatur.</p>
			            </div>
		              </div>

		            </div>
		          </div>
		        </div>
		      </div>
		    </div>
    	</div>
</section>

<section class="ftco-section bg-light">
    	<div class="container">
    		<div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
          	<span class="subheading">CÂU HỎI THƯỜNG GẶP</span>
            <h2 class="mb-4"><strong>Các câu hỏi</strong> thường gặp</h2>
          </div>
        </div>  
    		<div class="row">
    			<div class="col-md-12 ftco-animate">
    				<div id="accordion">
    					<div class="row">

    						<div class="col-md-6">
    							<div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menuone" aria-expanded="true" aria-controls="menuone">
                        Khi cô ấy đến những ngọn đồi đầu tiên? 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menuone" class="collapse show">
						          <div class="card-body">
												<p>Khi cô đến những ngọn đồi đầu tiên của dãy núi Italic, cô ngoái nhìn lại thành phố quê hương Bookmarksgrove lần cuối. Một câu hỏi tu từ đáng thương lăn dài trên má cô, rồi cô tiếp tục hành trình.</p>
						          </div>
						        </div>
						      </div>

						      <div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menutwo" aria-expanded="false" aria-controls="menutwo">
                        Dãy núi Italic, cô ấy đã… 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menutwo" class="collapse">
						          <div class="card-body">
												<p>Khi cô đến những ngọn đồi đầu tiên... (nội dung tương tự ví dụ trên).</p>
						          </div>
						        </div>
						      </div>

						      <div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menu3" aria-expanded="false" aria-controls="menu3">
                        Bookmarksgrove, tiêu đề...? 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menu3" class="collapse">
						          <div class="card-body">
												<p>...</p>
						          </div>
						        </div>
						      </div>
    						</div>

    						<div class="col-md-6">

    							<div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menu4" aria-expanded="false" aria-controls="menu4">
                        Làng Alphabet và dòng phụ? 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menu4" class="collapse">
						          <div class="card-body">
												<p>...</p>
						          </div>
						        </div>
						      </div>

						      <div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menu5" aria-expanded="false" aria-controls="menu5">
                        Rồi cô tiếp tục hành trình? 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menu5" class="collapse">
						          <div class="card-body">
												<p>...</p>
						          </div>
						        </div>
						      </div>

						      <div class="card">
						        <div class="card-header">
										  <a class="card-link" data-toggle="collapse" href="#menu6" aria-expanded="false" aria-controls="menu6">
                        Đường chân trời của thị trấn? 
                        <span class="collapsed"><i class="icon-plus-circle"></i></span>
                        <span class="expanded"><i class="icon-minus-circle"></i></span>
                      </a>
						        </div>
						        <div id="menu6" class="collapse">
						          <div class="card-body">
												<p>...</p>
						          </div>
						        </div>
						      </div>

    						</div>
    					</div>
				    </div>
    			</div>
    		</div>
    	</div>
</section>

@include('clients.blocks.footer')
