$(document).ready(function() {
    // Добавление товара в корзину
    $( "body" ).on( "click", ".js-prd-addtocart", function(event) {
        event.preventDefault();
        const productId = $(this).data('product-id');
        let price = $(this).data('price');
        let brand = $(this).data('brand');
        let productName = $(this).data('product-name');
        let alias = $(this).data('alias');
        let photo = $(this).data('photo');
        let cartQty = parseInt($('#cart-qty').data('cart-qty'))
        let quantity = parseInt($('#quantity').val() ?? 1) ;
        let quantityCurrentProductInCart = parseInt($('#mini-cart-prod-qty'+productId).val());
        let request = {
            quantity: quantity,
            productId: productId,
        };

        // Для миникорзины карточка товара
        let htmlProductItem = `
<div class="minicart-prd row cart-item-block`+productId+`">
    <div class="minicart-prd-image image-hover-scale-circle col">
        <a href="/product/`+ alias +`">
        <img class="fade-up ls-is-cached lazyloaded" src="`+ photo + `"
                                data-src="`+ photo + `" alt=""></a>
    </div>
    <div class="minicart-prd-info col">
        <div class="minicart-prd-tag">` + brand + `</div>
        <h2 class="minicart-prd-name">
            <a href="/product/`+ alias +`">`+ productName +`</a>
        </h2>
        <div class="minicart-prd-qty">
            <div class="qty qty-changer">
                 <button class="decrease js-qty-button"></button>
                    <input id="mini-cart-prod-qty`+ productId +`"
                        type="text"
                        class="qty-input"
                        disabled=""
                        value="`+ quantity +`"
                        data-min="1" data-max="100"
                        data-product-id="`+productId+`"
                    >
                    <button class="increase js-qty-button" data-product-id="`+productId+`"></button>
            </div>
        </div>
        <div class="minicart-prd-price prd-price">

            <div class="price-new">`+ (price * quantity) + ` ₽</div>
        </div>
    </div>
    <div class="minicart-prd-action">
        <a href="#" class="js-product-remove cart-remove-product" data-product-id="`+productId+`" data-line-number="1">
        <i class="icon-recycle"></i>
        </a>
    </div>
</div>`


        $.ajax({
            type: "POST",
            url: "/cart/addProduct/"+productId,
            dataType: 'json',
            contentType: 'application/json; charset=utf-8',
            async: false,
            data: JSON.stringify(request),
        })
            .done(function( response ) {
                let result = JSON.parse(response)
                // сумма товаров в корзине

                $('.minicart-total').text(new Intl.NumberFormat('ru-RU').format(result.cartTotalPrice) + ' ₽');
                $('.minicart-total').data('cart-total-price', result.cartTotalPrice);
                $('.card-total-price').attr("data-header-cart-total", result.cartTotalPrice).data("header-cart-total", result.cartTotalPrice);


                $('#header-cart-total').data('header-cart-total', result.cartTotalPrice);
                $('#header-cart-total').text(new Intl.NumberFormat('ru-RU').format(result.cartTotalPrice) + ' ₽');


                // кол-во товара
                cartQty = cartQty + quantity;
                $('.minicart-qty').text(cartQty);
                $('.minicart-qty').data('cart-qty', cartQty);

                if(result.newProductInCart) {
                    $('#mini-cart').prepend(htmlProductItem)
                } else {
                    $('#mini-cart-prod-qty'+productId).val(quantityCurrentProductInCart + quantity);
                }

                $('#sidebar-cart-total-sum').show();
                $('#minicart-empty').hide();
                $('#minicart-checkout-btn').show();
            })
            .fail(function(result) {
                console.log('fail');
            })

    });


    // Удаление товара
    $( "body" ).on( "click", ".cart-remove-product", function() {
        event.preventDefault();
        console.log('remove item');

        const productId = $(this).data('product-id');
        console.log(productId);
        $.ajax({
            method: "POST",
            url: "/cart/removeProduct/"+productId,
            data: { productId: productId, count: 1 }
        })
            .done(function( response ) {
                let result = JSON.parse(response)
                console.log(result);
                if (result.productRemoved) {
                    $('.cart-item-block'+productId).remove();
                    $('.card-total-price').text(result.cartTotalPrice + ' ₽');
                    $('.card-total-price').attr("data-header-cart-total", result.cartTotalPrice ?? 0).data("header-cart-total", result.cartTotalPrice ?? 0);
                    $('.minicart-qty').text(result.totalProductsInCar);
                    $('.minicart-qty').data('cart-qty', result.totalProductsInCar);
                    calc_cart()

                    if (result.totalProductsInCar == 0) {
                        $('#sidebar-cart-total-sum').hide();
                        $('#minicart-checkout-btn').hide();
                        $('#minicart-empty').show();
                    }
                }
            });
    });


// Оформление заказа
    $("#createOrder").click(function(event) {
        event.preventDefault();

        const cartId = $(this).data('cart-id');
        const deliveryType = $('input[name=deliveryType]:checked').val()  ?? 'none';
        const paymentType = $('input[name=paymentType]:checked').val() ?? 'none';

        const fio = $('#fio').val();
        const email = $('#email').val();
        const phone = $('#phone').val();
        const adress = $('#adress').val();
        const chosenPost = $('#chosenPost').val(); // код точки самовывоза
        const orderComment = $('#orderComment').val();
        const shippingCost = $('#shippingCost').val();



        $.ajax({
            method: "POST",
            url: "/cart/createOrder/"+cartId,
            type: 'json',
            data: {
                cartId: cartId,
                fio: fio,
                email: email,
                phone: phone,
                adress: adress,
                orderComment: orderComment,
                deliveryType: deliveryType,
                paymentType: paymentType,
                chosenPost: chosenPost,
                shippingCost: shippingCost,
            }
        })
            .done(function( data ) {
                let response = JSON.parse(data);
                if (response.isOk) {
                    $('#orderFormLayout').html('<center><h2 class="align-content-center">Спасибо за ваш заказ! <br>Наш менеджер скоро свяжется с вами для уточнения деталей заказа.</h2></center>');
                    $('#test').hide();
                    $('#go_order_button').hide();

                    window.dataLayer = window.dataLayer || [];
                    dataLayer.push({
                        "event": "transaction",
                        "ecommerce": {
                            "purchase": {
                                "actionField": {
                                    "id" : response.orderId,  // ID транзакции ( Заказа?)
                                    "affiliation": "Demo Store",  // Название магазина
                                    "revenue": response.revenue,
                                    "shipping": response.shippingCost,
                                },
                                "products": response.products
                            }
                        }
                    });
                } else {
                    $('#test').hide();
                    $('#go_order_button').hide();
                    $('#orderFormLayout').html('Не удалось оформить заказ, пожалуйста, попробуйте сделать заказ по телефону.');
                }

            });

    });

});



