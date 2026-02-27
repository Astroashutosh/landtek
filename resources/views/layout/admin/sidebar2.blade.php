{{-- <?php

$uid=Auth::guard('admin')->user()->id;
?> --}}

<section class="sidebar position-relative">
  <div class="multinav">
    <div class="multinav-scroll" style="height: 100%;">
      <!-- sidebar menu-->

      <ul class="sidebar-menu" data-widget="tree">
      {{-- @if(permission('home',$uid)==1 || permission('home',$uid)==1 )
        <li class="@if(request()->path() == 'admin/home') active   @endif">
          <a href="{{url('admin/home')}}">
            <i data-feather="monitor"></i>
            <span>Dashboard</span>
          </a>
        </li>
        @endif
        --}}
  
{{-- CMS setting start --}}

         <li
          class="treeview @if(request()->path() == 'cms/home/list'  || request()->path() == 'cms/about/list' || request()->path() == 'cms/contact/list') active menu-open  @endif">
          <a href="#">
            <i data-feather="settings"></i>
            <span>CMS</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          {{-- @if(permission('general-settings',$uid)==1) --}}
            <li class=" @if(request()->path() == 'cms/home/list') active @endif">
              <a href="{{url('cms/home/list')}}">
                <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Home Page
              </a>
            </li>
             <li class=" @if(request()->path() == 'cms/about/list') active @endif">
              <a href="{{url('cms/about/list')}}">
                <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>About Page
              </a>
            </li>
             <li class=" @if(request()->path() == 'cms/contact/list') active @endif">
              <a href="{{url('cms/contact/list')}}">
                <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Contact Page
              </a>
            </li>
            {{-- @endif --}}
         
          </ul>
        </li>

{{-- End CMS Setting --}}

{{-- 
        @if(permission('change-password',$uid)==1)
        <li class="@if(request()->path() == 'admin/change-password') active   @endif">
          <a href="{{url('admin/change-password')}}">
            <i data-feather="sliders"></i>
            <span>Change Password</span>
          </a>
        </li>
        @endif
        <li>
          <a href="" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i data-feather="lock"></i>
            <span>Logout</span>
          </a>
        </li> --}}
      </ul>
      <div class="sidebar-widgets">
   
      </div>
    </div>
  </div>
</section>
