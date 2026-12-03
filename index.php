<?php require __DIR__ . '/auth.php'; require_login(); ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Comanda Digital — Brossardo</title>
<style>
:root{--yellow:#e9d84e;--red:#b85b60;--black:#292929;--paper:#fff;--line:#b9b9b9;--bg:#e9e9e5}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#222;font-family:Arial,Helvetica,sans-serif}
header{background:#242424;color:#fff;padding:12px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.brand{display:flex;align-items:center;gap:12px}.brand-mark{font-size:30px}.brand-name{font-size:20px;font-weight:900;letter-spacing:.5px}.brand small{display:block;font-size:10px;letter-spacing:1px;color:#eee}
nav{display:flex;gap:7px}button{border:0;border-radius:5px;padding:9px 12px;font-weight:bold;cursor:pointer;background:#e9d84e;color:#222}button.dark{background:#444;color:#fff}button.light{background:#eee;color:#222}
main{max-width:1120px;margin:22px auto;padding:0 14px}.toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap}.toolbar label{font-weight:bold}.toolbar select,.toolbar input{padding:8px;border:1px solid #aaa;border-radius:5px;background:#fff}
.sheet{background:#fff;border:2px solid #292929;padding:12px;box-shadow:0 8px 28px #0002;max-width:900px;margin:auto}
.sheet-head{display:grid;grid-template-columns:1fr 1.3fr;gap:8px;align-items:stretch;margin-bottom:10px}
.logo-box{background:#292929;color:#fff;min-height:92px;display:flex;align-items:center;justify-content:center;text-align:center;padding:8px;border:2px solid #111;position:relative;overflow:hidden}.logo-box img{display:none;max-width:100%;max-height:88px;object-fit:contain}.logo-box.has-logo .logo-fallback{display:none}.logo-box.has-logo img{display:block}
.logo-box .logo-title{font-size:clamp(22px,4vw,36px);font-weight:1000;line-height:1;color:#fff;text-shadow:2px 2px #a94f55}.logo-box small{display:block;color:#f4d8d8;font-weight:bold;font-size:10px;letter-spacing:1px}
.comanda-head{display:flex;flex-direction:column;gap:7px}.comanda-title{background:var(--yellow);font-size:clamp(30px,5vw,48px);font-weight:1000;text-align:center;line-height:1;padding:5px;color:#171717;border:2px solid #292929}
.meta{display:grid;grid-template-columns:1fr 1fr;gap:6px}.meta label{font-weight:bold;font-size:12px;background:#eee;border:1px solid #777;border-radius:7px;padding:8px;display:flex;align-items:center;gap:5px}.meta input{min-width:0;width:100%;border:0;border-bottom:1px solid #777;background:transparent;outline:none;font-weight:bold;padding:3px}
.sheet-grid{display:grid;grid-template-columns:1.55fr 1fr;gap:10px}.left-col,.right-col{display:flex;flex-direction:column;gap:7px}
.category{border:1px solid #999;border-radius:7px;overflow:hidden}.cat-title{background:var(--red);color:#fff;font-size:19px;font-weight:1000;padding:2px 10px;text-transform:uppercase;letter-spacing:.4px;text-shadow:1px 1px #70383b}
table{width:100%;border-collapse:collapse;table-layout:fixed}th{background:#333;color:#fff;font-size:11px;padding:5px 3px;text-transform:uppercase}th.qtycol{background:var(--yellow);color:#222;width:16%}th.pricecol{background:var(--yellow);color:#222;width:22%}th.totalcol{background:var(--red);width:19%}td{border-top:1px solid #d0d0d0;padding:3px 4px;font-size:12px;height:29px}td.qtycell{text-align:center}td.price{text-align:center;white-space:nowrap;font-weight:bold}td.total{text-align:right;padding-right:7px;font-weight:bold}
.qty-input{width:100%;max-width:54px;height:25px;border:1px solid #777;border-radius:5px;text-align:center;font-size:13px;background:#fff}
.product-name{font-weight:700;text-transform:uppercase;font-size:11px;line-height:1.15}.side-table th.qtycol{width:23%}.side-table th:last-child{width:auto}
.side-table td{height:34px}.side-table .product-name{font-size:12px}
.observations{border:1px solid #999;border-radius:7px;overflow:hidden}.observations .cat-title{font-size:15px}.observations textarea{width:100%;height:92px;border:0;resize:vertical;padding:8px;line-height:22px;background:repeating-linear-gradient(to bottom,#fff 0,#fff 21px,#ccc 22px,#fff 23px);outline:none}
.total-box{border:2px solid #555;border-radius:7px;overflow:hidden}.total-label{background:var(--yellow);font-size:34px;font-weight:1000;text-align:center;line-height:1.1;padding:4px}.total-value{font-size:30px;font-weight:900;padding:10px;display:flex;gap:8px;align-items:center}.total-value span:last-child{border-bottom:2px solid #555;flex:1;text-align:right}
.footer-actions{display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin:14px auto 0;max-width:900px}.admin{display:none;max-width:900px;margin:15px auto;background:#fff;padding:18px;border:1px solid #ccc;border-radius:8px}.admin h2{margin-top:0}.admin-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.admin input{padding:8px;border:1px solid #aaa;border-radius:5px;width:100%;margin:4px 0 9px}.admin-list{max-height:330px;overflow:auto}.admin-row{display:flex;justify-content:space-between;gap:8px;border-bottom:1px solid #ddd;padding:7px;font-size:13px}
@media(max-width:650px){main{padding:0 7px;margin:10px auto}.sheet{padding:7px}.sheet-head{grid-template-columns:1fr}.logo-box{min-height:65px}.sheet-grid{grid-template-columns:1fr 1fr;gap:5px}.cat-title{font-size:15px;padding:3px 6px}th{font-size:9px;padding:4px 1px}td{padding:2px 2px;font-size:10px;height:27px}.product-name{font-size:9px}.side-table .product-name{font-size:10px}.qty-input{height:23px;font-size:11px;max-width:42px}.price{font-size:9px!important}.total-label{font-size:26px}.total-value{font-size:22px;padding:7px}.observations textarea{height:82px}.meta label{font-size:10px;padding:5px}.comanda-title{font-size:32px}}
@media print{
 body{background:#fff}.no-print,header,.toolbar,.footer-actions,.admin{display:none!important}main{max-width:none;margin:0;padding:0}.sheet{box-shadow:none;border:1px solid #222;max-width:none;padding:7mm}.sheet-head{grid-template-columns:1fr 1.3fr}.sheet-grid{grid-template-columns:1.55fr 1fr}.cat-title{-webkit-print-color-adjust:exact;print-color-adjust:exact}.comanda-title,.logo-box,.cat-title,th,.total-label{-webkit-print-color-adjust:exact;print-color-adjust:exact}
 body.print-a4 .sheet{width:190mm;min-height:275mm;margin:auto}
 body.print-thermal .sheet{width:72mm;padding:3mm;border:0}
 body.print-thermal .sheet-head{grid-template-columns:1fr}.logo-box{min-height:50px}.comanda-title{font-size:28px}.meta{grid-template-columns:1fr}.sheet-grid{grid-template-columns:1fr}.product-name{font-size:10px}th{font-size:9px}td{font-size:10px}.right-col{break-before:auto}.total-label{font-size:26px}
 @page{size:A4 portrait;margin:8mm}
 body.print-thermal @page{size:80mm auto;margin:2mm}
}
</style></head>
<body>
<div id="saveStatus" class="no-print" style="position:fixed;bottom:10px;right:10px;background:#242424;color:#fff;padding:7px 11px;border-radius:6px;font-size:12px;z-index:20">Conectando ao servidor…</div>
<header class="no-print"><div class="brand"><div class="brand-mark">🔥</div><div><div class="brand-name" id="brandHeader">BROSSARDO</div><small>RESTAURANTE E PIZZARIA · COMANDA DIGITAL</small></div></div><nav><button class="dark" onclick="resetForm()">Nova comanda</button><button onclick="toggleAdmin()">Administração</button><a href="backup.php" style="color:#fff;padding:9px 6px;font-weight:bold">Backup JSON</a><a href="logout.php" style="color:#fff;padding:9px 6px;font-weight:bold">Sair</a></nav></header>
<main>
<div class="toolbar no-print">
 <label>Mesa:
  <select id="tableSelect" onchange="loadTable()"></select>
 </label>
 <span><button class="light" onclick="addTable()">＋ Mesa</button> <button class="light" onclick="printSheet('a4')">Imprimir A4</button> <button class="light" onclick="printSheet('thermal')">Imprimir térmica</button></span>
</div>
<div class="sheet" id="sheet">
 <div class="sheet-head">
  <div class="logo-box" id="logoBox"><img id="logoImage" alt="Logotipo do restaurante"><div class="logo-fallback"><div class="logo-title" id="logoName">BROSSARDO</div><small>RESTAURANTE E PIZZARIA</small></div></div>
  <div class="comanda-head"><div class="comanda-title">COMANDA</div><div class="meta">
   <label>MESA Nº <input id="mesaDisplay" value="01" aria-label="Número da mesa"></label>
   <label>DATA: <input id="dateDisplay" type="date"></label>
  </div></div>
 </div>
 <div class="sheet-grid">
  <div class="left-col" id="foodSections"></div>
  <div class="right-col">
   <div class="category"><div class="cat-title">Acompanhamentos</div><table class="side-table"><thead><tr><th class="qtycol">QTD</th><th>PRODUTO</th></tr></thead><tbody id="sideRows"></tbody></table></div>
   <div class="category"><div class="cat-title">Bebidas</div><table class="side-table"><thead><tr><th class="qtycol">QTD</th><th>PRODUTO</th><th class="pricecol">VALOR UNIT.</th></tr></thead><tbody id="drinkRows"></tbody></table></div>
   <div class="observations"><div class="cat-title">Observações:</div><textarea id="observations" aria-label="Observações"></textarea></div>
   <div class="total-box"><div class="total-label">TOTAL</div><div class="total-value"><span>R$</span><span id="totalValue">0,00</span></div></div>
  </div>
 </div>
</div>
<div class="footer-actions no-print"><button onclick="printSheet('a4')">Imprimir em folha A4</button><button onclick="printSheet('thermal')">Imprimir em térmica 80 mm</button><button class="dark" onclick="saveOrder()">Salvar pedido</button></div>
<section class="admin no-print" id="adminPanel"><h2>Configuração do cardápio</h2><p>Edite os itens, preços e identidade visual desta comanda.</p>
<div style="max-width:440px;border:1px solid #ddd;border-radius:8px;padding:12px;margin:12px 0">
 <strong>Logotipo do restaurante</strong>
 <p style="font-size:13px;color:#666;margin:5px 0 8px">Escolha uma imagem do computador. Ela aparecerá no espaço superior esquerdo da comanda.</p>
 <input id="logoFile" type="file" accept="image/png,image/jpeg,image/webp" onchange="changeLogo(event)">
 <button class="light" onclick="removeLogo()">Remover logotipo</button>
 <div style="font-size:12px;color:#777;margin-top:6px">Formatos: PNG, JPG ou WebP.</div>
</div>
<div class="admin-grid"><div><label>Nome do restaurante<input id="restaurantInput"></label><label>Nome do produto<input id="productInput"></label><label>Categoria<input id="categoryInput" placeholder="Individual, Frango, Carne..."></label><label>Preço (R$)<input id="priceInput" type="number" min="0" step=".01"></label><button onclick="addProduct()">Adicionar produto</button></div><div><strong>Produtos cadastrados</strong><div id="adminList" class="admin-list"></div></div></div><p><button class="dark" onclick="saveBrand()">Salvar nome do restaurante</button> <button class="light" onclick="toggleAdmin()">Fechar</button></p><hr><h3>Backup e restauração</h3><p><a href="backup.php">Baixar backup JSON</a> · <a href="restore.php">Restaurar backup JSON</a></p></section>
</main>
<script>
const initialProducts=[
['Individual','Calabresa',23],['Individual','Bisteca suína',23],['Individual','Omelete',23],
['Frango','Frango ao molho',23],['Frango','Filé de frango grelhado',23],['Frango','Filé de frango à milanesa',25],['Frango','Frango à parmegiana',28],
['Carne','Picadinho',25],['Carne','Contra-filé acebolado',30],['Carne','Contra-filé à milanesa',30],['Carne','Contra-filé à parmegiana',33],
['Picanha','Picanha acebolada',40],['Picanha','Picanha com queijo',45],['Picanha','Picanha à parmegiana',45],
['Tilápia','Tilápia empanada',32],['Tilápia','Tilápia à parmegiana',35],
['Bebidas','Lata',8],['Bebidas','1 litro',15],['Bebidas','Convenção 2 litros',14],['Bebidas','Coca-Cola 2 litros',20],['Bebidas','Água sem gás',4],['Bebidas','Água com gás',5]
].map((x,i)=>({id:i+1,category:x[0],name:x[1],price:x[2]}));
const initialState={restaurant:'BROSSARDO',logo:'',products:initialProducts,sides:['Macarrão','Batata frita','Salada','Farofa','Ovo frito'],tables:[{name:'01',qty:{},sides:{},notes:''}]};
let state=initialState,current=0,saveTimer=null;
const $=id=>document.getElementById(id),money=n=>Number(n||0).toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2});
function status(msg,ok=true){const el=$('saveStatus');el.textContent=msg;el.style.background=ok?'#245b37':'#8b3434'}
function esc(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
async function api(action,data={}){const r=await fetch('api.php?action='+encodeURIComponent(action),{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),credentials:'same-origin'});let j;try{j=await r.json()}catch(e){throw new Error('Resposta inválida do servidor')}if(!r.ok||!j.ok)throw new Error(j.error||'Falha na comunicação');return j}
function persist(){status('Salvando…');clearTimeout(saveTimer);saveTimer=setTimeout(async()=>{try{await api('save_state',{state});status('Salvo no servidor ✓')}catch(e){status('Erro ao salvar: '+e.message,false)}},250)}
function qtyInput(key,val,kind){return `<input class="qty-input" type="number" min="0" step="1" value="${Number(val)||''}" placeholder="" aria-label="Quantidade" onchange="setQty('${kind}','${key}',this.value)">`}
function render(){
 $('brandHeader').textContent=state.restaurant;$('logoName').textContent=state.restaurant;
 $('logoImage').src=state.logo||'';$('logoBox').classList.toggle('has-logo',!!state.logo);
 $('tableSelect').innerHTML=state.tables.map((t,i)=>`<option value="${i}">Mesa ${esc(t.name)}</option>`).join('');$('tableSelect').value=current;
 $('mesaDisplay').value=state.tables[current].name;
 const p=state.products.filter(x=>x.category!=='Bebidas'),cats=['Individual','Frango','Carne','Picanha','Tilápia'];
 $('foodSections').innerHTML=cats.map(cat=>{let items=p.filter(x=>x.category===cat);if(!items.length)return '';return `<section class="category"><div class="cat-title">${esc(cat)}</div><table><thead><tr><th class="qtycol">QTD</th><th>PRODUTO</th><th class="pricecol">VALOR UNIT.</th><th class="totalcol">TOTAL</th></tr></thead><tbody>${items.map(x=>{let q=state.tables[current].qty[x.id]||0;return `<tr><td class="qtycell">${qtyInput(x.id,q,'food')}</td><td class="product-name">${esc(x.name)}</td><td class="price">R$ ${money(x.price)}</td><td class="total">${q?money(q*x.price):''}</td></tr>`}).join('')}</tbody></table></section>`}).join('');
 $('sideRows').innerHTML=state.sides.map((s,i)=>`<tr><td class="qtycell">${qtyInput(i,state.tables[current].sides[i]||0,'side')}</td><td class="product-name">${esc(s)}</td></tr>`).join('');
 $('drinkRows').innerHTML=state.products.filter(x=>x.category==='Bebidas').map(x=>{let q=state.tables[current].qty[x.id]||0;return `<tr><td class="qtycell">${qtyInput(x.id,q,'food')}</td><td class="product-name">${esc(x.name)}</td><td class="price">R$ ${money(x.price)}</td></tr>`}).join('');
 $('observations').value=state.tables[current].notes||'';$('dateDisplay').value||=new Date().toISOString().slice(0,10);updateTotal();renderAdmin();
}
function setQty(kind,key,val){let n=Math.max(0,parseInt(val)||0),t=state.tables[current];if(kind==='side')t.sides[key]=n;else t.qty[key]=n;persist();render()}
function updateTotal(){let total=state.products.reduce((a,p)=>a+(Number(state.tables[current].qty[p.id])||0)*p.price,0);$('totalValue').textContent=money(total)}
function loadTable(){current=Number($('tableSelect').value);render()}
function addTable(){let n=prompt('Número ou identificação da mesa:');if(!n||!n.trim())return;state.tables.push({name:n.trim(),qty:{},sides:{},notes:''});current=state.tables.length-1;persist();render()}
function resetForm(){if(!confirm('Iniciar uma nova comanda para esta mesa?'))return;state.tables[current]={...state.tables[current],qty:{},sides:{},notes:''};persist();render()}
async function saveOrder(){state.tables[current].notes=$('observations').value;try{const j=await api('save_order',{table:state.tables[current],restaurant:state.restaurant,products:state.products,sides:state.sides,date:$('dateDisplay').value});await api('save_state',{state});status('Pedido registrado no servidor ✓');alert('Pedido salvo no banco de dados. Número: '+j.order_id)}catch(e){status('Erro ao salvar pedido',false);alert('Não foi possível salvar: '+e.message)}}
function printSheet(mode){state.tables[current].notes=$('observations').value;persist();document.body.classList.remove('print-a4','print-thermal');document.body.classList.add(mode==='thermal'?'print-thermal':'print-a4');window.print();setTimeout(()=>document.body.classList.remove('print-a4','print-thermal'),700)}
function toggleAdmin(){let el=$('adminPanel');el.style.display=el.style.display==='block'?'none':'block';renderAdmin()}
function renderAdmin(){$('restaurantInput').value=state.restaurant;$('adminList').innerHTML=state.products.map(p=>`<div class="admin-row"><span>${esc(p.category)} · ${esc(p.name)} — R$ ${money(p.price)}</span><button class="light" onclick="editProduct(${p.id})">Editar</button></div>`).join('')}
function changeLogo(event){const file=event.target.files&&event.target.files[0];if(!file)return;if(!/^image\/(png|jpeg|webp)$/.test(file.type)){alert('Escolha uma imagem PNG, JPG ou WebP.');event.target.value='';return;}if(file.size>3*1024*1024){alert('A imagem deve ter até 3 MB.');event.target.value='';return;}const reader=new FileReader();reader.onload=()=>{state.logo=reader.result;persist();render()};reader.onerror=()=>alert('Não foi possível carregar a imagem.');reader.readAsDataURL(file)}
function removeLogo(){state.logo='';persist();render();$('logoFile').value=''}
function saveBrand(){let n=$('restaurantInput').value.trim();if(!n)return alert('Informe o nome.');state.restaurant=n;persist();render()}
function addProduct(){let name=$('productInput').value.trim(),category=$('categoryInput').value.trim(),price=Number($('priceInput').value);if(!name||!category||!Number.isFinite(price)||price<0)return alert('Preencha nome, categoria e preço.');state.products.push({id:Math.max(0,...state.products.map(p=>p.id))+1,name,category,price});$('productInput').value=$('categoryInput').value=$('priceInput').value='';persist();render()}
function editProduct(id){let p=state.products.find(x=>x.id===id);let price=prompt('Novo preço de '+p.name,p.price);if(price===null)return;let n=Number(price.replace(',','.'));if(!Number.isFinite(n)||n<0)return alert('Preço inválido.');p.price=n;persist();render()}
$('observations').addEventListener('input',()=>{state.tables[current].notes=$('observations').value;persist()});
$('mesaDisplay').addEventListener('change',()=>{state.tables[current].name=$('mesaDisplay').value;persist();$('tableSelect').options[current].text='Mesa '+state.tables[current].name});
$('dateDisplay').value=new Date().toISOString().slice(0,10);
(async()=>{try{const r=await fetch('api.php?action=get_state',{credentials:'same-origin'});const j=await r.json();if(!r.ok||!j.ok)throw new Error(j.error||'Falha ao carregar');if(j.state)state=j.state;if(!Array.isArray(state.tables)||!state.tables.length)state.tables=[{name:'01',qty:{},sides:{},notes:''}];state.tables.forEach(t=>{t.qty=t.qty||{};t.sides=t.sides||{};t.notes=t.notes||''});current=0;render();status('Conectado · dados no servidor ✓')}catch(e){status('Falha ao conectar: '+e.message,false);alert('Não foi possível carregar os dados do servidor. Verifique a instalação e a conexão MySQL.')}})();
</script></body></html>