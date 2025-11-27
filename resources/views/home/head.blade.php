<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title -->
    <title>Texas - Travel & Tourism</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="https://agentadmin.texastravelsbh.com/assets/images/favicon.ico" type="image/x-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Flaticon -->
    <link rel="stylesheet" href="assets/css/flaticon.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/fontawesome-5.14.0.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <!-- Nice Select -->
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <!-- Animate -->
    <link rel="stylesheet" href="assets/css/aos.css">
    <!-- Slick -->
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="theme-color" content="#634b9f" />

     <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/choices.js/10.2.0/choices.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/choices.js/10.2.0/choices.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <style>
        .nice-select.no-after::after {
            content: none !important;
        }
        .passenger-label{
            position: absolute;
            top: -2px;
            font-size: 8px;
            background-color: #fff;
            line-height: normal;
            padding: 0 2px;
            border-radius: 4px;
        }
        #passenger-selector input{
            padding: 4px;
            text-align: center;
        }
        .airline-info{
            display: flex;
            align-items: center;
            padding: 4px;
            border-radius: 8px;
            background: linear-gradient(45deg, #d9f0f1, transparent);
        }
        .airline-info .airline-img{
            width: 35px;
            height: 35px;
            object-fit: cover;
            border-radius: 50%;
        }
        .flight-detail-accordion .accordion-button{
            font-size: 12px;
            font-weight: normal;
            background: linear-gradient(45deg, #d9f0f1, transparent);
            border-radius: 0px;
            padding: 4px;
        }
        .flight-detail-accordion .accordion-button.collapsed{
            border-radius: 0;
        }
        .flight-detail-accordion .accordion-button:after{
            content: none;
        }
        .flight-detail-accordion .accordion-button.collapsed:after{
            content: none;
        }
        .destinations-nav li button{
            background: transparent;
        }
        .destinations-nav li button.active{
            color: #fff;
        }
        .fare-details-table tr,th,td{
            border: 1px solid #000;
            padding: 4px 12px;
        }

        @media (max-width: 768px) {
            .feature-authors{
                /* flex-direction: column; */
            }
        }

        

    </style>

    
</head>