
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <!-- =============== Navigation ================ -->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="{{route('index')}}">
                        <span class="icon">
                        <ion-icon name="barbell-sharp"></ion-icon>
                                            </span>
                        <span class="title">Dakhla Training</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.index')}}">
                        <span class="icon">
                        <ion-icon name="person-circle"></ion-icon>                                            </span>
                        <span class="title">Admin</span>
                    </a>
                </li>

                <li>
                <a href="{{route('users.index')}}">
                        <span class="icon">
                        <ion-icon name="people-circle-outline"></ion-icon>      
                                      </span>
                        <span class="title">Users</span>
                    </a>
                </li>

                 

                
                <li>
                    <a href="{{route('cotchs.create')}}">
                        <span class="icon">
                        <ion-icon name="person-add-outline"></ion-icon>
                        </span>
                         <span class="title"> Ajouter Cotchs</span>
                    </a>
                </li>


                <li>
                    <a href="{{route('cotchs.index')}}">
                        <span class="icon">
                        <ion-icon name="people-outline"></ion-icon>
                             </span>
                        <span class="title">Cotchs</span>
                    </a>
                </li>

                <li>
                <a href="{{route('messages.store')}}">
                        <span class="icon">
                            <ion-icon name="chatbubble-outline"></ion-icon>
                        </span>
                        <span class="title">Messages</span>
                    </a>
                </li>
                <li>
                    <form id="frmlogout" action="{{route('logout')}}" method="POST">
                        @csrf
                <a href="{{route('logout')}}" onclick="event.preventDefault();document.getElementById('frmlogout').submit();" >
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Deconnecter</span>
                    </a>
                    </form>
                </li>

                

            </ul>
        </div>
      
</div>     
<div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

            </div>

            <!-- ======================= Cards ================== -->
            <div class="cardBox">
                <div class="card">
                    <div>
                        <div class="numbers">{{ count($users) }}</div>
                        <div class="cardName">Users</div>
                    </div>

                    <div class="iconBx">
                    <ion-icon name="people-circle-outline"></ion-icon>
                    </div>
                </div>
                <div class="card">
                    <div>
                        <div class="numbers">{{count($cotchs)}}</div>
                        <div class="cardName">Cotchs</div>
                    </div>

                    <div class="iconBx">
                    <ion-icon name="people-outline"></ion-icon>
                    </div>
                </div>
                <a href="https://www.google.com/localservices/prolist?g2lbs=AOHF13mflvCj34lHeJRSKrHJXp7CjjvKBSTFCCIAoXZj0Uc2CrvvZy1os0dd9RP_6qjFUix_1XRnCNUI1eoZmkQ-pzTokFPvsJ3Zil8_PsG4jQ4pnn3grVM%3D&hl=fr&gl&cs=1&ssta=1&q=salle%20de%20sport%20dakhla&oq=salle%20de%20sport%20dakhla&slp=MgBSAggCYACSAdABCg0vZy8xMXE0NWNnY3p2Cg0vZy8xMW4xN2pudzhwCgwvZy8xMmxsOHgzbWsKDS9nLzExbnJ5MGp4czMKDS9nLzExc2RzNnN5ajgKDS9nLzExY3MzOXE4eWMKDS9nLzExdDNuZG1yeW4KDC9nLzEyaG4xM3M2MgoNL2cvMTFjNTMyYmg3cgoNL2cvMTF5MjIycTFkZwoNL2cvMTFoY2oyOV9regoNL2cvMTFwdHFiNXlxYwoNL2cvMTFraHNsejJzMgoNL2cvMTF0NmJfdjJtYpoBBgoCFxkQAA%3D%3D&src=2&serdesk=1&sa=X&ved=2ahUKEwj6qtvPr7OGAxUu-QIHHebQDLYQjGp6BAgcEAE&scp=CghnY2lkOmd5bRI0EhIJQ2KgOjlIIgwRcgFf7vLbciUiBkRha2hsYSoUDYp8GQ4VajV59h1t1SgOJXWWhPYwABoOc2FsbGUgZGUgc3BvcnQiFXNhbGxlIGRlIHNwb3J0IGRha2hsYSoMU2FsbGUgZGUgZ3lt" style="text-decoration: none;">
                <div class="card">
                    
                    <div>
                        <div class="numbers">14</div>
                        <div class="cardName">Salles</div>
                    </div>

                    <div class="iconBx">
                    <ion-icon name="barbell-sharp"></ion-icon>
                    </div>
                </div>
                </a>
                <div class="card">
                    <div>
                        <div class="numbers">{{count($messages)}}</div>
                        <div class="cardName">Comments</div>
                    </div>

                    <div class="iconBx">
                        <ion-icon name="chatbubbles-outline"></ion-icon>
                    </div>
                </div>

                
            </div>

            <!-- ================ Order Details List ================= -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>Users</h2>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <td>Nom</td>
                                <td>Gmail</td>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                @if($user->utype == 'ADM')
                                    <td><span class="status delivered">Admin</span></td>
                                @else
                                    <td><span class="status inProgress">User</span></td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- ================= New Customers ================ -->
                <div class="recentCustomers">
                    <div class="cardHeader">
                        <h2>Cotchs </h2>
                    </div>

                    <table>
                    @foreach($cotchs as $e)
                        <tr>
                            @if ($e->photo)
                            <td width="60px">
                                <div class="imgBx"><img src="{{ asset('storage/' . $e->photo) }}"></div>
                            </td>
                            @endif
                            <td>
                                <h4>{{ $e->nom }}</h4>
                            </td>
                        </tr>
                        @endforeach  
                    </table>
                </div>
            </div>
        </div>    
   

        

    <!-- =========== Scripts =========  -->
    <script src="assets/css/js/main.js"></script>

    <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    
</body>

</html>
