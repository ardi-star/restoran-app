let cart = [];
let total = 0;
let timerInterval;

function openMenu(){
    document.getElementById('popupMenu').style.display='flex';
}

function closeMenu(){
    document.getElementById('popupMenu').style.display='none';
}

function addToCart(name,price){

    cart.push({
        name:name,
        price:price
    });

    total += price;

    renderCart();
}

function renderCart(){

    const cartList = document.getElementById('cartList');

    cartList.innerHTML = "";

    if(cart.length === 0){

        cartList.innerHTML = "<li>Keranjang kosong...</li>";

    }else{

        cart.forEach(item=>{

            let li = document.createElement('li');

            li.innerText =
            item.name +
            " - Rp " +
            item.price.toLocaleString();

            cartList.appendChild(li);

        });

    }

    document.getElementById('totalPrice').innerText =
    total.toLocaleString();
}

function bayar(){

    const nama =
    document.getElementById('namaPelanggan').value;

    if(cart.length === 0){
        alert("Pilih menu terlebih dahulu");
        return;
    }

    if(nama === ""){
        alert("Masukkan nama");
        return;
    }

    totalPelanggan++;

    document.getElementById('jumlahPelanggan').innerText =
    totalPelanggan;

    document.getElementById('displayNama').innerText =
    nama;

    document.getElementById('waitingBox').style.display =
    'block';

    startTimer();
}

function startTimer(){

    let minutes = 15;
    let seconds = 0;

    clearInterval(timerInterval);

    timerInterval = setInterval(()=>{

        if(minutes === 0 && seconds === 0){

            clearInterval(timerInterval);

            alert("Pesanan siap!");

            return;
        }

        if(seconds === 0){

            minutes--;
            seconds = 59;

        }else{

            seconds--;

        }

        let m =
        minutes < 10 ?
        "0"+minutes :
        minutes;

        let s =
        seconds < 10 ?
        "0"+seconds :
        seconds;

        document.getElementById('timer').innerText =
        m + ":" + s;

    },1000);

}

/* ANIMASI SCROLL */

const hiddenElements =
document.querySelectorAll('.hidden-left, .hidden-right');

const observer =
new IntersectionObserver((entries)=>{

entries.forEach((entry)=>{

    if(entry.isIntersecting){

        entry.target.classList.add('show');

    }

});

});

hiddenElements.forEach((el)=>
observer.observe(el)
);

// ================= CHATBOT =================

function openChatbot(){

    document.getElementById('chatbotPopup')
    .style.display = 'block';
}

function closeChatbot(){

    document.getElementById('chatbotPopup')
    .style.display = 'none';
}

function sendMessage(){

    let input =
    document.getElementById('userInput');

    let message = input.value;

    if(message.trim() === ''){
        return;
    }

    let chatBody =
    document.getElementById('chatBody');

    // USER MESSAGE

    let userDiv =
    document.createElement('div');

    userDiv.className = 'user-message';

    userDiv.innerText = message;

    chatBody.appendChild(userDiv);

    // BOT MESSAGE

    let botDiv =
    document.createElement('div');

    botDiv.className = 'bot-message';

    let msg =
    message.toLowerCase();

    let reply = '';

    // ===== MENU =====

    if(
        msg.includes('menu') ||
        msg.includes('makanan') ||
        msg.includes('steak') ||
        msg.includes('burger') ||
        msg.includes('lobster')
    ){

        reply =
        'Menu favorit kami:\n\n🍖 Steak Wagyu - Rp100.000\n🍔 Burger Beef - Rp40.000\n🦞 Lobster BBQ - Rp150.000\n🍗 Steak Chicken - Rp50.000';

    }

    // ===== HARGA =====

    else if(
        msg.includes('harga') ||
        msg.includes('berapa')
    ){

        reply =
        'Harga menu dimulai dari Rp40.000 hingga Rp150.000 tergantung pilihan makanan premium.';

    }

    // ===== RESERVASI =====

    else if(
        msg.includes('reservasi') ||
        msg.includes('booking') ||
        msg.includes('pesan meja')
    ){

        reply =
        'Untuk reservasi silakan hubungi:\n📞 +62 821 2345 6789';

    }

    // ===== JAM BUKA =====

    else if(
        msg.includes('jam buka') ||
        msg.includes('buka') ||
        msg.includes('tutup')
    ){

        reply =
        'Restoran buka setiap hari:\n🕘 09.00 - 22.00 WIB';

    }

    // ===== LOKASI =====

    else if(
        msg.includes('lokasi') ||
        msg.includes('alamat') ||
        msg.includes('dimana')
    ){

        reply =
        '📍 Luxury Restaurant berada di Jakarta Selatan, Indonesia.';

    }

    // ===== TERIMA KASIH =====

    else if(
        msg.includes('terima kasih') ||
        msg.includes('makasih')
    ){

        reply =
        'Sama-sama 😊 Senang bisa membantu Anda.';

    }

    // ===== DEFAULT =====

    else{

        reply =
        'Maaf, saya belum memahami pertanyaan itu 😅\n\nCoba tanyakan tentang:\n• Menu\n• Harga\n• Reservasi\n• Jam buka\n• Lokasi';
    }

    setTimeout(()=>{

        botDiv.innerText = reply;

        chatBody.appendChild(botDiv);

        chatBody.scrollTop =
        chatBody.scrollHeight;

    },500);

    input.value = '';
}