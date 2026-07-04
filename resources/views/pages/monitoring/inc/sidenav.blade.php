<aside class="main-sidebar sidebar-dark-primary elevation-4 bg-pr ">
    <!-- Brand Logo -->
    <a href="../../index3.html" class="brand-link bg-dark">
      <img src="{{asset('/images/schoollogo/schoollogo.png')}}"
           alt="AdminLTE Logo"
           class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">Synchonization</span>
    </a>

    <div class="sidebar nav-flat">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Administrator</a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
                <a class="{{Request::url() == url('/') ? 'active':''}} nav-link" href="/">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>Home</p>
                </a>
            </li>
            <li class="nav-item">
              <a class="{{Request::url() == url('/sync/tablelocal') ? 'active':''}} nav-link" href="/sync/tablelocal">
                <i class="nav-icon fas fa-warehouse"></i>
                  <p>Local Tables</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="{{Request::url() == url('/sync/tablecloud') ? 'active':''}} nav-link" href="/sync/tablecloud">
                <i class=" nav-icon fas fa-cloud"></i>
                  <p>Cloud Tables</p>
              </a>
            </li>
            <li class="nav-item">
              <a class="{{Request::url() == url('/sync/setup') ? 'active':''}} nav-link" href="/sync/setup">
                  <i class="nav-icon fa fa-cog"></i>
                  <p>Setup</p>
              </a>
            </li>
           
        </ul>
      </nav>
    </div>
  </aside>