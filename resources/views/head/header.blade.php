<nav class="navbar navbar-expand-lg bg-body-tertiary">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">MyBlog</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('users') ? 'active' : '' }}" href="/users">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('blogs/index') ? 'active' : '' }}" href="/blogs">Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('blogs/create') ? 'active' : '' }}" href="/blogs/create">New Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('trash') ? 'active' : '' }}" href="/trash">Trash</a>
                </li>
            </ul>
        </div>

    </div>

</nav>
