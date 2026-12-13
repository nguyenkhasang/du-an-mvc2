// --------------------------------------giỏ hàng=======================================================
var cart=[];
$(document).ready(function(){
	$('.AddCart').on('click', function AddCart(){
		var ProId = $(this).attr('ProID');
    var img = $('#pro-'+ProId).find('img').attr('src');
    var pName = $('#pro-'+ProId).find('#pName').text();
    var price = $('#pro-'+ProId).find('#price').attr('price');
    
    var obj ={
      id: ProId,
      imageUrl: img,
      productName: pName,
      price: price,
      quantity: 1
    };

    // Check san pham co trong gio hang hay chua
    var flag = false;
    for (var i = 0; i < cart.length; i++) {
        if(cart[i].id == obj.id){
            flag = true;
            break;
        }
    }

    if(flag === false){
        cart.push(obj);
    }else{ 
        for (var i = 0; i < cart.length; i++) {
            if(cart[i].id == obj.id){
                cart[i].quantity += 1;
                break;
            }
        }
    }
    drawCheckout();
});
});

// Khởi tạo dữ liệu từ localStorage
cart = JSON.parse(localStorage.getItem('cart')) || [];
drawCheckout();

function drawCheckout(){
    $('tbody').empty();
    var totalMoney = 0;
    
    for (var i = 0; i < cart.length; i++) {
        var item = cart[i];
        var subtotal = item.price * item.quantity;
        totalMoney += subtotal;
        
        var ckUnit = `
            <tr>
                <td>${item.id}</td>
                <td>${item.productName}</td>
                <td><img style="width: 100px; height: auto;" src="${item.imageUrl}" alt=""></td>
                <td><b><span class="unit-price money">${item.price}</span>$</b></td>
                <td>
                    <input type="number" style="width: 50px; height: auto;margin-bottom: 0.5rem;" 
                    onchange="changeUnitQuantity(this, ${item.id})" 
                    value="${item.quantity}" min="1" step="1">
                    <button type="button" onclick="removeUnit(${item.id})" class="btn btn-danger">xóa</button>
                </td>
                <td><b><span class="unit-price money">${subtotal}</span>$</b></td>
            </tr>`;
        $('tbody').append(ckUnit);
    }

    $('tbody').append(`
        <tr>
            <td colspan="5">Total Price</td>
            <td><b class="moneys">${totalMoney}$</b></td>
        </tr>
    `);

    var ledcart = '(' + cart.length + ' SP)';
    document.getElementById("ledcart").innerHTML = ledcart;
    
    var jsoncart = JSON.stringify(cart);
    localStorage.setItem("cart", jsoncart);
}

function removeUnit(id){
    for (var i = 0; i < cart.length; i++) {
        if(cart[i].id == id){
            cart.splice(i, 1);
            break;
        }
    }
    drawCheckout();
}

function changeUnitQuantity(e, id){
    var ipValue = parseInt(e.value);
    if(ipValue > 0){
        for (var i = 0; i < cart.length; i++) {
            if(cart[i].id == id){
                cart[i].quantity = ipValue;
                break;
            }
        }
        drawCheckout();
    } else {
        removeUnit(id);
    }
}

function ajax(){
    var name = document.getElementById("name").value;
    var id = document.getElementById("id").value;
    var phone = document.getElementById("phone").value;
    var address = document.getElementById("address").value;
    
    // Chỉ gửi danh sách ID và Số lượng để bảo mật
    var items = [];
    var totalMoney = 0;
    for (var i = 0; i < cart.length; i++) {
        items.push({
            id: cart[i].id,
            quantity: cart[i].quantity
        });
        totalMoney += cart[i].price * cart[i].quantity;
    }

    $.post("cart", {
        name: name,
        id: id,
        phone: phone,
        address: address,
        items: JSON.stringify(items),
        total_amount: totalMoney
    }, function(data, status){
        alert(data + "\nStatus: " + status);
        cart = [];
        localStorage.setItem("cart", JSON.stringify(cart));
        document.getElementById("ledcart").innerHTML = '(0 SP)';
        $('tbody').empty();
    });
}
