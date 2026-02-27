<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CMS Dashboard</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
{{-- @include('layout.admin.header') --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#1e2b45;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    height:100vh;
    background:#0f1f3d;
    position:fixed;
    top:0;
    left:0;
    transition:0.3s;
    z-index:1000;
}

.sidebar.collapsed{
    width:70px;
}

.sidebar .logo{
    padding:20px;
    color:#fff;
    font-weight:600;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.05);
}

.sidebar ul{
    list-style:none;
    padding:0;
    margin:0;
}

.sidebar ul li{
    position:relative;
}

.sidebar ul li a{
    display:flex;
    align-items:center;
    padding:15px 20px;
    color:#cbd5e1;
    text-decoration:none;
    cursor:pointer;
}

.sidebar ul li a:hover{
    background:#1e2f52;
    color:#fff;
}

.sidebar ul li a i{
    min-width:30px;
}

/* Hide text when collapsed */
.sidebar.collapsed .menu-text{
    display:none;
}

/* Submenu */
.submenu{
    display:none;
    background:#1e2f52;
}

.submenu a{
    padding-left:50px !important;
    font-size:14px;
}

/* Toggle open */
li.open > .submenu{
    display:block;
}

/* Collapsed hover popup */
.sidebar.collapsed li:hover > .submenu{
    display:block;
    position:absolute;
    left:70px;
    top:0;
    width:200px;
    border-radius:6px;
}

/* ===== TOPBAR ===== */
.topbar{
    height:70px;
    background:#22365c;
    margin-left:240px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
    color:#fff;
    transition:0.3s;
}

.sidebar.collapsed ~ .topbar{
    margin-left:70px;
}

/* ===== CONTENT ===== */
.content{
    margin-left:240px;
    padding:30px;
    color:#fff;
    transition:0.3s;
}

.sidebar.collapsed ~ .content{
    margin-left:70px;
}

/* ===== MOBILE ===== */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    z-index:900;
}

.overlay.show{
    display:block;
}

@media(max-width:768px){

    .sidebar{
        left:-240px;
    }

    .sidebar.mobile-show{
        left:0;
    }

    .topbar{
        margin-left:0;
    }

    .content{
        margin-left:0;
    }
}
</style>
</head>
<body>

<div class="overlay" id="overlay" onclick="closeMobile()"></div>
@include('layout.admin.sidebar')
<!-- TOPBAR -->
<div class="topbar">
    <i class="fa fa-bars" style="cursor:pointer;" onclick="toggleSidebar()"></i>
    <div>
        <i class="fa fa-user"></i>
    </div>
</div>

<!-- CONTENT -->
<div class="content">
 @yield('content')
</div>

<script>

/* Sidebar Toggle */
function toggleSidebar(){
    let sidebar = document.getElementById("sidebar");
    let overlay = document.getElementById("overlay");

    if(window.innerWidth <= 768){
        sidebar.classList.add("mobile-show");
        overlay.classList.add("show");
    }else{
        sidebar.classList.toggle("collapsed");
    }
}

/* Close Mobile */
function closeMobile(){
    document.getElementById("sidebar").classList.remove("mobile-show");
    document.getElementById("overlay").classList.remove("show");
}

/* Submenu Toggle */
function toggleSubmenu(el){
    let parent = el.parentElement;
    parent.classList.toggle("open");
}

</script>

 @yield('scripts')
</body>
</html>