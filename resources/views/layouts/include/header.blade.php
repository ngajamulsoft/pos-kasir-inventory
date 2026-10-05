<div class="header">    
            <div class="header-content clearfix">
                
                
                <div class="header-right">

                    <ul class="d-flex gap-2 align-items-center justify-content-end">
                        @role('superadmin')
                        <li>
                            
                            <a href="{{route('admin.users.index')}}" class="btn btn-info btn-ft btn-sm rounded-0 d-flex align-items-center gap-1 justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor" d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4" />
                                </svg>
                                <span class="d-none d-md-block">User</span>
                            </a>
                        </li>
                        <li>
                            
                            <a href="{{route('admin.permissions.index')}}" class="btn btn-info btn-ft btn-sm rounded-0 d-flex align-items-center gap-1 justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 2048 2048">
                                <path d="M0 0h2048v2048H0z" fill="none" />
                                <path fill="currentColor" d="M2048 1573v475h-512v-256h-256v-256h-256v-207q-74 39-155 59t-165 20q-97 0-187-25t-168-71t-142-110t-111-143t-71-168T0 704q0-97 25-187t71-168t110-142T349 96t168-71T704 0q97 0 187 25t168 71t142 110t111 143t71 168t25 187q0 51-8 101t-23 98zM512 704q40 0 75-15t6₁-4₁t4₁-6₁t₁5-7₅t₋₁₅-7₅t₋₄₁-6₁t₋₆₁-4₁t₋₇₅-₁₅t₋₇₅ ₁₅t₋6₁ 4₁t₋4₁ 6₁t₋₁₅ 7₅t₁₅ 7₅t4₁ 6₁t6₁ 4₁t7₅ ₁₅" />
                                </svg>
                                <span class="d-none d-md-block">Permission</span>
                            </a>
                        </li>
                        <li>
                            
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-info btn-ft btn-sm rounded-0 d-flex align-items-center gap-1 justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                <path d="M0 0h24v24H0z" fill="none" />
                                <path fill="currentColor" d="M15 21h-2a2 2 0 0 1 0-4h2v-2h-2a4 4 0 0 0 0 8h2Zm8-2a4 4 0 0 1-4 4h-2v-2h2a2 2 0 0 0 0-4h-2v-2h2a4 4 0 0 1 4 4" />
                                <path fill="currentColor" d="M14 18h4v2h-4zm-7 1a6 6 0 0 1 .09-1H3v-1.4c0-2 4-3.1 6-3.1a8.6 8.6 0 0 1 1.35.125A5.95 5.95 0 0 1 13 13h5V4a2.006 2.006 0 0 0-2-2h-4.18a2.988 2.988 0 0 0-5.64 0H2a2.006 2.006 0 0 0-2 2v14a2.006 2.006 0 0 0 2 2h5.09A6 6 0 0 1 7 19M9 2a1 1 0 1 1-1 1a1.003 1.003 0 0 1 1-1m0 4a3 3 0 1 1-3 3a2.996 2.996 0 0 1 3-3" />
                                </svg>
                                <span class="d-none d-md-block">Role</span>
                            </a>
                        </li>
                        @endrole
                        <li class="icons">
                            <?php
                            $profile = auth()->user()->profile;
                            ?>

                            <div class="user-img c-pointer-x">
                                <span class="activity active"></span>
                                @if($profile?->image)
                                <img src="{{ asset($profile->image) }}" height="40" width="40" alt="avatar">
                                @else
                                <button class="btn btn-primary btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <span class="avatar-text rounded-circle fw-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </button>
                                @endif
                            </div>
                            <div class="drop-down dropdown-profile animated flipInX">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li><a href="javascript:void()"><i class="fa fa-lock"></i> <span>Change Password</span></a>
                                        </li>
                                        <li><a href="{{ route('user.profile.index') }}"><i class="fa fa-user"></i> <span>My Profile</span></a>
                                        </li>
                                        
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger"><i class="fa fa-key"></i> <span>Logout</span></button>

                                            </form>
           
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>


            </div>
        </div>