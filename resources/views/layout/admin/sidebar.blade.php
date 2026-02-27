{{-- 
<section class="sidebar position-relative">
  <div class="multinav">
    <div class="multinav-scroll" style="height: 100%;">

      <ul class="sidebar-menu" data-widget="tree">

        CMS Section
        <li
          class="treeview @if(request()->path() == 'admin/cms/home/list'  
            || request()->path() == 'admin/cms/about/list' 
            || request()->path() == 'admin/cms/contact/list') active menu-open  @endif">
          
          <a href="#">
            <i data-feather="settings"></i>
            <span>CMS</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
            </span>
          </a>

          <ul class="treeview-menu">

            @if(permission('general-settings',$uid)==1)

              <li class="@if(request()->path() == 'admin/cms/home/list') active @endif">
                <a href="{{url('admin/cms/home/list')}}">
                  <i class="icon-Commit"></i> Home Page
                </a>
              </li>

              <li class="@if(request()->path() == 'admin/cms/about/list') active @endif">
                <a href="{{url('admin/cms/about/list')}}">
                  <i class="icon-Commit"></i> About Page
                </a>
              </li>

              <li class="@if(request()->path() == 'admin/cms/contact/list') active @endif">
                <a href="{{url('admin/cms/contact/list')}}">
                  <i class="icon-Commit"></i> Contact Page
                </a>
              </li>

            @endif

          </ul>
        </li>

        <li>
          <a href="" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i data-feather="lock"></i>
            <span>Logout</span>
          </a>
        </li>

      </ul>

    </div>
  </div>
</section>
 --}}


<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <div class="logo">CMS</div>

    <ul>
        <li>
            <a onclick="toggleSubmenu(this)">
                <i class="fa fa-cog"></i>
                <span class="menu-text">CMS Section</span>
            </a>

            <div class="submenu">
                <a href="{{url('cms/home/list')}}">Home Page</a>
                <a href="#">About Page</a>
                <a href="#">Contact Page</a>
                <a href="#">Sliders</a>
            </div>
        </li>
    </ul>

</div>
