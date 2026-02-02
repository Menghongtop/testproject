<!DOCTYPE html>
<html lang="en">

<head>
  <title>Stylish - Shoes Online Store HTML Template</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="author" content="TemplatesJungle">
  <meta name="keywords" content="Online Store">
  <meta name="description" content="Stylish - Shoes Online Store HTML Template">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playwrite+NZ+Guides&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playwrite+NZ+Guides&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{asset('assets/css/vendor.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,900;1,900&family=Source+Sans+Pro:wght@400;600;700;900&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
 
    <style>
    /* .promo-banner { */
  
  /* background-image: url('/path-to-your-laptop-image.jpg'); 
  background-size: cover;
  background-position: center;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(0,0,0,0.6); */
/* } */

.promo-title {
  font-family: 'Pacifico', cursive;
  font-size: 3rem;
  margin-bottom: 0.5rem;
}

.promo-discount {
  font-size: 2rem;
  font-weight: bold;
  color: #fdfdfdff;
}

.promo-button {
  font-weight: bold;
  text-transform: uppercase;
  transition: all 0.3s ease;
}

.promo-button:hover {
  background-color: #ffcc00;
  color: #111;
}
.footer {
  background-color: #111;
  color: #eee;
  font-size: 0.95rem;
}

.footer-title {
  font-size: 1.2rem;
  font-weight: bold;
  margin-bottom: 1rem;
}

.footer-link {
  color: #ccc;
  text-decoration: none;
  display: block;
  margin-bottom: 0.5rem;
}

.footer-link:hover {
  color: #fff;
  text-decoration: underline;
}

.social-icons a {
  color: #ccc;
  margin-right: 10px;
  font-size: 1.2rem;
  transition: color 0.3s ease;
}

.social-icons a:hover {
  color: #fff;
}
/* Center the offcanvas content */
.offcanvas-body {
  display: flex;
  flex-direction: column;
  justify-content: left;
  align-items: left;
  gap: 20px;
  height: 100%;
}

/* Style each nav item */
.nav-item .nav-link {
  display: inline-block;
  padding: 10px 20px;
  border: 2px solid #ccc;
  border-radius: 8px;
  text-align: center;
  font-weight: bold;
  color: #333;
  text-decoration: none;
  transition: all 0.3s ease;
}

/* Hover effect */
.nav-item .nav-link:hover {
  border-color: #007bff;
  background-color: rgba(0, 123, 255, 0.1);
  color: #007bff;
  box-shadow: 0 0 10px rgba(0, 123, 255, 0.2);
}

#Banner{
  background-image: url("{{ asset('assets/images/Banner.jpg') }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                min-height: 450px;
                display: flex;
                justify-content: center;
                align-items: center;
}
.remove {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 22px;
}

.remove svg {
  width: 14px;
  height: 14px;
}

</style>

</head>

<body>
  
  
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <symbol xmlns="http://www.w3.org/2000/svg" id="shopping-carriage" viewBox="0 0 24 24" fill="none">
      <path
        d="M5 22H19C20.103 22 21 21.103 21 20V9C21 8.73478 20.8946 8.48043 20.7071 8.29289C20.5196 8.10536 20.2652 8 20 8H17V7C17 4.243 14.757 2 12 2C9.243 2 7 4.243 7 7V8H4C3.73478 8 3.48043 8.10536 3.29289 8.29289C3.10536 8.48043 3 8.73478 3 9V20C3 21.103 3.897 22 5 22ZM9 7C9 5.346 10.346 4 12 4C13.654 4 15 5.346 15 7V8H9V7ZM5 10H7V12H9V10H15V12H17V10H19L19.002 20H5V10Z"
        fill="black" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="quick-view" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396l1.414-1.414l-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8s3.589 8 8 8zm0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6s-6-2.691-6-6s2.691-6 6-6z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="shopping-cart" viewBox="0 0 24 24" fill="none">
      <path
        d="M21 4H2V6H4.3L7.582 15.025C7.79362 15.6029 8.1773 16.1021 8.68134 16.4552C9.18539 16.8083 9.78556 16.9985 10.401 17H19V15H10.401C9.982 15 9.604 14.735 9.461 14.342L8.973 13H18.246C19.136 13 19.926 12.402 20.169 11.549L21.962 5.275C22.0039 5.12615 22.0109 4.96962 21.9823 4.81763C21.9537 4.66565 21.8904 4.52234 21.7973 4.39889C21.7041 4.27544 21.5837 4.1752 21.4454 4.106C21.3071 4.0368 21.1546 4.00053 21 4ZM18.246 11H8.246L6.428 6H19.675L18.246 11Z"
        fill="black" />
      <path
        d="M10.5 21C11.3284 21 12 20.3284 12 19.5C12 18.6716 11.3284 18 10.5 18C9.67157 18 9 18.6716 9 19.5C9 20.3284 9.67157 21 10.5 21Z"
        fill="black" />
      <path
        d="M16.5 21C17.3284 21 18 20.3284 18 19.5C18 18.6716 17.3284 18 16.5 18C15.6716 18 15 18.6716 15 19.5C15 20.3284 15.6716 21 16.5 21Z"
        fill="black" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="nav-icon" viewBox="0 0 16 16">
      <path
        d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="close" viewBox="0 0 16 16">
      <path
        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="navbar-icon" viewBox="0 0 16 16">
      <path
        d="M14 10.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-7a.5.5 0 0 0 0 1h7a.5.5 0 0 0 .5-.5zm0-3a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0 0 1h11a.5.5 0 0 0 .5-.5z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="plus" viewBox="0 0 24 24">
      <path fill="currentColor" d="M19 12.998h-6v6h-2v-6H5v-2h6v-6h2v6h6z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="minus" viewBox="0 0 24 24">
      <path fill="currentColor" d="M19 12.998H5v-2h14z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="dropdown" viewBox="0 0 24 24">
      <path fill="currentColor" d="m7 10l5 5l5-5H7Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M12 2a5 5 0 1 0 5 5a5 5 0 0 0-5-5zm0 8a3 3 0 1 1 3-3a3 3 0 0 1-3 3zm9 11v-1a7 7 0 0 0-7-7h-4a7 7 0 0 0-7 7v1h2v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M13.3 17.275q-.3-.3-.288-.725t.313-.725L16.15 13H5q-.425 0-.713-.288T4 12q0-.425.288-.713T5 11h11.15L13.3 8.15q-.3-.3-.3-.713t.3-.712q.3-.3.713-.3t.712.3L19.3 11.3q.15.15.213.325t.062.375q0 .2-.063.375t-.212.325l-4.6 4.6q-.275.275-.687.275t-.713-.3Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="facebook" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M9.198 21.5h4v-8.01h3.604l.396-3.98h-4V7.5a1 1 0 0 1 1-1h3v-4h-3a5 5 0 0 0-5 5v2.01h-2l-.396 3.98h2.396v8.01Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="twitter" viewBox="0 0 512 512">
      <path fill="currentColor" d="M496 109.5a201.8 201.8 0 0 1-56.55 15.3a97.51 97.51 0 0 0 43.33-53.6a197.74 197.74 0 0 1-62.56 23.5A99.14 99.14 0 0 0 348.31 64c-54.42 0-98.46 43.4-98.46 96.9a93.21 93.21 0 0 0 2.54 22.1a280.7 280.7 0 0 1-203-101.3A95.69 95.69 0 0 0 36 130.4c0 33.6 17.53 63.3 44 80.7A97.5 97.5 0 0 1 35.22 199v1.2c0 47 34 86.1 79 95a100.76 100.76 0 0 1-25.94 3.4a94.38 94.38 0 0 1-18.51-1.8c12.51 38.5 48.92 66.5 92.05 67.3A199.59 199.59 0 0 1 39.5 405.6a203 203 0 0 1-23.5-1.4A278.68 278.68 0 0 0 166.74 448c181.36 0 280.44-147.7 280.44-275.8c0-4.2-.11-8.4-.31-12.5A198.48 198.48 0 0 0 496 109.5Z"/>
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="youtube" viewBox="0 0 32 32">
      <path fill="currentColor"
        d="M29.41 9.26a3.5 3.5 0 0 0-2.47-2.47C24.76 6.2 16 6.2 16 6.2s-8.76 0-10.94.59a3.5 3.5 0 0 0-2.47 2.47A36.13 36.13 0 0 0 2 16a36.13 36.13 0 0 0 .59 6.74a3.5 3.5 0 0 0 2.47 2.47c2.18.59 10.94.59 10.94.59s8.76 0 10.94-.59a3.5 3.5 0 0 0 2.47-2.47A36.13 36.13 0 0 0 30 16a36.13 36.13 0 0 0-.59-6.74ZM13.2 20.2v-8.4l7.27 4.2Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="instagram" viewBox="0 0 256 256">
      <path fill="currentColor"
        d="M128 80a48 48 0 1 0 48 48a48.05 48.05 0 0 0-48-48Zm0 80a32 32 0 1 1 32-32a32 32 0 0 1-32 32Zm48-136H80a56.06 56.06 0 0 0-56 56v96a56.06 56.06 0 0 0 56 56h96a56.06 56.06 0 0 0 56-56V80a56.06 56.06 0 0 0-56-56Zm40 152a40 40 0 0 1-40 40H80a40 40 0 0 1-40-40V80a40 40 0 0 1 40-40h96a40 40 0 0 1 40 40ZM192 76a12 12 0 1 1-12-12a12 12 0 0 1 12 12Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="pinterest" viewBox="0 0 24 24">
      <path fill="currentColor"
        d="M9.04 21.54c.96.29 1.93.46 2.96.46a10 10 0 0 0 10-10A10 10 0 0 0 12 2A10 10 0 0 0 2 12c0 4.25 2.67 7.9 6.44 9.34c-.09-.78-.18-2.07 0-2.96l1.15-4.94s-.29-.58-.29-1.5c0-1.38.86-2.41 1.84-2.41c.86 0 1.26.63 1.26 1.44c0 .86-.57 2.09-.86 3.27c-.17.98.52 1.84 1.52 1.84c1.78 0 3.16-1.9 3.16-4.58c0-2.4-1.72-4.04-4.19-4.04c-2.82 0-4.48 2.1-4.48 4.31c0 .86.28 1.73.74 2.3c.09.06.09.14.06.29l-.29 1.09c0 .17-.11.23-.28.11c-1.28-.56-2.02-2.38-2.02-3.85c0-3.16 2.24-6.03 6.56-6.03c3.44 0 6.12 2.47 6.12 5.75c0 3.44-2.13 6.2-5.18 6.2c-.97 0-1.92-.52-2.26-1.13l-.67 2.37c-.23.86-.86 2.01-1.29 2.7v-.03Z" />
    </symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24">
  <path fill="currentColor"
    d="M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396l1.414-1.414l-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8s3.589 8 8 8zm0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6s-6-2.691-6-6s2.691-6 6-6z" />
</symbol>
  </svg>
  <!-- Search trigger -->


<!-- Hidden search box -->
<div id="searchBox" style="display:none; position:relative; z-index:1000;">
  <div class="position-relative border rounded p-4 bg-light" style="max-width: 500px; margin: auto;">
    
    <!-- Top-right buttons -->
    <div class="position-absolute top-0 end-0 m-2 d-flex gap-2">
      <button type="button" onclick="Search()" class="btn btn-primary btn-sm">Search</button>
      <button type="button" id="closeSearch" class="btn btn-secondary btn-sm">Close</button>
    </div>

    <!-- Input field -->
    <input type="text" name="query" id="Search" class="form-control mt-5" placeholder="Search products..." required>
  </div>
</div>

<script>
function Search() {
  const input = document.getElementById("Search").value;

  fetch("{{ route('search') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({ search: input })
  })
  .then(res => res.json())
  .then(products => {
    const resultsDiv = document.getElementById("searchResults");
    resultsDiv.innerHTML = "";

    if (products.length === 0) {
      resultsDiv.innerHTML = "<p class='text-center'>No products found.</p>";
      return;
    }

    products.forEach(product => {
      resultsDiv.innerHTML += `
        <div class="col-md-3 mb-3">
          <div class="card h-100">
            <img src="/product_image/${product.image}" class="card-img-top" alt="${product.name}">
            <div class="card-body text-center">
              <h5 class="card-title">${product.name}</h5>
              <p class="text-muted small"><b>Product:</b> ${product.cat_title}</p>
              <p class="text-success fw-bold">$${parseFloat(product.price).toFixed(2)}</p>
            </div>
          </div>
        </div>
      `;
    });
  })
  .catch(err => console.error("Search error:", err));
}

document.addEventListener('DOMContentLoaded', function () {
  const openBtn = document.getElementById('openSearch');
  const closeBtn = document.getElementById('closeSearch');
  const box = document.getElementById('searchBox');

  if (openBtn) {
    openBtn.addEventListener('click', () => {
      box.style.display = 'block';
      const input = box.querySelector('input[name="query"]');
      if (input) input.focus();
    });
  }

  closeBtn.addEventListener('click', () => {
    box.style.display = 'none';
  });
});
</script>

  <!-- / quick view -->
<div class="modal fade" id="modallong" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-fullscreen-md-down modal-md modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5">Cart</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="shopping-cart">
          <div class="shopping-cart-content" >
            <!-- Product 1 -->
            <div class="mini-cart cart-list p-0 mt-3" id="cart-product">
              
            </div>

            <!-- Cart Summary -->
           <div class="mini-cart-total d-flex justify-content-between py-4">
            <span class="fs-6">Subtotal:</span>
            <span class="special-price-code">
              <span class="price-amount amount fs-6" style="opacity: 1;">
                <bdi><span class="price-currency-symbol">$</span><span id="cart-subtotal">0.00</span></bdi>
              </span>
            </span>
          </div>    


            <!-- Cart Footer Buttons -->
            <div class="modal-footer my-4 justify-content-center">
              <!-- <button type="button" class="btn btn-red hvr-sweep-to-right dark-sweep" onclick="viewCart()">View Cart</button> -->
              <button type="button" class="btn btn-outline-gray hvr-sweep-to-right dark-sweep" onclick="checkout()">Checkout</button>
              <button type="button" class="btn btn-outline-secondary hvr-sweep-to-right dark-sweep" onclick="printReceipt()">Print Receipt</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript functions -->
<script>
  function viewCart() {
    window.location.href = "{{ route('cart.index') }}";
  }

  function checkout() {
    window.location.href = "{{ route('checkout') }}";
  }

  function printReceipt() {
    const cartContent = document.getElementById('cart-content');
    if (!cartContent) {
      alert("No receipt available to print.");
      return;
    }

    const printContent = cartContent.innerHTML;
    const win = window.open('', '', 'width=900,height=650');
    win.document.write('<html><head><title>Receipt</title>');
    win.document.write("<link rel=\"stylesheet\" href=\"{{ asset('assets/css/style.css') }}\">");
    win.document.write('</head><body>');
    win.document.write('<h2>Order Receipt</h2><hr>');
    win.document.write(printContent);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
  }
</script>
  <!-- cart view -->

  <div class="modal fade" id="modallogin" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-fullscreen-md-down modal-md modal-dialog-centered" role="document">
      <div class="modal-content p-4">
        <div class="modal-header mx-auto border-0">
          <h2 class="modal-title fs-3 fw-normal">Login</h2>
        </div>
        <div class="modal-body">
          <div class="login-detail">
            <div class="login-form p-0">
              <div class="col-lg-12 mx-auto">
                <form id="login-form" align="center" method="POST" action="{{url ('/Login')}}">
                  @csrf
                  <input type="text" name="email" placeholder="Username or Email Address *"
                    class="mb-3 ps-3 text-input">
                  <input type="password" name="password" placeholder="Password" class="ps-3 text-input">
                  <div class="checkbox d-flex justify-content-between mt-4">
                    <p class="checkbox-form">
                      <label class="">
                        <input name="rememberme" type="checkbox" id="remember-me" value="forever"> Remember me </label>
                    </p>
                    <p class="lost-password">
                      <a href="Dashboard">Forgot your password?</a>
                    </p>
                  </div>
                  <button type="submit">Login</button>
                </form>
              </div>
            </div>
            <p>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Login -->

  <header id="header" class="site-header text-black">
  <div class="header-top border-bottom py-2">
    <div class="container-lg">
      <div class="row justify-content-evenly">
        <div class="col">
          <ul class="social-links list-unstyled d-flex m-0">
            <li class="pe-2">
              <a href="#"><svg class="facebook" width="20" height="20"><use xlink:href="#facebook"></use></svg></a>
            </li>
            <li class="pe-2">
              <a href="#"><svg class="instagram" width="20" height="20"><use xlink:href="#instagram"></use></svg></a>
            </li>
            <li class="pe-2">
              <a href="#"><svg class="youtube" width="20" height="20"><use xlink:href="#youtube"></use></svg></a>
            </li>
            <li>
              <a href="#"><svg class="pinterest" width="20" height="20"><use xlink:href="#pinterest"></use></svg></a>
            </li>
          </ul>
        </div>
        <div class="col">
          <ul class="d-flex justify-content-end gap-3 list-unstyled m-0">
            <li><a href="#"></a></li>
            <li><a href="#"></a></li>
            <li><a href="#"></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <nav id="header-nav" class="navbar navbar-expand-lg">
    <div class="container-lg">
      <a class="navbar-brand" href="{{ url('/') }}">
     <div style="display: flex; justify-content: center; flex-direction: column; align-items: center;">
    <img src="{{ asset('assets/images/laptop.png') }}" style="width: 90px;" class="logo" alt="logo">

    <h2 style="font-family: 'Pacifico', cursive; margin-top: -15px;">
        LapDesk
    </h2>
</div>

      </a>
      <button class="navbar-toggler d-flex d-lg-none order-3 border-0 p-1 ms-2" type="button" data-bs-toggle="offcanvas"
        data-bs-target="#bdNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <svg class="navbar-icon"><use xlink:href="#navbar-icon"></use></svg>
      </button>

      <div class="offcanvas offcanvas-end" tabindex="-1" id="bdNavbar">
        <div class="offcanvas-header px-4 pb-0">
          <a class="navbar-brand ps-3" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/main-logo.png') }}" class="logo" alt="logo">
          </a>
          <button type="button" class="btn-close btn-close-black p-5" data-bs-dismiss="offcanvas" aria-label="Close" data-bs-target="#bdNavbar"></button>
        </div>
        <div class="offcanvas-body">
          <ul id="navbar" class="navbar-nav fw-bold justify-content-end align-items-center flex-grow-1">
            <li class="nav-item dropdown">
              <a class="nav-link me-5 active  border-0" href="#" data-bs-toggle="dropdown" aria-expanded="false">{{ __('messages.home') }} </a>
            </li>
            <li class="nav-item"><a class="nav-link me-5" href="{{ route('Men') }}">{{ __('messages.Product') }}</a></li>
            <li class="nav-item"><a class="nav-link me-5" href="{{ route('Women') }}">{{ __('messages.Contact') }}</a></li>
            <li class="nav-item dropdown">
        </div>
      </div>

      <div class="user-items ps-0 ps-md-5">
        <ul class="d-flex justify-content-end list-unstyled align-item-center m-0">
          <li class="pe-3">
            <a href="login" data-bs-toggle="modal" data-bs-target="#modallogin" class="border-0">
              <svg class="user" width="24" height="24"><use xlink:href="#user"></use></svg>
            </a>
          </li>
          <li class="pe-3">
            <a href="#" data-bs-toggle="modal" data-bs-target="#modallong" class="border-0">
              <svg class="shopping-cart" width="24" height="24"><use xlink:href="#shopping-cart"></use></svg>
            </a>
          </li>
          <li class="pe-3">
          <button id="openSearch" class="btn btn-link" aria-label="Open search">
              <svg width="24" height="24"><use xlink:href="#search"></use></svg>
          </button>
          </li>
  
          <!-- Language Dropdown Start -->
          <li class="nav-item dropdown">
            <a class="nav-link mx-2 dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              🌐 {{ __('language') }}
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <li><a class="dropdown-item" href="/lang/en"><img src="{{ asset('assets/images/english.png') }}" width="20" class="me-2">English</a></li>
              <li><a class="dropdown-item" href="/lang/cn"><img src="{{ asset('assets/images/china.jpg') }}" width="20" class="me-2">中文</a></li>
              <li><a class="dropdown-item" href="/lang/kh"><img src="{{ asset('assets/images/khmer.jpg') }}" width="20" class="me-2">ខ្មែរ</a></li>
            </ul>
          </li>
          <!-- Language Dropdown End -->
           

        </ul>
      </div>
    </div>
  </nav>
</header>

<section id="Banner" class="discount-coupon py-2 my-2 py-md-5 my-md-5">
      
          <div class="promo-banner container-fluid text-white py-5">
        <div class="row align-items-center">
          <div class="col-lg-6 col-md-12 text-center text-lg-start mb-4 mb-lg-0 ">
            <h1 class="promo-title">{{ __('messages.Discount') }}</h1>
            <h2 class="promo-discount">{{ __('messages.title') }}</h2>
          </div>
          <div class="col-lg-6 col-md-12 text-center text-lg-end">
            <a href="{{ route('contact.form') }}" class="btn btn-outline-light btn-lg promo-button">Email Me!</a>
          </div>
        </div>
      </div>
  </section>
  
@section('content')
<section id="featured-products" class="product-store py-5">
  <div class="container-md">
    <div class="display-header d-flex align-items-center justify-content-between mb-4">
      <h2 class="section-title text-dark text-uppercase">{{ __('messages.Feature') }}</h2>
    </div>

    <div id="searchResults" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
      @forelse($products as $product)
        <div class="col">
          <div class="product-card position-relative border rounded p-2 h-100">
            <div class="image-wrapper overflow-hidden rounded" style="aspect-ratio: 1 / 1;">
              <img src="{{ asset('product_image/' . $product->image) }}"
                   alt="{{ $product->name }}"
                   class="img-fluid w-100 h-100"
                   style="object-fit: cover;">
            </div>

            <div class="card-detail mt-3 text-center">
              <h5 class="card-title mb-1">{{ $product->name }}</h5>
              <p class="card-text text-muted small">
               <b> Product:
                {{ $product->cat_title }}
              </b>
              </p>
              <p class="card-text text-success fw-bold">${{ number_format($product->price, 2) }}</p>
            </div>

            <div class="cart-actions d-flex justify-content-center gap-2 mt-3">
              <button type="button"
                      class="btn btn-outline-primary btn-sm add-to-cart-btn"
                      data-id="{{ $product->id }}"
                      data-name="{{ $product->name }}"
                      data-qty="{{ $product->qty }}"
                      data-price="{{ $product->price }}"
                      data-img="{{ $product->image }}"
                      data-bs-toggle="modal"
                      data-bs-target="#modallong">
                Add to Cart
              </button>
              <button type="button"
                      class="btn btn-outline-secondary btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#modaltoggle">
                Quick View
              </button>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <p class="text-center">No products found.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

 <!-- <section id="collection-products" class="py-2 my-2 py-md-5 my-md-5">
    <div class="container-md">
      <div class="row">
        <div class="col-lg-6 col-md-6 mb-4">
          <div class="collection-card card border-0 d-flex flex-row align-items-end jarallax-keep-img">
            <img src="images/collection-item1.jpg" alt="product-item" class="border-rounded-10 img-fluid jarallax-img">
            <div class="card-detail p-3 m-3 p-lg-5 m-lg-5">
              <h3 class="card-title display-3">
                <a href="#">Minimal Collection</a>
              </h3>
              <a href="index.html" class="text-uppercase mt-3 d-inline-block text-hover fw-bold">Shop Now</a>
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-6">
          <div class="collection-card card border-0 d-flex flex-row jarallax-keep-img">
            <img src="images/collection-item2.jpg" alt="product-item" class="border-rounded-10 img-fluid jarallax-img">
            <div class="card-detail p-3 m-3 p-lg-5 m-lg-5">
              <h3 class="card-title display-3">
                <a href="#">Sneakers Collection</a>
              </h3>
              <a href="index.html" class="text-uppercase mt-3 d-inline-block text-hover fw-bold">Shop Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->


<!--ADD TO CART-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  let subtotal = 0;

  $('.add-to-cart-btn').click(function () {
    const productName = $(this).data('name');
    const productImg = $(this).data('img');
    const productQty = parseInt(
      $(this).closest('.product-item').find('.qty-input').val()
    ) || 1;
    const productPrice = parseFloat($(this).data('price'));

    const productImageBaseURL = "{{ asset('product_image') }}/";
    const imageUrl = productImageBaseURL + productImg;

    const itemTotal = productQty * productPrice;
    subtotal += itemTotal;

    $('#cart-product').append(`
      <div class="mini-cart-item d-flex border-bottom pb-3" data-price="${productPrice}">
        <div class="col-lg-2 me-4">
          <img src="${imageUrl}" class="img-fluid">
        </div>
        <div class="col-lg-9">
          <div class="d-flex justify-content-between mb-2">
            <h6>${productName}</h6>
            <a href="#" class="remove">
              <svg class="close"><use xlink:href="#close"></use></svg>
            </a>
          </div>
          <div class="input-group product-qty">
            <button class="quantity-left-minus btn btn-light">-</button>
            <input type="text" class="form-control quantity" value="${productQty}">
            <button class="quantity-right-plus btn btn-light">+</button>
          </div>
          <span class="product-price">$${itemTotal.toFixed(2)}</span>
        </div>
      </div>
    `);

    $('#cart-subtotal').text(subtotal.toFixed(2));
  });

  // MINUS
  $('#cart-product').on('click', '.quantity-left-minus', function () {
    const item = $(this).closest('.mini-cart-item');
    const qtyInput = item.find('.quantity');
    let qty = parseInt(qtyInput.val());
    const price = parseFloat(item.data('price'));

    if (qty > 1) {
      qty--;
      qtyInput.val(qty);
      updateItemTotal(item, qty, price);
    }
  });

  // PLUS
  $('#cart-product').on('click', '.quantity-right-plus', function () {
    const item = $(this).closest('.mini-cart-item');
    const qtyInput = item.find('.quantity');
    let qty = parseInt(qtyInput.val());
    const price = parseFloat(item.data('price'));

    qty++;
    qtyInput.val(qty);
    updateItemTotal(item, qty, price);
  });

  function updateItemTotal(item, qty, price) {
    const oldTotal = parseFloat(item.find('.product-price').text().replace('$', ''));
    const newTotal = qty * price;

    subtotal = subtotal - oldTotal + newTotal;
    item.find('.product-price').text(`$${newTotal.toFixed(2)}`);
    $('#cart-subtotal').text(subtotal.toFixed(2));
  }

  // ❌ REMOVE ITEM (X) ✅ FIX
  $('#cart-product').on('click', '.remove', function (e) {
    e.preventDefault();

    const item = $(this).closest('.mini-cart-item');
    const itemTotal = parseFloat(
      item.find('.product-price').text().replace('$', '')
    );

    subtotal -= itemTotal;
    if (subtotal < 0) subtotal = 0;

    $('#cart-subtotal').text(subtotal.toFixed(2));
    item.remove();
  });

});
</script>

  <!-- Cart Footer Buttons -->


<footer class="footer bg-dark text-light pt-5 pb-3">
  <div class="container">
    <div class="row">

      <!-- Company Info -->
      <div class="col-md-3 mb-4">
        <h5 class="footer-title">MEDIABOOM</h5>
        <p>73 Church St.<br>Guilford, CT 06437<br>800.710.3975</p>
      </div>

      <!-- Social Links -->
      <div class="col-md-3 mb-4">
        <h5 class="footer-title">FOLLOW US</h5>
        <div class="social-icons">
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Careers -->
      <div class="col-md-2 mb-4">
        <h5 class="footer-title">JOIN THE TEAM</h5>
        <a href="#" class="footer-link">View open positions »</a>
      </div>

      <!-- Services -->
      <div class="col-md-2 mb-4">
        <h5 class="footer-title">OUR SERVICES</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="footer-link">Website Design & Development</a></li>
          <li><a href="#" class="footer-link">SEO & Content Marketing</a></li>
          <li><a href="#" class="footer-link">Digital Paid Advertising</a></li>
          <li><a href="#" class="footer-link">Email Marketing</a></li>
          <li><a href="#" class="footer-link">Sitemap</a></li>
        </ul>
      </div>

      <!-- News -->
      <div class="col-md-2 mb-4">
        <h5 class="footer-title">LATEST NEWS</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="footer-link">Marketing Strategies for Travel Agents</a></li>
          <li><a href="#" class="footer-link">Measuring Hotel Ad Visibility</a></li>
        </ul>
      </div>
    </div>

    <!-- Bottom Line -->
    <div class="text-center mt-4">
      <a href="#" class="footer-link">Privacy Policy</a>
    </div>
  </div>
</footer>

<!--Print Recipt-->
<div class="modal fade" id="modallong" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-fullscreen-md-down modal-md modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5">Cart</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="shopping-cart">
          <div class="shopping-cart-content" id="cart-content">
            <!-- Product 1 -->
            <div class="mini-cart cart-list p-0 mt-3">
              <div class="mini-cart-item d-flex border-bottom pb-3">
                <div class="col-lg-2 col-md-3 col-sm-2 me-4">
                  <a href="#" title="product-image">
                    <img src="{{ asset('assets/images/single-product-thumb1.jpg') }}" class="img-fluid" alt="single-product-item">
                  </a>
                </div>
                <div class="col-lg-9 col-md-8 col-sm-8">
                  <div class="product-header d-flex justify-content-between align-items-center mb-3">
                    <h4 class="product-title fs-6 me-5">Sport Shoes For Men</h4>
                    <a href="#" class="remove" aria-label="Remove this item">
                      <svg class="close"><use xlink:href="#close"></use></svg>
                    </a>
                  </div>
                  <div class="quantity-price d-flex justify-content-between align-items-center">
                    <div class="input-group product-qty">
                      <button type="button" class="quantity-left-minus btn btn-light rounded-0 rounded-start btn-number" data-type="minus">
                        <svg width="16" height="16"><use xlink:href="#minus"></use></svg>
                      </button>
                      <input type="text" name="quantity" class="form-control input-number quantity" value="1">
                      <button type="button" class="quantity-right-plus btn btn-light rounded-0 rounded-end btn-number" data-type="plus">
                        <svg width="16" height="16"><use xlink:href="#plus"></use></svg>
                      </button>
                    </div>
                    <div class="price-code">
                      <span class="product-price fs-6">$99</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product 2 -->
            <div class="mini-cart cart-list p-0 mt-3">
              <div class="mini-cart-item d-flex border-bottom pb-3">
                <div class="col-lg-2 col-md-3 col-sm-2 me-4">
                  <a href="#" title="product-image">
                    <img src="{{ asset('assets/images/single-product-thumb2.jpg') }}" class="img-fluid" alt="single-product-item">
                  </a>
                </div>
                <div class="col-lg-9 col-md-8 col-sm-8">
                  <div class="product-header d-flex justify-content-between align-items-center mb-3">
                    <h4 class="product-title fs-6 me-5">Brand Shoes For Men</h4>
                    <a href="#" class="remove" aria-label="Remove this item">
                      <svg class="close"><use xlink:href="#close"></use></svg>
                    </a>
                  </div>
                  <div class="quantity-price d-flex justify-content-between align-items-center">
                    <div class="input-group product-qty">
                      <button type="button" class="quantity-left-minus btn btn-light rounded-0 rounded-start btn-number" data-type="minus">
                        <svg width="16" height="16"><use xlink:href="#minus"></use></svg>
                      </button>
                      <input type="text" name="quantity" class="form-control input-number quantity" value="1">
                      <button type="button" class="quantity-right-plus btn btn-light rounded-0 rounded-end btn-number" data-type="plus">
                        <svg width="16" height="16"><use xlink:href="#plus"></use></svg>
                      </button>
                    </div>
                    <div class="price-code">
                      <span class="product-price fs-6">$99</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
<!-- JavaScript functions -->
<script>
  function viewCart() {
    // Optional: Check if cart has items before redirecting
    const cartItems = localStorage.getItem('cartItems'); // or use sessionStorage or server-side session
    if (cartItems && JSON.parse(cartItems).length > 0) {
      window.location.href = "{{ url('/cart') }}";
    } else {
      alert("Your cart is empty.");
    }
  }

  function checkout() {
    window.location.href = "{{ url('/checkout') }}";
  }

  function printReceipt() {
    const cartContent = document.getElementById('cart-content');
    if (!cartContent) {
      alert("No receipt available to print.");
      return;
    }

    const printContent = cartContent.innerHTML;
    const win = window.open('', '', 'width=900,height=650');
    win.document.write('<html><head><title>Receipt</title>');
    win.document.write("<link rel='stylesheet' href='{{ asset('assets/css/style.css') }}'>");
    win.document.write('</head><body>');
    win.document.write('<h2>Order Receipt</h2><hr>');
    win.document.write(printContent);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
  }
</script>



       

    
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('assets/js/jquery-1.11.0.min.js')}}"></script>
  <script src="{{asset('assets/js/plugins.js')}}"></script>
  <script src="{{asset('assets/js/script.js')}}"></script>
</body>


</html>