<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  
  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .bg-custom{
        background-color: #2daddb;
    }
    .wrapper {
      display: flex;
      flex: 1;
      overflow-x: hidden;
    }
    .sidebar {
      width: 240px;
      background:rgb(43, 62, 78);
      color: #fff;
      flex-shrink: 0;
      transition: transform 0.3s ease-in-out;
    }
    .sidebar a {
      color:rgb(175, 177, 179);
      text-decoration: none;
      display: block;
      padding: 10px 15px;
    }
    .sidebar a:hover, .sidebar .active {
      background: rgb(29, 42, 53);;
      color:rgb(196, 199, 202);
    }
    .sidebar.collapsed {
      transform: translateX(-100%);
    }
    .content {
      flex: 1;
      padding: 20px;
      background: #f8f9fa;
    }

    .btn-primary{
        background-color:rgb(45, 170, 219);
        border: 1px solid rgb(45, 170, 219);
    }


    .btn-success{
        background-color:#3ac798;
        border: 1px solid #3ac798;
    }



    @media (max-width: 991.98px) {
      .sidebar {
        position: fixed;
        top: 56px; /* tinggi navbar */
        left: 0;
        height: calc(100% - 56px);
        z-index: 1000;
      }
    }
  </style>