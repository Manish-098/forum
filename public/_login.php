<div class="modal fade" id="login" tabindex="-1" aria-labelledby="login" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="login">Login</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/W3school/Project/public/_handlelogin.php" method="post">
        <div class="modal-body">
          <div class="mb-3">
            <label for="loginemail" class="form-label">Username</label>
            <input type="text" class="form-control" id="loginemail" name="loginemail" aria-describedby="emailHelp">
          </div>
          <div class="mb-3">
            <label for="loginpass" class="form-label">Password</label>
            <input type="password" class="form-control" id="loginpass" name="loginpass">
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>