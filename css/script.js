// Variables globales
var cartItems = [];
var total = 0;

// Función para agregar un producto al carrito
function addToCart(productId) {
  // Lógica para obtener el producto con el productId y su información
  var product = getProductById(productId);

  // Agregar el producto al carrito
  cartItems.push(product);
  total += product.price;

  // Actualizar la vista del carrito
  updateCartView();
}

// Función para actualizar la vista del carrito
function updateCartView() {
  var cartItemsElement = document.getElementById('cart-items');
  var cartTotalElement = document.getElementById('cart-total');

  // Limpiar la vista del carrito
  cartItemsElement.innerHTML = '';

  // Generar la lista de productos en el carrito
  for (var i = 0; i < cartItems.length; i++) {
    var item = cartItems[i];
    var li = document.createElement('li');
    li.textContent = item.name;
    cartItemsElement.appendChild(li);
  }

  // Actualizar el total en el carrito
  cartTotalElement.textContent = 'Total: $' + total;
}

// Event listener para el botón de agregar al carrito
var addToCartBtn = document.querySelector('.add-to-cart-btn');
addToCartBtn.addEventListener('click', function(event) {
  var productId = event.target.dataset.productId;
  addToCart(productId);
});

var products = [
    { id: 1, name: "Producto 1", price: 10.99 },
    { id: 2, name: "Producto 2", price: 19.99 },
    { id: 3, name: "Producto 3", price: 5.99 },
    // Agrega más productos aquí si es necesario
  ];
  
  // Función para obtener un producto por su ID
  function getProductById(productId) {
    return products.find(function (product) {
      return product.id === productId;
    });
  }