@extends('layout')
@section('content')
<div class="row">
              <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                          <h3 class="mb-0">{{$users}}</h3>
                          <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p>-->
                        </div>
                      </div>
                      <div class="col-3">
                        <!--                          
                        <div class="icon icon-box-success ">
                          <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                        -->
                      </div>
                    </div>
                    <h6 class="text-muted font-weight-normal">Active Users</h6>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                          <h3 class="mb-0">{{$task_completed}}</h3>
                          <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+11%</p> -->
                        </div>
                      </div>
                      <div class="col-3">
                        <!-- 
                        <div class="icon icon-box-success">
                          <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                        -->
                      </div>
                    </div>
                    <h6 class="text-muted font-weight-normal">This Month Clicks</h6>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                          <h3 class="mb-0">{{$task_completed_lastmonth}}</h3>
                          <!-- <p class="text-danger ml-2 mb-0 font-weight-medium">-2.4%</p> -->
                        </div>
                      </div>
                      <div class="col-3">
                        <!-- 
                        <div class="icon icon-box-danger">
                           <span class="mdi mdi-arrow-bottom-left icon-item"></span> 
                        </div>
                        -->
                      </div>
                    </div>
                    <h6 class="text-muted font-weight-normal">Last Month Clicks</h6>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                          <h3 class="mb-0">{{$all_users}}</h3>
                          <!-- <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p>-->
                        </div>
                      </div>
                      <div class="col-3">
                        <!-- 
                        <div class="icon icon-box-success ">
                          <span class="mdi mdi-arrow-top-right icon-item"></span>
                        </div>
                        -->
                      </div>
                    </div>
                    <h6 class="text-muted font-weight-normal">All Users</h6>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-sm-4 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h5>Users Account</h5>
                    <div class="row">
                      <div class="col-8 col-sm-12 col-xl-8 my-auto">
                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                          <h2 class="mb-0">{{$liability}}</h2>
                          <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p>
                        </div>
                        <h6 class="text-muted font-weight-normal">11.38% Since last month</h6>
                      </div>
                      <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                        <i class="icon-lg mdi mdi-codepen text-primary ml-auto"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-4 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h5>Pending Payment</h5>
                    <div class="row">
                      <div class="col-8 col-sm-12 col-xl-8 my-auto">
                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                          <h2 class="mb-0">{{$pending_payment}}</h2>
                          <p class="text-success ml-2 mb-0 font-weight-medium">+8.3%</p>
                        </div>
                        <h6 class="text-muted font-weight-normal"> 9.61% Since last month</h6>
                      </div>
                      <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                        <i class="icon-lg mdi mdi-wallet-travel text-danger ml-auto"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-4 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h5>Earnings</h5>
                    <div class="row">
                      <div class="col-8 col-sm-12 col-xl-8 my-auto">
                        <div class="d-flex d-sm-block d-md-flex align-items-center">
                          <h2 class="mb-0">{{$admin_balance}}</h2>
                          <p class="text-danger ml-2 mb-0 font-weight-medium">-2.1% </p>
                        </div>
                        <h6 class="text-muted font-weight-normal">2.27% Since last month</h6>
                      </div>
                      <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                        <i class="icon-lg mdi mdi-monitor text-success ml-auto"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row ">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Users</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                            <th> ID </th>
                            <th> Name </th>
                            <th> Country </th>
                            <th> Date </th>
                        
                           
                            
                          </tr>
                        </thead>
                        <tbody>

                          @foreach($userlist as $user)
                          <tr>
                            <td> {{$user->account_id}} </td>
                            <td> {{$user->name}} </td>
                            <td> {{$user->country}}  </td>
                            <td> {{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y H:i') }}  </td>
                           
                          </tr>

                            
                          @endforeach
                        </tbody>
                      </table>
                      <div class="pagination">
                          {{ $userlist->links() }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


            <div class="row ">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Payment Request</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                          
                            <th> Name </th>
                            <th> Country </th>
                            <th> Date </th>
                            <th> Amount </th>
                           
                            
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($payment_requests as $request)
                            <tr>
                            <td>{{ $request->name }}</td>
                            <td>{{ $request->country }}</td>
                            <td>{{ \Carbon\Carbon::parse($request->created_at)->format('M d, Y H:i') }}</td>
                            <td>{{ number_format($request->amount, 2) }}</td>
                          
                          @endforeach 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          <!-- users by country -->
            <div class="row ">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Users By Country</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                          
                            <th> Country </th>
                            <th> User Count </th>
                            
                            
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($usersByCountry as $item)
                            <tr>
                                  <td>{{ $item->country ?? 'Unknown' }}</td>
                                  <td>{{ $item->count }}</td>
                            </tr>
                          
                          
                          @endforeach 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

             <!-- users by Gender -->
            <div class="row ">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Users By Gender</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                          
                            <th> Gender </th>
                            <th> User Count </th>
                            
                            
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($usersByGender as $item)
                            <tr>
                                  <td>{{ $item->gender ?? 'Unknown' }}</td>
                                  <td>{{ $item->count }}</td>
                            </tr>
                          
                          
                          @endforeach 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

             <!-- users by age group -->
            <div class="row ">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Users By Age Group</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                          
                            <th> Age Group </th>
                            <th> User Count </th>
                            
                            
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($usersByAgegroup as $item)
                            <tr>
                                  <td>{{ $item->age_group ?? 'Unknown' }}</td>
                                  <td>{{ $item->count }}</td>
                            </tr>
                          
                          
                          @endforeach 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            
          </div>

           

@endsection          