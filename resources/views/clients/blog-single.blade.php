@include('clients.blocks.header')

<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_4.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
            <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
                    <span class="mr-2"><a href="{{ url('/') }}">Trang chủ</a></span> 
                    <span class="mr-2"><a href="{{ route('blog') }}">Tin tức</a></span> 
                    <span>{{ $blog->title }}</span>
                </p>
                <h1 class="mb-3 bread">{{ $blog->title }}</h1>
            </div>
        </div>
    </div>
</div>


<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">

            {{-- MAIN BLOG --}}
            <div class="col-md-8 ftco-animate">

                <h2 class="mb-3">{{ $blog->title }}</h2>

                @if($blog->image)
                <p>
                    <img src="{{ asset('clients/images/blog/'.$blog->image) }}" alt="{{ $blog->title }}" class="img-fluid">
                </p>
                @endif

                {!! $blog->description_full !!}

                <div class="tag-widget post-tag-container mb-5 mt-5">
                  <div class="tagcloud">
                    @foreach(explode(',', $blog->tags) as $tag)
                      <a href="#" class="tag-cloud-link">{{ trim($tag) }}</a>
                    @endforeach
                  </div>
                </div>
                {{-- COMMENTS LIST --}}
                <h3 class="mb-4">{{ count($comments) }} Bình luận</h3>
                @foreach($comments as $c)
                <div class="comment-body mb-3">
                    <strong>{{ $c->name }}</strong> <span class="text-muted">({{ $c->created_at->diffForHumans() }})</span>
                    <p>{{ $c->content }}</p>
                </div>
                @endforeach


                {{-- COMMENT FORM --}}
                <h3 class="mb-4">Để lại một bình luận</h3>
                <form action="{{ route('client.blog.comment') }}" method="POST" class="p-4 bg-light rounded">
                    @csrf
                    <input type="hidden" name="blog_id" value="{{ $blog->blog_id }}">
                    
                    <div class="form-group mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Your Name">
                    </div>

                    <div class="form-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Your Email">
                    </div>

                    <div class="form-group mb-3">
                        <textarea name="content" cols="30" rows="5" class="form-control" placeholder="Comment"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary py-2 px-4">Đăng bình luận</button>
                    </div>
                </form>

            </div>

            {{-- SIDEBAR --}}
            <div class="col-md-4 sidebar ftco-animate">

                <div class="sidebar-box ftco-animate">
                    <h3>Tin tức gần đây</h3>
                    @foreach($recent as $r)
                    <div class="block-21 mb-4 d-flex">
                        <a href="{{ route('client.blog.show',$r->slug) }}" class="blog-img mr-4" style="background-image: url('{{ asset('clients/images/blog/'.$r->image) }}');"></a>
                        <div class="text">
                            <h3 class="heading"><a href="{{ route('client.blog.show',$r->slug) }}">{{ $r->title }}</a></h3>
                            <div class="meta">
                                <div><a href="#"><span class="icon-calendar"></span> {{ $r->created_at->format('d-m-Y') }}</a></div>
                                <div><a href="#"><span class="icon-person"></span> {{ $r->author }}</a></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</section>

@include('clients.blocks.footer')
