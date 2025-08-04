<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand" href="./">
            <img style="height: 50px;" src="./public/logo.jpg" alt="">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse navbar" id="navbarNav">
            <div>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="./">Home</a>
                    </li>

                    <?php
                    if (isset($_SESSION['user']) && isset($_SESSION['user']['username'])) {
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" href="./server/request.php?logout=true">Logout (<?php echo ucfirst($_SESSION['user']['username']) ?>) </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?ask=true">Ask-Question</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?u-id=<?php echo $_SESSION['user']['userid'] ?>">My-Question</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="?login=true">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?signup=true">Signup</a>
                        </li>
                    <?php } ?>
                    <li class="nav-item">
                        <a class="nav-link" href="?latest=true">Latest Question</a>
                    </li>
                </ul>
            </div>
            <div>
                <form class="d-flex" action="">
                    <input class="form-control me-1" name="search" type="search" placeholder="Search questions">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>
</nav>