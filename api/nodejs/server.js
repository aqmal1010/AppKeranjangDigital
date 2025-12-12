const express = require('express');
const app = express();
const multer = require('multer');
const bodyParser = require('body-parser');
app.use(bodyParser.json());
app.use(require('cors')());

// storage gambar sederhana
const upload = multer({ dest: 'uploads/' });

// mock DB => gunakan MySQL/Postgres in production
let produk = []; let pesanan = []; let kategori = [];

app.get('/api/produk', (req,res)=> res.json(produk));
app.post('/api/produk', upload.single('gambar'), (req,res)=>{
  const body = req.body;
  const newP = { id: Date.now(), nama_produk: body.nama_produk, harga: Number(body.harga), stok: Number(body.stok), gambar: req.file ? req.file.filename : null, id_kategori: body.id_kategori };
  produk.push(newP);
  res.json({status:true, produk:newP});
});

app.post('/api/pesanan', (req,res)=>{
  const order = { id: Date.now(), items: req.body.items, total: req.body.total, status:'Menunggu', created_at: new Date() };
  pesanan.push(order);
  // kurangi stok (simple)
  order.items.forEach(it => {
    const p = produk.find(x=>x.id==it.id_produk);
    if(p) p.stok -= it.qty;
  });
  res.json({status:true, order});
});

app.listen(3000, ()=> console.log('API running on :3000'));
