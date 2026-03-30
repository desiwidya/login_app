<?php
$dataFile = "data_upload.json";
$uploadDir = "uploads/";

if(!file_exists($dataFile)){
    file_put_contents($dataFile, json_encode([]));
}
$data = json_decode(file_get_contents($dataFile), true);

// ambil index QC dari link
$indexQC = $_GET['index'] ?? '';

/* ================= UPLOAD ================= */
if(isset($_POST['upload'])){
    $judul = $_POST['judul'];
    $keterangan = $_POST['keterangan'];
    $files = $_FILES['foto'];

    foreach($files['name'] as $i => $name){
        $tmp = $files['tmp_name'][$i];
        $newName = time()."_".$name;
        move_uploaded_file($tmp, $uploadDir.$newName);

        $data[] = [
            "id"=>time().rand(100,999),
            "index_qc"=>$indexQC,
            "judul"=>$judul,
            "keterangan"=>$keterangan,
            "foto"=>$newName
        ];
    }

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: upload_qc.php?index=".$indexQC);
    exit;
}

/* ================= DELETE ================= */
if(isset($_GET['delete'])){
    foreach($data as $i=>$d){
        if($d['id']==$_GET['delete']){
            unlink($uploadDir.$d['foto']);
            unset($data[$i]);
        }
    }
    file_put_contents($dataFile, json_encode(array_values($data), JSON_PRETTY_PRINT));
    header("Location: upload_qc.php?index=".$indexQC);
    exit;
}

/* ================= EDIT ================= */
$editData = null;
if(isset($_GET['edit'])){
    foreach($data as $d){
        if($d['id']==$_GET['edit']){
            $editData = $d;
        }
    }
}

/* ================= UPDATE ================= */
if(isset($_POST['update'])){
    foreach($data as &$d){
        if($d['id']==$_POST['id']){
            $d['judul']=$_POST['judul'];
            $d['keterangan']=$_POST['keterangan'];

            if(!empty($_FILES['foto']['name'])){
                unlink($uploadDir.$d['foto']);
                $newName=time()."_".$_FILES['foto']['name'];
                move_uploaded_file($_FILES['foto']['tmp_name'],$uploadDir.$newName);
                $d['foto']=$newName;
            }
        }
    }
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: upload_qc.php?index=".$indexQC);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Upload QC</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{background:#f4f4f4;color:#333;}

/* Header */
.header{
  background:#0a3d62;
  color:white;
  padding:10px 25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
  position:fixed;
  width:100%;
  top:0;
  z-index:1000;
  height:70px;
}

.header .left{display:flex;align-items:center;gap:15px;}
.header .left img{height:50px;}
.header a{color:white;text-decoration:none;font-weight:bold;}

.nav-menu{display:flex;gap:0;align-items:center;flex:1;margin-left:30px;}
.nav-menu a{
  padding:10px 18px;
  color:white;
  text-decoration:none;
  font-size:14px;
  display:flex;
  align-items:center;
  gap:8px;
  border-bottom:3px solid transparent;
  transition:0.2s;
}
.nav-menu a:hover{background:rgba(0,0,0,0.1);}
.nav-menu a.active{border-bottom-color:white;font-weight:bold;}

/* Container & Sidebar hidden */
.container{display:flex;margin-top:70px;}
.sidebar{display:none;}

/* Main content */
.main{flex:1;padding:20px 25px;}
.card{background:white;padding:20px;border-radius:10px;margin-bottom:20px;box-shadow:0 2px 5px rgba(0,0,0,0.05);}
.card h2{margin-bottom:15px;color:#0a3d62;}

.upload-box{
border:2px dashed #999;padding:30px;text-align:center;border-radius:10px;cursor:pointer;
}
.upload-box.dragover{background:#e8f0f6;border-color:#0a3d62;}
input[type=file]{display:none;}

.preview img{width:120px;height:120px;object-fit:cover;border-radius:8px;margin:5px;}

.gallery{display:flex;flex-wrap:wrap;gap:15px;}
.item{width:200px;background:white;padding:10px;border-radius:10px;text-align:center;}
.item img{width:100%;height:150px;object-fit:cover;border-radius:8px;}

.btn{padding:6px 10px;border:none;border-radius:5px;cursor:pointer;margin:3px;}
.btn-upload{background:#0a3d62;color:white;}
.btn-del{background:red;color:white;}
.btn-edit{background:orange;color:white;}
.btn-down{background:green;color:white;}
.btn-back{background:#555;color:white;}
</style>
</head>

<body>

<div class="header">
  <div class="left">
    <img src="logoo.png" alt="Logo">
  </div>
  <div class="nav-menu">
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="data_qc.php">📋 Data QC</a>
  </div>
  <div>👤 admin | <a href="logout.php">Logout</a></div>
</div>

<div class="container">
  <div class="sidebar">
  </div>

  <div class="main">

<div class="card">
<h2><?= $editData ? "Edit Upload QC" : "Upload Foto QC" ?></h2><br>

<form method="post" enctype="multipart/form-data">

<?php if($editData): ?>
<input type="hidden" name="id" value="<?= $editData['id'] ?>">
<?php endif; ?>

<input type="text" name="judul" placeholder="Judul pekerjaan" required
value="<?= $editData['judul'] ?? '' ?>"><br><br>

<textarea name="keterangan" placeholder="Keterangan" required><?= $editData['keterangan'] ?? '' ?></textarea><br><br>

<div class="upload-box" id="drop-area">
<p>Drag & Drop Foto atau Klik</p>
<input type="file" name="foto<?= $editData?'':'[]' ?>" id="fileInput" <?= $editData?'':'multiple' ?> accept="image/*">
</div>

<div class="preview" id="preview"></div><br>

<button class="btn btn-upload" name="<?= $editData?'update':'upload' ?>">
<?= $editData?'Update':'Upload' ?>
</button>

<a href="data_qc.php" class="btn btn-back">← Kembali</a>

</form>
</div>

<div class="card">
<h2>Hasil Upload</h2><br>
<div class="gallery">
<?php foreach($data as $d): ?>
<?php if(isset($d['index_qc']) && $d['index_qc']==$indexQC): ?>
<div class="item">
<img src="uploads/<?= $d['foto'] ?>">
<b><?= $d['judul'] ?></b>
<p><?= $d['keterangan'] ?></p>

<br><a href="?index=<?= $indexQC ?>&edit=<?= $d['id'] ?>" class="btn btn-edit">Edit</a>
<a href="?index=<?= $indexQC ?>&delete=<?= $d['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-del">Hapus</a>
<br><br><a href="uploads/<?= $d['foto'] ?>" download class="btn btn-down">Download</a>
</div>
<?php endif; ?>
<?php endforeach; ?>
</div>
</div>

</div>
</div>

<script>
const dropArea=document.getElementById("drop-area");
const fileInput=document.getElementById("fileInput");
const preview=document.getElementById("preview");

dropArea.onclick=()=>fileInput.click();

dropArea.addEventListener("dragover",e=>{
e.preventDefault();
dropArea.classList.add("dragover");
});

dropArea.addEventListener("dragleave",()=>{
dropArea.classList.remove("dragover");
});

dropArea.addEventListener("drop",e=>{
e.preventDefault();
dropArea.classList.remove("dragover");
fileInput.files=e.dataTransfer.files;
showPreview(fileInput.files);
});

fileInput.addEventListener("change",()=>{
showPreview(fileInput.files);
});

function showPreview(files){
preview.innerHTML="";
for(let file of files){
let reader=new FileReader();
reader.onload=e=>{
let img=document.createElement("img");
img.src=e.target.result;
preview.appendChild(img);
}
reader.readAsDataURL(file);
}
}
</script>

</body>
</html>
