@include('clients.blocks.header')
<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_4.jpg') }});">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Home</a></span> <span>Blog</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Tips &amp; Articles</h1>
          </div>
        </div>
      </div>
    </div>


    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row d-flex">
            @foreach($blogs as $item)
            <div class="col-md-3 d-flex ftco-animate">
                <div class="blog-entry align-self-stretch">
                    <a href="{{ route('client.blog.show',$item->slug) }}" class="block-20" style="background-image: url('{{ asset('clients/images/blog/'.$item->image) }}');">
                    </a>
                    <div class="text p-4 d-block">
                        <span class="tag">{{ $item->tags }}</span>
                        <h3 class="heading mt-3"><a href="{{ route('client.blog.show',$item->slug) }}">{{ $item->title }}</a></h3>
                        <div class="meta mb-3">
                        <div><a href="#">{{ $item->created_at->format('d-m-Y') }}</a></div>
                        <div><a href="#">{{ $item->author }}</a></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
      </div>
        <div class="row mt-5">
          <div class="col text-center">
              {{ $blogs->links() }}
          </div>
        </div>
      </div>
    </section>
@include('clients.blocks.footer')