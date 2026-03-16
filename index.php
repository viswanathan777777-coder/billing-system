<!DOCTYPE html>

<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Billing System – with POS Autocomplete</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
min-height:100vh;
background:linear-gradient(-45deg,#667eea,#764ba2,#6dd5ed,#2193b0);
background-size:400% 400%;
animation:gradientMove 12s ease infinite;
padding:20px;
}

@keyframes gradientMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.container{
max-width:1100px;
margin:auto;
padding:35px;
border-radius:18px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(18px);
box-shadow:0 20px 50px rgba(0,0,0,0.25);
color:#fff;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.header-buttons{
display:flex;
gap:10px;
}

.admin-btn{
background:#ff9800;
color:white;
border:none;
padding:10px 18px;
border-radius:8px;
cursor:pointer;
}

.customer-section{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-bottom:20px;
}

.form-group{
display:flex;
flex-direction:column;
}

input{
padding:10px;
border:none;
border-radius:8px;
outline:none;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
background:rgba(255,255,255,0.1);
}

th,td{
padding:12px;
border-top:1px solid rgba(255,255,255,0.2);
}

.btn{
padding:8px 14px;
border:none;
border-radius:6px;
cursor:pointer;
}

.btn-add{
background:#00c853;
color:white;
margin-top:10px;
}

.btn-remove{
background:red;
color:white;
}

.btn-save{
background:#2c3e50;
color:white;
width:100%;
padding:14px;
font-size:18px;
margin-top:20px;
}

.autocomplete-wrapper{
position:relative;
}

.suggestions{
position:absolute;
top:100%;
left:0;
right:0;
background:white;
color:black;
border-radius:6px;
max-height:200px;
overflow-y:auto;
display:none;
z-index:10;
}

.suggestion-item{
padding:8px;
cursor:pointer;
}

.suggestion-item:hover{
background:#eee;
}

.suggestion-item.active{
background:#2196f3;
color:white;
}

.grand-total{
text-align:right;
font-size:22px;
margin-top:15px;
font-weight:600;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h1>Billing System</h1>

<div class="header-buttons">

<a href="invoice_history.php">
<button type="button" class="admin-btn">Invoice History</button>
</a>

<a href="admin_login.html">
<button type="button" class="admin-btn">Admin Login</button>
</a>

</div>

</div>

<form action="save_invoice.php" method="POST">

<div class="customer-section">

<div class="form-group autocomplete-wrapper">
<label>Customer Name</label>
<input type="text" name="customer_name" required
oninput="searchCustomer(this)" autocomplete="off">
<div class="suggestions"></div>
</div>

<div class="form-group">
<label>Mobile Number</label>
<input type="tel" name="mobile" required pattern="[0-9]{10}" maxlength="10"
oninput="searchMobile(this)">
</div>

</div>

<h3>Items</h3>

<table>

<thead>
<tr>
<th>Product Name</th>
<th>Price (₹)</th>
<th>Qty</th>
<th>Amount (₹)</th>
<th></th>
</tr>
</thead>

<tbody id="itemsBody"></tbody>

</table>

<button type="button" class="btn btn-add" onclick="addRow()">+ Add Item</button>

<div class="grand-total">
Grand Total: ₹ <span id="grandTotalDisplay">0.00</span>
<input type="hidden" name="grand_total" id="grandTotalHidden">
</div>

<button type="submit" class="btn btn-save">Save Invoice</button>

</form>

</div>

<script>

let selectedIndex=-1;

document.addEventListener("DOMContentLoaded",()=>{addRow();});

function addRow(){

const tbody=document.getElementById("itemsBody");

const row=document.createElement("tr");

row.innerHTML=`

<td class="autocomplete-wrapper">
<input type="text" name="product_name[]" class="product-input"
oninput="fetchSuggestions(this)"
onkeydown="handleKeys(event,this)"
autocomplete="off" required>

<div class="suggestions"></div>
</td>

<td>
<input type="number" name="price[]" class="price-input" readonly>
</td>

<td>
<input type="number" name="qty[]" class="qty-input" value="1" min="1"
oninput="calculateLine(this)"
onkeydown="qtyEnter(event,this)">
</td>

<td>
<input type="number" class="amount-input" readonly value="0.00">
</td>

<td>
<button type="button" class="btn btn-remove" onclick="removeRow(this)">X</button>
</td>

`;

tbody.appendChild(row);
}

function removeRow(btn){

const row=btn.closest("tr");
row.remove();

if(document.querySelectorAll("#itemsBody tr").length===0){
addRow();
}

calculateGrandTotal();
}

function fetchSuggestions(input){

const keyword=input.value.trim();
const suggestions=input.parentElement.querySelector(".suggestions");

if(keyword.length<1){
suggestions.style.display="none";
return;
}

fetch("search_product.php?key="+keyword)
.then(res=>res.text())
.then(data=>{
suggestions.innerHTML=data;
suggestions.style.display="block";
selectedIndex=-1;
});

}

function handleKeys(e,input){

const box=input.parentElement.querySelector(".suggestions");
const items=box.querySelectorAll(".suggestion-item");

if(!items.length)return;

if(e.key==="ArrowDown"){
e.preventDefault();
selectedIndex++;
if(selectedIndex>=items.length)selectedIndex=0;
updateActive(items);
}

else if(e.key==="ArrowUp"){
e.preventDefault();
selectedIndex--;
if(selectedIndex<0)selectedIndex=items.length-1;
updateActive(items);

}

else if(e.key==="Enter"){
if(selectedIndex>-1){
e.preventDefault();
items[selectedIndex].click();
}
}

}

function updateActive(items){

items.forEach(i=>i.classList.remove("active"));

if(selectedIndex>=0){
items[selectedIndex].classList.add("active");
}

}

function selectProduct(el,name,price){

const row=el.closest("tr");

row.querySelector(".product-input").value=name;
row.querySelector(".price-input").value=price;

row.querySelector(".suggestions").style.display="none";

const qty=row.querySelector(".qty-input");

calculateLine(qty);
qty.focus();

}

function calculateLine(qtyInput){

const row=qtyInput.closest("tr");

const price=parseFloat(row.querySelector(".price-input").value)||0;
const qty=parseInt(qtyInput.value)||0;

const amount=price*qty;

row.querySelector(".amount-input").value=amount.toFixed(2);

calculateGrandTotal();

}

function calculateGrandTotal(){

let total=0;

document.querySelectorAll(".amount-input").forEach(el=>{
total+=parseFloat(el.value)||0;
});

document.getElementById("grandTotalDisplay").textContent=total.toFixed(2);
document.getElementById("grandTotalHidden").value=total.toFixed(2);

}

function qtyEnter(e,input){

if(e.key==="Enter"){

e.preventDefault();

calculateLine(input);

addRow();

const rows=document.querySelectorAll("#itemsBody tr");
rows[rows.length-1].querySelector(".product-input").focus();

}

}

function searchCustomer(input){

const keyword=input.value.trim();
const suggestions=input.parentElement.querySelector(".suggestions");

if(keyword.length<1){
suggestions.style.display="none";
return;
}

fetch("search_customer.php?key="+keyword)
.then(res=>res.text())
.then(data=>{
suggestions.innerHTML=data;
suggestions.style.display="block";
});

}

function selectCustomer(el,name,mobile){

document.querySelector("input[name='customer_name']").value=name;
document.querySelector("input[name='mobile']").value=mobile;

document.querySelector(".customer-section .suggestions").style.display="none";

}
function searchMobile(input){

const mobile=input.value.trim();

if(mobile.length<3) return;

fetch("search_mobile.php?mobile="+mobile)
.then(res=>res.json())
.then(data=>{

if(data.status==="found"){

document.querySelector("input[name='customer_name']").value=data.name;

}

});

}

</script>

</body>
</html>
