@extends("templet")
@section("masterpage")



<!-- Hidden search box -->
<div id="searchBox" >

    <input type="text" name="query" id="Search" class="form-control" placeholder="Search products..." value="{{ request('query') }}" required>
    <button type="button" onclick="Search()" class="btn btn-primary">Search</button>
    <button type="button" id="closeSearch" class="btn btn-secondary">Close</button>
  
 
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
  .then(res => res.text())
//   .then(products => {
//     const resultsDiv = document.getElementById("searchResults");
//     resultsDiv.innerHTML = "";

//     if (products.length === 0) {
//       resultsDiv.innerHTML = "<p class='text-center'>No products found.</p>";
//       return;
//     }

//     products.forEach(product => {
//       resultsDiv.innerHTML += `
//         <div class="col-md-3 mb-3">
//           <div class="card h-100">
//             <img src="/product_image/${product.image}" class="card-img-top" alt="${product.name}">
//             <div class="card-body text-center">
//               <h5 class="card-title">${product.name}</h5>
//               <p class="text-muted small"><b>Product:</b> ${product.cat_title}</p>
//               <p class="text-success fw-bold">$${parseFloat(product.price).toFixed(2)}</p>
//             </div>
//           </div>
//         </div>
//       `;
//     });
//   })
//   .catch(err => console.error("Search error:", err));
   .then(data=>{
    document.getElementById("searchResults").innerHTML=data;
   })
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

<div id="searchResults">

</div>
@endsection