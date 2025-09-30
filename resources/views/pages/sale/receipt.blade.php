<div id="printableArea">
    <div class="text-center1">
        <div>
            <section class="receipt container-ticket">
                <div class="ticket">
                    <div class="head-ticket">
                        <p class="x-bold">Tech Evo Computers MMC</p>
                        <p class="bold">Bakı, Səməd Vurğun ev.34</p>
                        <p class="bold" style="padding-left: 35px;">VÖEN: 1806711081</p>
                        <p class="bold" style="padding-left: 17px;">Tel: +994 70 911-36-35</p>
                        <p>Tarix
                            :{{ \Carbon\Carbon::createFromTimestamp(request('receipt_no'))->addHours(4)->format('d-m-Y H:i') }}</p>
                        <p>Qəbz kodu : <span id="receipt_no">{{ request('receipt_no') }}</span></p>
                    </div>
                    <div class="body-ticket">
                        <div class="produits">
                            @php
                                $total = 0;
                            @endphp
                            <div class="product-list">
                                @foreach($sales as $sale)
                                    @php
                                        $total += $sale['sale_price'];
                                    @endphp
                                    <div class="col2">
                                        <p class="text-start product-name"
                                           data-id="{{ $sale['id'] }}">{{ $sale['count'] }}
                                            x {{ $sale['get_stock']['model'] }}
                                            / {{ $sale['get_stock']['xususiyyetler'] }}</p>
                                        <p class="prix"><b class="product-price"
                                                           data-id="{{ $sale['id'] }}">{{ $sale['sale_price'] }}</b></p>
                                    </div>
                                    @if(request('follow') == '1')
                                    <b>Təsvir</b>
                                    <div>{{ $sale['description'] }}</div>
                                        <ul class="text-align-left">
                                            @foreach($sale['get_serial_numbers'] as $serial_number)
                                                @if($serial_number['serial_number'])
                                                <li class="list-group-item ">{{ $loop->iteration }})
                                                    SN {{ $serial_number['serial_number'] }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                    <div class="hr-lg"></div>
                                @endforeach
                            </div>
                            <div class="col2">
                                <p>Endirim</p>
                                <p class="prix"><b
                                            id="discount_show">{{ $discount_amount ? $discount_amount->discount_amount : 0 }}</b><b>
                                        AZN</b></p>
                            </div>
                            <div class="hr-lg"></div>
                            <div class="col2">
                                <p>Ümumi</p>
                                <p class="prix"><b id="totalPrice">{{ $discount_amount ? $total - $discount_amount->discount_amount : $total }}</b><b> AZN</b></p>
                            </div>
                        <div class="hr-lg"></div>
                        </div>
                    </div>
                    <div class="footer-ticket">
                        <p class="title-footer" style="padding-left: 30px">Təşəkkür edirik</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
