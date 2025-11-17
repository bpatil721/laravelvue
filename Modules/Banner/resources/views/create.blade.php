<x-backend::layouts.master>
    <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Banner Add</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Project Add</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
      
      <!-- Main content -->
      <section class="content">
        <form method="post" action="{{route('admin.banner.store')}}" enctype="multipart/form-data">
            @csrf
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add Banner</h3>
  
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="inputName">Name</label>
                  <input type="text" id="inputName" name="name" class="form-control">
                </div>
                <div class="form-group">
                  <label for="image">Image</label>
                   <input type="file" name="image" id="image">
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id='status'>
                        <option value="1">Active</option>
                        <option value="2">Inactive</option>
                    </select>                   
                  </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>        
        </div>
        <div class="row">
          <div class="col-12">
              <input type="submit" value="Submit" class="btn btn-success float-right">
            <a href="#" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
    </form>
      </section>
</x-backend::layouts.master>