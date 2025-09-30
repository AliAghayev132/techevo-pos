<!-- Right Offcanvas -->
<div class="offcanvas offcanvas-end" data-bs-backdrop="static" tabindex="-1" id="offcanvasRight"
     aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel">
            <a href="{{ route('bundle.create') }}" class="btn btn-primary" type="button"
               onclick="openCenteredWindow('{!! route('bundle.create') !!}', '_blank', 1000, 1000);"
               data-bs-toggle="offcanvas"
               data-bs-target="#offcanvasLeft" aria-controls="offcanvasLeft">Yeni stend</a>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="p-2 text-center">
            <div class="row">
                @foreach ($bundles as $bundle)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $bundle->name }}</h5>
                                <a href="javascript:void(0)"
                                   onclick="openCenteredWindow('{{ route('bundle.edit',$bundle->id) }}','',1000,1000)"
                                   class="btn btn-info">Bax</a>
                                <a href="" class="btn btn-success">Seç</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
